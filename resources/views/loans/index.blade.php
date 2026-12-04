<x-layouts.app title="Loans">
    <div class="flex flex-col gap-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loans</h1>
                <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                    {{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}
                </p>
            </div>

            <form method="GET" action="{{ route('loans.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <label for="type" class="text-sm font-medium text-stone-700 dark:text-stone-300">Filter type</label>
                <select id="type" name="type"
                    class="min-w-48 rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 shadow-sm focus:border-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-700/20 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100">
                    <option value="">All types</option>
                    @foreach ($loanTypes as $loanType)
                        <option value="{{ $loanType }}" @selected($selectedType === $loanType)>
                            {{ ucfirst($loanType) }}
                        </option>
                    @endforeach
                </select>
                <button type="submit"
                    class="rounded-lg bg-teal-800 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-700/40">
                    Apply
                </button>
            </form>
        </div>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Debtor details for each loan</caption>
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">ID</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Name</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Location</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Occupation</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Credit limit</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">#</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($loans as $loan)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <th scope="row" class="px-5 py-4 font-semibold">{{ $loan->id }}</th>
                            <td class="px-5 py-4">{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</td>
                            <td class="px-5 py-4">{{ $loan->debtor->town }}, {{ $loan->debtor->province }}</td>
                            <td class="px-5 py-4">{{ $loan->debtor->occupation }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">
                                ₱{{ number_format($loan->debtor->credit_limit, 2) }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('loans.show', $loan) }}"
                                    aria-label="View loan {{ $loan->id }}"
                                    class="rounded-md bg-teal-50 px-3 py-2 font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950 dark:text-teal-200 dark:hover:bg-teal-900">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">
                                No loans to display.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $loans->links() }}
    </div>
</x-layouts.app>
