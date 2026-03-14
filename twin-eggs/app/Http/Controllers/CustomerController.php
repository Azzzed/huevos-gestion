<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DebtPayment;
use App\Services\SaleService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(
        protected SaleService $saleService
    ) {}

    /**
     * Lista de clientes.
     */
    public function index(Request $request)
    {
        $query = Customer::withCount(['sales', 'pendingSales']);

        // Búsqueda
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filtro de deuda
        if ($request->get('with_debt')) {
            $query->withDebt();
        }

        $customers = $query->orderBy('name')->paginate(20);
        $totalDebt = Customer::sum('total_debt');

        return view('customers.index', compact('customers', 'totalDebt'));
    }

    /**
     * Formulario de nuevo cliente.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Guardar nuevo cliente.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'phone'   => 'nullable|string|max:20',
            'email'   => 'nullable|email|max:100',
            'address' => 'nullable|string|max:255',
            'notes'   => 'nullable|string|max:500',
        ]);

        $customer = Customer::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success'  => true,
                'message'  => "Cliente '{$customer->name}' creado exitosamente",
                'customer' => $customer,
            ]);
        }

        return redirect()->route('customers.index')
            ->with('success', "Cliente '{$customer->name}' creado exitosamente");
    }

    /**
     * Ver detalle de cliente con deudas.
     */
    public function show(Customer $customer)
    {
        $customer->load(['pendingSales.items.product', 'debtPayments']);

        $paymentHistory = $customer->debtPayments()
            ->with('sale')
            ->latest()
            ->limit(20)
            ->get();

        return view('customers.show', compact('customer', 'paymentHistory'));
    }

    /**
     * Editar cliente.
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Actualizar cliente.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'phone'   => 'nullable|string|max:20',
            'email'   => 'nullable|email|max:100',
            'address' => 'nullable|string|max:255',
            'notes'   => 'nullable|string|max:500',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Cliente actualizado exitosamente');
    }

    /**
     * Registrar abono a deuda.
     */
    public function registerPayment(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'amount'         => 'required|integer|min:1',
            'payment_method' => 'required|in:efectivo,nequi,daviplata,transferencia',
            'sale_id'        => 'nullable|exists:sales,id',
            'notes'          => 'nullable|string|max:500',
        ]);

        try {
            $payment = $this->saleService->registerDebtPayment($customer, $validated);

            if ($request->wantsJson()) {
                return response()->json([
                    'success'         => true,
                    'message'         => '✅ Abono registrado exitosamente',
                    'payment'         => $payment->formatted_amount,
                    'remaining_debt'  => $customer->fresh()->formatted_debt,
                ]);
            }

            return back()->with('success', "Abono de {$payment->formatted_amount} registrado exitosamente");

        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Lista de deudores (API).
     */
    public function debtors(Request $request)
    {
        $debtors = Customer::withDebt()
            ->orderByDesc('total_debt')
            ->get()
            ->map(fn($c) => [
                'id'             => $c->id,
                'name'           => $c->name,
                'phone'          => $c->phone,
                'total_debt'     => $c->total_debt,
                'formatted_debt' => $c->formatted_debt,
                'debt_level'     => $c->debt_level,
            ]);

        return response()->json($debtors);
    }
}