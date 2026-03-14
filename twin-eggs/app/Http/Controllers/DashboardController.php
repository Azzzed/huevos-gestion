<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\SaleItem;
use App\Services\SaleService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected SaleService $saleService
    ) {}

    public function index(Request $request)
    {
        $date = $request->get('date', today()->toDateString());

        // Métricas del día
        $metrics = $this->saleService->getDailyMetrics($date);

        // Deuda total
        $totalDebt = $this->saleService->getTotalDebt();

        // Productos más vendidos (hoy)
        $topProducts = SaleItem::query()
            ->whereHas('sale', fn($q) => $q->whereDate('created_at', $date)->where('status', '!=', 'cancelado'))
            ->selectRaw('product_id, SUM(units_deducted) as total_units')
            ->groupBy('product_id')
            ->orderByDesc('total_units')
            ->limit(5)
            ->with('product')
            ->get();

        // Últimas ventas
        $latestSales = Sale::with(['customer', 'items.product'])
            ->whereDate('created_at', $date)
            ->where('status', '!=', 'cancelado')
            ->latest()
            ->limit(10)
            ->get();

        // Stock bajo (menos de 60 unidades = 2 cartones)
        $lowStockProducts = Product::active()
            ->where('stock_units', '<', 60)
            ->orderBy('stock_units')
            ->get();

        // Clientes con deuda
        $debtorsCount = Customer::withDebt()->count();

        return view('dashboard.index', compact(
            'date',
            'metrics',
            'totalDebt',
            'topProducts',
            'latestSales',
            'lowStockProducts',
            'debtorsCount'
        ));
    }
}