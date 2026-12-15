<x-layouts.app title="Debtors">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">{{ number_format($debtors->total()) }} {{ Str::plural('debtor', $debtors->total()) }}</p>
        </div>
        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Debtor directory</caption>
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">ID</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Name</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Address</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Phone</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Credit Limit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($debtors as $debtor)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <td class="px-5 py-4">{{ $debtor->id }}</td>
                            <th scope="row" class="px-5 py-4 font-semibold"><a class="text-teal-800 hover:underline dark:text-teal-300" href="{{ route('debtors.show', $debtor) }}">{{ $debtor->lname }}, {{ $debtor->fname }}</a></th>
                            <td class="px-5 py-4">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</td>
                            <td class="px-5 py-4">{{ $debtor->cell_no }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($debtor->credit_limit, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No debtors to display.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $debtors->links() }}
    </div>
</x-layouts.app>
