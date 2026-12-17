<?php

namespace App\Http\Controllers;

use App\Models\Debtor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DebtorController extends Controller
{
    public function index(): View
    {
        $debtors = Debtor::query()
            ->with([
                'loans.paymentSchedules' => fn ($query) => $query->orderBy('date'),
                'loans.paymentSchedules.paidPaymentSchedules' => fn ($query) => $query
                    ->with('payment')
                    ->orderBy('id'),
            ])
            ->orderBy('lname')
            ->orderBy('fname')
            ->orderBy('id')
            ->paginate(25);

        return view('debtors.index', ['debtors' => $debtors]);
    }

    public function create(): View
    {
        return view('debtors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'fname' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'barangay' => ['required', 'string', 'max:255'],
            'town' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:debtors,email'],
            'cell_no' => ['required', 'string', 'max:12'],
            'reference' => ['required', 'string', 'max:255'],
            'reference_no' => ['required', 'string', 'max:12'],
            'occupation' => ['required', 'string', 'max:255'],
            'credit_limit' => ['required', 'numeric', 'min:0'],
        ]);

        Debtor::create($validated);

        return redirect()
            ->route('debtors.index')
            ->with('success', 'Debtor created successfully.');
    }

    public function show(Debtor $debtor): View
    {
        return view('debtors.show');
    }
}
