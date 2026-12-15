<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::query()->with('debtor')->orderByDesc('release_date')->orderByDesc('id')->paginate(25);

        return view('loans.index', ['loans' => $loans]);
    }

    public function show(Loan $loan): View
    {
        $loan->load(['debtor', 'paymentSchedules.paidPaymentSchedules.payment']);
        $payments = $loan->paymentSchedules
            ->flatMap(fn ($schedule) => $schedule->paidPaymentSchedules)
            ->groupBy('payment_id')
            ->map(function ($allocations) {
                $payment = $allocations->first()->payment;
                $payment->setAttribute('loan_amount', $allocations->sum('amount'));

                return $payment;
            })
            ->sortByDesc('paid_at')
            ->values();

        return view('loans.show', ['loan' => $loan, 'payments' => $payments]);
    }
}
