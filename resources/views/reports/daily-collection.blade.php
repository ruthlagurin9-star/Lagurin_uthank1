<x-layouts.app title="Daily Collection Report">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Daily Collection Report</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                View payments received on a selected date.
            </p>
        </div>

        <form method="GET" action="{{ route('reports.daily-collection') }}"
            class="flex flex-col items-start gap-4 rounded-xl border border-stone-200 bg-white p-5 sm:flex-row sm:items-end dark:border-stone-800 dark:bg-stone-900">
            <div class="flex w-full flex-col gap-2 sm:max-w-xs">
                <label for="date" class="text-sm font-semibold">Report date</label>
                <input id="date" name="date" type="date" value="{{ old('date', $date) }}" required
                    class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 shadow-sm focus:border-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-700/20 dark:border-stone-700 dark:bg-stone-950 dark:text-stone-100">
                @error('date')
                    <p class="text-sm text-red-700 dark:text-red-300" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="inline-flex items-center justify-center rounded-lg bg-teal-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2 dark:bg-teal-700 dark:hover:bg-teal-600">
                Generate Report
            </button>
        </form>

        @if ($date !== null)
            <section class="flex flex-col gap-3" aria-labelledby="report-results-heading">
                <div>
                    <h2 id="report-results-heading" class="text-xl font-semibold">Collections for {{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</h2>
                    <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">
                        {{ number_format($payments->count()) }} {{ Str::plural('payment', $payments->count()) }}
                    </p>
                </div>

                <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                    <table class="w-full min-w-[700px] text-left text-sm">
                        <caption class="sr-only">Payments received on {{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</caption>
                        <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-semibold">TIME</th>
                                <th scope="col" class="px-5 py-3 font-semibold">DEBTOR NAME</th>
                                <th scope="col" class="px-5 py-3 text-right font-semibold">AMOUNT</th>
                                <th scope="col" class="px-5 py-3 font-semibold">PAYMENT ALLOCATION</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                            @forelse ($payments as $payment)
                                <tr class="align-top hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                    <td class="whitespace-nowrap px-5 py-4 tabular-nums">
                                        {{ \Carbon\Carbon::parse($payment->paid_at)->format('g:i A') }}
                                    </td>
                                    <th scope="row" class="px-5 py-4 font-semibold">{{ Str::upper($payment->payor) }}</th>
                                    <td class="whitespace-nowrap px-5 py-4 text-right tabular-nums">
                                        {{ number_format((float) $payment->amount, 2) }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <ul class="flex flex-col gap-1">
                                            @forelse ($payment->paidPaymentSchedules->sortBy(fn ($allocation) => $allocation->paymentSchedule->date) as $allocation)
                                                <li class="whitespace-nowrap">
                                                    {{ \Carbon\Carbon::parse($allocation->paymentSchedule->date)->format('M Y') }}
                                                    {{ number_format((float) $allocation->amount, 2) }}
                                                    Bal: {{ $allocation->paymentSchedule->balance === null
                                                        ? '-'
                                                        : number_format((float) $allocation->paymentSchedule->balance, 2) }}
                                                </li>
                                            @empty
                                                <li class="text-stone-500 dark:text-stone-400">No allocation details</li>
                                            @endforelse
                                        </ul>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">
                                        No payments were received on this date.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
</x-layouts.app>
