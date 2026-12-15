<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DailyCollectionReportController extends Controller
{
    public function __invoke(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $date = $validated['date'] ?? null;
        $payments = collect();

        if ($date !== null) {
            $payments = Payment::query()
                ->whereDate('paid_at', $date)
                ->with([
                    'paidPaymentSchedules.paymentSchedule.paidPaymentSchedules.payment',
                ])
                ->orderBy('paid_at')
                ->orderBy('id')
                ->get();

            foreach ($payments as $payment) {
                foreach ($payment->paidPaymentSchedules as $allocation) {
                    $schedule = $allocation->paymentSchedule;
                    $paidThroughThisReceipt = $schedule->paidPaymentSchedules
                        ->filter(function ($scheduleAllocation) use ($payment): bool {
                            return Carbon::parse($scheduleAllocation->payment->paid_at)
                                ->lessThanOrEqualTo($payment->paid_at);
                        })
                        ->sum('amount');

                    $allocation->setAttribute(
                        'balance_after_payment',
                        max(0, (float) $schedule->payable - (float) $paidThroughThisReceipt),
                    );
                }
            }
        }

        return view('reports.daily-collection', [
            'date' => $date,
            'payments' => $payments,
        ]);
    }
}
