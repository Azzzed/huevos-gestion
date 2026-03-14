<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Services\SaleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class SaleController extends Controller
{
    public function __construct(
        protected SaleService $saleService
    ) {}

    /**
     * Vista POS principal.
     */
    public function index()
    {
        $products = Product::active()
            ->withStock()
            ->orderBy('name')
            ->get();

        $customers = Customer::active()
            ->orderBy('name')
            ->get();

        return view('sales.index', compact('products', 'customers'));
    }

    /**
     * Registrar nueva venta.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items'                => 'required|array|min:1',
            'items.*.product_id'   => 'required|exists:products,id',
            'items.*.quantity'     => 'required|integer|min:1',
            'items.*.unit_type'    => 'required|in:unidad,carton',
            'customer_id'          => 'nullable|exists:customers,id',
            'payment_method'       => 'required|in:efectivo,nequi,daviplata,transferencia,mixto',
            'status'               => 'required|in:pagado,pendiente',
            'paid_amount'          => 'nullable|integer|min:0',
            'discount'             => 'nullable|integer|min:0',
            'notes'                => 'nullable|string|max:500',
        ]);

        // Validar que si es pendiente, tenga cliente
        if ($validated['status'] === 'pendiente' && empty($validated['customer_id'])) {
            return response()->json([
                'success' => false,
                'message' => 'Las ventas a crédito requieren seleccionar un cliente.',
            ], 422);
        }

        try {
            $sale = $this->saleService->createSale($validated);

            return response()->json([
                'success' => true,
                'message' => $sale->status === 'pagado'
                    ? '✅ Venta registrada exitosamente'
                    : '📝 Venta a crédito registrada',
                'sale' => [
                    'id'     => $sale->id,
                    'total'  => $sale->formatted_total,
                    'status' => $sale->status_label,
                ],
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Ver detalle de una venta.
     */
    public function show(Sale $sale)
    {
        $sale->load(['customer', 'items.product', 'payments']);

        return view('sales.show', compact('sale'));
    }

    /**
     * Historial de ventas.
     */
    public function history(Request $request)
    {
        $query = Sale::with(['customer', 'items.product'])
            ->where('status', '!=', 'cancelado');

        // Filtros
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $sales = $query->latest()->paginate(20);

        return view('sales.history', compact('sales'));
    }

    /**
     * Cancelar una venta.
     */
    public function cancel(Sale $sale)
    {
        if ($sale->status === 'cancelado') {
            return back()->with('error', 'Esta venta ya está cancelada.');
        }

        DB::transaction(function () use ($sale) {
            // Restaurar stock
            foreach ($sale->items as $item) {
                $item->product->addStock($item->units_deducted);
            }

            // Si tenía deuda, reducirla
            if ($sale->pending_amount > 0 && $sale->customer) {
                $sale->customer->decrement('total_debt', $sale->pending_amount);
            }

            // Marcar como cancelada
            $sale->update([
                'status'         => 'cancelado',
                'pending_amount' => 0,
            ]);
        });

        return back()->with('success', 'Venta cancelada y stock restaurado.');
    }
}