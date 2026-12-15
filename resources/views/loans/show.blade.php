<x-layouts.app title="View Loan">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('loans.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">← All loans</a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Loan #{{ $loan->id }}</h1>
        </div>
        <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <h2 class="text-xl font-semibold">Loan Details</h2>
            <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div><dt class="text-sm text-stone-500">Debtor</dt><dd><a class="text-teal-800 hover:underline dark:text-teal-300" href="{{ route('debtors.show', $loan->debtor) }}">{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</a></dd></div>
                <div><dt class="text-sm text-stone-500">Type</dt><dd>{{ ucfirst($loan->type) }}</dd></div>
                <div><dt class="text-sm text-stone-500">Terms</dt><dd>{{ $loan->terms }}</dd></div>
                <div><dt class="text-sm text-stone-500">Principal</dt><dd>₱{{ number_format($loan->principal, 2) }}</dd></div>
                <div><dt class="text-sm text-stone-500">Interest Rate</dt><dd>{{ $loan->interest_rate }}%</dd></div>
                <div><dt class="text-sm text-stone-500">Status</dt><dd>{{ ucfirst($loan->status) }}</dd></div>
                <div><dt class="text-sm text-stone-500">Start Date</dt><dd>{{ $loan->start_date }}</dd></div>
                <div><dt class="text-sm text-stone-500">End Date</dt><dd>{{ $loan->end_date }}</dd></div>
                <div><dt class="text-sm text-stone-500">Release Date</dt><dd>{{ $loan->release_date }}</dd></div>
                @if ($loan->remarks)<div class="sm:col-span-2 lg:col-span-3"><dt class="text-sm text-stone-500">Remarks</dt><dd>{{ $loan->remarks }}</dd></div>@endif
            </dl>
        </section>
        <section class="flex flex-col gap-4">
            <h2 class="text-xl font-semibold">Recorded Payments</h2>
            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Payments recorded for loan {{ $loan->id }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300"><tr><th class="px-5 py-3">Date</th><th class="px-5 py-3">OR No</th><th class="px-5 py-3">Payee</th><th class="px-5 py-3 text-right">Amount</th></tr></thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($payments as $payment)
                            <tr><td class="px-5 py-4">{{ \Illuminate\Support\Carbon::parse($payment->paid_at)->format('M j, Y') }}</td><td class="px-5 py-4">{{ $payment->receipt_no }}</td><td class="px-5 py-4">{{ $payment->payor }}</td><td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($payment->loan_amount, 2) }}</td></tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No payments recorded for this loan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
