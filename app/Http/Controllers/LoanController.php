<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'type' => ['nullable', 'string'],
        ]);
        $selectedType = $validated['type'] ?? null;
        $loanTypes = Loan::query()
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        $loans = Loan::query()
            ->with('debtor:id,fname,lname,town,province,occupation,credit_limit')
            ->when($selectedType, fn ($query) => $query->where('type', $selectedType))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'loanTypes' => $loanTypes,
            'selectedType' => $selectedType,
        ]);
    }

    public function show(Loan $loan): View
    {
        $loan->load('debtor')
            ->loadSum('paymentSchedules', 'balance');

        return view('loans.show', ['loan' => $loan]);
    }
}
