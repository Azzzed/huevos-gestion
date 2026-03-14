<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\SaleItem;
use App\Models\DebtPayment;
use Illuminate\Support\Facades\DB;
use Exception;

class SaleService
{
    public const UNITS_PER_CARTON = 30;

    /**
     * Crear una venta completa.
     */
    public function createSale(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            // Validar y procesar items
            $processedItems = $this->processItems($data['items']);

            // Calcular totales
            $subtotal = collect($processedItems)->sum('subtotal');
            $discount = $data['discount'] ?? 0;
            $total = $subtotal - $discount;

            // Determinar estado de pago
            $paidAmount = $data['paid_amount'] ?? ($data['status'] === 'pagado' ? $total : 0);
            $pendingAmount = $total - $paidAmount;

            $status = match (true) {
                $pendingAmount <= 0           => Sale::STATUS_PAGADO,
                $paidAmount > 0               => Sale::STATUS_PARCIAL,
                default                       => Sale::STATUS_PENDIENTE,
            };

            // Crear la venta
            $sale = Sale::create([
                'customer_id'    => $data['customer_id'] ?? null,
                'subtotal'       => $subtotal,
                'discount'       => $discount,
                'total'          => $total,
                'paid_amount'    => $paidAmount,
                'pending_amount' => max(0, $pendingAmount),
                'payment_method' => $data['payment_method'],
                'status'         => $status,
                'sale_type'      => $this->determineSaleType($processedItems),
                'notes'          => $data['notes'] ?? null,
                'paid_at'        => $status === Sale::STATUS_PAGADO ? now() : null,
            ]);

            // Crear items y descontar stock
            foreach ($processedItems as $item) {
                $sale->items()->create($item);

                // Descontar stock
                $product = Product::find($item['product_id']);
                $product->deductStock($item['units_deducted']);
            }

            // Si hay deuda, actualizar el cliente
            if ($pendingAmount > 0 && $sale->customer_id) {
                $sale->customer->addDebt($pendingAmount);
            }

            return $sale->load(['items.product', 'customer']);
        });
    }

    /**
     * Procesar items del carrito.
     */
    protected function processItems(array $items): array
    {
        $processed = [];

        foreach ($items as $item) {
            $product = Product::findOrFail($item['product_id']);
            $unitType = $item['unit_type'] ?? 'unidad';
            $quantity = (int) $item['quantity'];

            // Calcular unidades a descontar
            $unitsToDeduct = $unitType === 'carton'
                ? $quantity * self::UNITS_PER_CARTON
                : $quantity;

            // Verificar stock
            if (!$product->hasStock($unitsToDeduct)) {
                throw new Exception(
                    "Stock insuficiente para {$product->name}. " .
                    "Disponible: {$product->stock_units} unidades. " .
                    "Requerido: {$unitsToDeduct} unidades."
                );
            }

            // Calcular precio
            $unitPrice = $unitType === 'carton'
                ? $product->price_carton
                : $product->price_unit;

            $processed[] = [
                'product_id'     => $product->id,
                'unit_type'      => $unitType,
                'quantity'       => $quantity,
                'units_deducted' => $unitsToDeduct,
                'unit_price'     => $unitPrice,
                'subtotal'       => $unitPrice * $quantity,
            ];
        }

        return $processed;
    }

    /**
     * Determinar el tipo de venta.
     */
    protected function determineSaleType(array $items): string
    {
        $types = collect($items)->pluck('unit_type')->unique();

        if ($types->count() > 1) {
            return 'mixto';
        }

        return $types->first() ?? 'unidad';
    }

    /**
     * Registrar pago de deuda.
     */
    public function registerDebtPayment(Customer $customer, array $data): DebtPayment
    {
        return DB::transaction(function () use ($customer, $data) {
            $amount = (int) $data['amount'];
            $saleId = $data['sale_id'] ?? null;

            // Crear registro de pago
            $payment = DebtPayment::create([
                'customer_id'    => $customer->id,
                'sale_id'        => $saleId,
                'amount'         => $amount,
                'payment_method' => $data['payment_method'],
                'notes'          => $data['notes'] ?? null,
            ]);

            // Si es para una venta específica
            if ($saleId) {
                $sale = Sale::findOrFail($saleId);
                $sale->applyPayment($amount);
            }

            // Reducir deuda del cliente
            $customer->reduceDebt($amount);

            return $payment;
        });
    }

    /**
     * Obtener métricas del día.
     */
    public function getDailyMetrics(string $date = null): array
    {
        $date = $date ?? today()->toDateString();

        $sales = Sale::byDate($date)->where('status', '!=', 'cancelado');

        return [
            'total_sales'     => $sales->count(),
            'total_revenue'   => $sales->sum('paid_amount'),
            'cash_revenue'    => (clone $sales)->where('payment_method', 'efectivo')->sum('paid_amount'),
            'digital_revenue' => (clone $sales)->whereIn('payment_method', ['nequi', 'daviplata', 'transferencia'])->sum('paid_amount'),
            'pending_revenue' => (clone $sales)->sum('pending_amount'),
            'units_sold'      => SaleItem::whereIn('sale_id', $sales->pluck('id'))->sum('units_deducted'),
        ];
    }

    /**
     * Obtener deuda total de todos los clientes.
     */
    public function getTotalDebt(): int
    {
        return Customer::sum('total_debt');
    }
}