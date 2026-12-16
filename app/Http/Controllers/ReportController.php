<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function dailyCollection(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $date = $validated['date'] ?? null;
        $payments = collect();

        if ($date !== null) {
            $payments = Payment::query()
                ->whereDate('paid_at', $date)
                ->with('paidPaymentSchedules.paymentSchedule')
                ->orderBy('paid_at')
                ->orderBy('id')
                ->get();
        }

        return view('reports.daily-collection', compact('date', 'payments'));
    }

    public function overdue()
    {
        $today = Carbon::now();

        PaymentSchedule::where('balance', '>', 0)
            ->where('date', '<', $today)->get();

        return $overdue;
    }
}
