<x-layouts.app title="Debtors">
    <div class="flex flex-col gap-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors</h1>
            </div>
            <a href="{{ route('debtors.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">
                Create Debtor
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-lg border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-semibold text-teal-800 dark:border-teal-900 dark:bg-teal-950 dark:text-teal-200"
                role="status">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-auto border-collapse text-left text-xs">
                <caption class="sr-only">Debtor directory</caption>
                <thead>
                    <tr>
                        <th scope="col" class="border border-stone-500 px-1 py-0.5 font-semibold">TIME</th>
                        <th scope="col" class="border border-stone-500 px-1 py-0.5 font-semibold">DEBTOR NAME</th>
                        <th scope="col" class="border border-stone-500 px-1 py-0.5 font-semibold">AMOUNT OF CREDIT</th>
                        <th scope="col" class="border border-stone-500 px-1 py-0.5 font-semibold">PAYMENT ALLOCATION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($debtors as $debtor)
                        @php
                            $paymentAllocations = $debtor->loans
                                ->flatMap(fn ($loan) => $loan->paymentSchedules->flatMap(
                                    fn ($schedule) => $schedule->paidPaymentSchedules->map(
                                        fn ($allocation) => [
                                            'payment' => $allocation->payment,
                                            'schedule' => $schedule,
                                            'allocation' => $allocation,
                                        ],
                                    ),
                                ))
                                ->groupBy(fn ($item) => $item['payment']->id)
                                ->sortBy(fn ($allocations) => $allocations->first()['payment']->paid_at);
                        @endphp
                        <tr class="align-top">
                            <td class="whitespace-nowrap border border-stone-500 px-1 py-0.5 text-center tabular-nums">
                                <ul class="flex flex-col gap-1">
                                    @forelse ($paymentAllocations as $allocations)
                                        <li>
                                            <span class="inline-flex rounded bg-teal-50 px-1.5 py-0.5 font-medium text-teal-800 dark:bg-teal-950 dark:text-teal-200">
                                                {{ \Carbon\Carbon::parse($allocations->first()['payment']->paid_at)->format('g:i A') }}
                                            </span>
                                        </li>
                                    @empty
                                        <li class="text-stone-500 dark:text-stone-400">-</li>
                                    @endforelse
                                </ul>
                            </td>
                            <th scope="row" class="whitespace-nowrap border border-stone-500 px-1 py-0.5 font-normal">
                                <a href="{{ route('debtors.show', $debtor) }}"
                                    aria-label="View {{ $debtor->fname }} {{ $debtor->lname }}"
                                    class="hover:underline">
                                    {{ Str::upper($debtor->fname.' '.$debtor->lname) }}
                                </a>
                            </th>
                            <td class="whitespace-nowrap border border-stone-500 px-1 py-0.5 tabular-nums">
                                ₱{{ number_format((float) $debtor->credit_limit, 2) }}
                            </td>
                            <td class="border border-stone-500 px-1 py-0.5">
                                <ul class="flex flex-col gap-1">
                                    @forelse ($paymentAllocations as $allocations)
                                        <li>
                                            <ul class="flex flex-col gap-1">
                                                @foreach ($allocations as $item)
                                                    <li class="whitespace-nowrap">
                                                        {{ \Carbon\Carbon::parse($item['schedule']->date)->format('M Y') }}
                                                        {{ number_format((float) $item['allocation']->amount, 2) }}
                                                        Bal: {{ $item['schedule']->balance === null
                                                        ? '-'
                                                            : number_format((float) $item['schedule']->balance, 2) }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </li>
                                    @empty
                                        <li class="text-stone-500 dark:text-stone-400">No payment allocations</li>
                                    @endforelse
                                </ul>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="border border-stone-500 px-1 py-2 text-center text-stone-600 dark:text-stone-400">No debtors to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $debtors->links() }}
    </div>
</x-layouts.app>
