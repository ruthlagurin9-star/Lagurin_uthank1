<x-layouts.app title="Debtor details">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('debtors.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">
                &larr; Back to debtors
            </a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Debtor Details</h1>
        </div>

        <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <h2 class="text-lg font-semibold">Debtor Info</h2>
            <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Name</dt>
                    <dd class="mt-1 font-medium">{{ $debtor->fname }} {{ $debtor->lname }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Address</dt>
                    <dd class="mt-1 font-medium">{{ $debtor->town }}, {{ $debtor->province }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Phone</dt>
                    <dd class="mt-1 font-medium">{{ $debtor->cell_no }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Email</dt>
                    <dd class="mt-1 font-medium">{{ $debtor->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Occupation</dt>
                    <dd class="mt-1 font-medium">{{ $debtor->occupation }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Credit Limit</dt>
                    <dd class="mt-1 font-medium">₱{{ number_format($debtor->credit_limit, 2) }}</dd>
                </div>
            </dl>
        </section>
    </div>
</x-layouts.app>
