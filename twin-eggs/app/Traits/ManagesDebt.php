<?php

namespace App\Traits;

use App\Models\DebtPayment;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

trait ManagesDebt
{
    /**
     * Agregar deuda al cliente.
     */
    public function addDebtFromSale(Sale $sale): void
    {
        if ($sale->pending_amount > 0 && $sale->customer_id) {
            $this->increment('total_debt', $sale->pending_amount);
        }
    }

    /**
     * Procesar abono a la deuda.
     */
    public function processPayment(int $amount, string $paymentMethod, ?int $saleId = null, ?string $notes = null): DebtPayment
    {
        return DB::transaction(function () use ($amount, $paymentMethod, $saleId, $notes) {
            // Limitar al monto de deuda actual
            $actualAmount = min($amount, $this->total_debt);

            if ($actualAmount <= 0) {
                throw new \Exception('El cliente no tiene deuda pendiente.');
            }

            // Registrar el pago
            $payment = DebtPayment::create([
                'customer_id'    => $this->id,
                'sale_id'        => $saleId,
                'amount'         => $actualAmount,
                'payment_method' => $paymentMethod,
                'notes'          => $notes,
            ]);

            // Si es para una venta específica, actualizar esa venta
            if ($saleId) {
                $sale = Sale::find($saleId);
                if ($sale) {
                    $sale->applyPayment($actualAmount);
                }
            }

            // Actualizar totales del cliente
            $this->decrement('total_debt', $actualAmount);
            $this->increment('total_paid', $actualAmount);

            return $payment;
        });
    }

    /**
     * Obtener historial de pagos.
     */
    public function getPaymentHistory()
    {
        return $this->debtPayments()->with('sale')->latest()->get();
    }

    /**
     * Obtener ventas pendientes de pago.
     */
    public function getPendingSales()
    {
        return $this->sales()
            ->whereIn('status', [Sale::STATUS_PENDIENTE, Sale::STATUS_PARCIAL])
            ->with('items.product')
            ->latest()
            ->get();
    }
}