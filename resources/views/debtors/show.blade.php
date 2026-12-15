<x-layouts.app title="View Debtor">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('debtors.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">← All debtors</a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $debtor->fname }} {{ $debtor->lname }}</h1>
        </div>
        <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <h2 class="text-xl font-semibold">Debtor Details</h2>
            <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div><dt class="text-sm text-stone-500">ID</dt><dd>{{ $debtor->id }}</dd></div>
                <div><dt class="text-sm text-stone-500">Name</dt><dd>{{ $debtor->fname }} {{ $debtor->lname }}</dd></div>
                <div><dt class="text-sm text-stone-500">Address</dt><dd>{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd></div>
                <div><dt class="text-sm text-stone-500">Phone</dt><dd>{{ $debtor->cell_no }}</dd></div>
                <div><dt class="text-sm text-stone-500">Email</dt><dd>{{ $debtor->email }}</dd></div>
                <div><dt class="text-sm text-stone-500">Credit Limit</dt><dd>₱{{ number_format($debtor->credit_limit, 2) }}</dd></div>
            </dl>
        </section>
        <section class="flex flex-col gap-4">
            <h2 class="text-xl font-semibold">Loans</h2>
            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="border-b border-stone-200 bg-stone-50 dark:border-stone-800 dark:bg-stone-900"><tr><th class="px-5 py-3">ID</th><th class="px-5 py-3">Type</th><th class="px-5 py-3">Terms</th><th class="px-5 py-3 text-right">Principal</th><th class="px-5 py-3">Status</th></tr></thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($debtor->loans as $loan)
                            <tr><td class="px-5 py-4"><a class="font-semibold text-teal-800 hover:underline dark:text-teal-300" href="{{ route('loans.show', $loan) }}">{{ $loan->id }}</a></td><td class="px-5 py-4">{{ ucfirst($loan->type) }}</td><td class="px-5 py-4">{{ $loan->terms }}</td><td class="px-5 py-4 text-right">₱{{ number_format($loan->principal, 2) }}</td><td class="px-5 py-4">{{ ucfirst($loan->status) }}</td></tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No loans recorded for this debtor.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
