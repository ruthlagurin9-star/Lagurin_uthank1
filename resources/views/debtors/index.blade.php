<x-layouts.app title="Debtors">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors List</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                List of all registered debtors
            </p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Registered debtors</caption>
                <thead class="border-b border-slate-800 bg-slate-900 text-white dark:border-slate-700 dark:bg-slate-800">
                    <tr>
                        <th scope="col" class="px-3 py-3 font-semibold">ID</th>
                        <th scope="col" class="px-3 py-3 font-semibold">Name</th>
                        <th scope="col" class="px-3 py-3 font-semibold">Address</th>
                        <th scope="col" class="px-3 py-3 font-semibold">Phone</th>
                        <th scope="col" class="px-3 py-3 text-right font-semibold">Credit Limit</th>
                        <th scope="col" class="px-3 py-3 text-center font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($debtors as $debtor)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <th scope="row" class="px-3 py-3 font-medium">{{ $debtor->id }}</th>
                            <td class="px-3 py-3">{{ $debtor->fname }} {{ $debtor->lname }}</td>
                            <td class="px-3 py-3">{{ $debtor->town }}, {{ $debtor->province }}</td>
                            <td class="px-3 py-3">{{ $debtor->cell_no }}</td>
                            <td class="px-3 py-3 text-right tabular-nums">₱{{ number_format($debtor->credit_limit, 2) }}</td>
                            <td class="px-3 py-3 text-center">
                                <a href="{{ route('debtors.show', $debtor) }}"
                                    aria-label="View {{ $debtor->fname }} {{ $debtor->lname }}"
                                    class="inline-flex rounded-md bg-sky-600 px-3 py-2 font-semibold text-white hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 dark:bg-sky-700 dark:hover:bg-sky-600 dark:focus:ring-offset-stone-900">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-10 text-center text-stone-600 dark:text-stone-400">No debtors to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $debtors->links() }}
    </div>
</x-layouts.app>
