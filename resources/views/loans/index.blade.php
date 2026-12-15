<x-layouts.app title="Loans">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loans</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">{{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}</p>
        </div>
        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Loan directory</caption>
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300"><tr><th class="px-5 py-3">ID</th><th class="px-5 py-3">Debtor Name</th><th class="px-5 py-3">Type</th><th class="px-5 py-3">Terms</th><th class="px-5 py-3 text-right">Principal</th></tr></thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($loans as $loan)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50"><td class="px-5 py-4"><a class="font-semibold text-teal-800 hover:underline dark:text-teal-300" href="{{ route('loans.show', $loan) }}">{{ $loan->id }}</a></td><td class="px-5 py-4"><a class="hover:underline" href="{{ route('debtors.show', $loan->debtor) }}">{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</a></td><td class="px-5 py-4">{{ ucfirst($loan->type) }}</td><td class="px-5 py-4">{{ $loan->terms }}</td><td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td></tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No loans to display.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $loans->links() }}
    </div>
</x-layouts.app>
