<x-layouts.app title="Create Debtor">
    <div class="mx-auto max-w-3xl">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Create Debtor</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">Add a new debtor to the directory.</p>
        </div>

        <form method="POST" action="{{ route('debtors.store') }}"
            class="mt-6 grid grid-cols-1 gap-5 rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900 sm:grid-cols-2 sm:p-6">
            @csrf

            @php
                $fields = [
                    'fname' => ['First name', 'text'],
                    'lname' => ['Last name', 'text'],
                    'barangay' => ['Barangay', 'text'],
                    'town' => ['Town', 'text'],
                    'province' => ['Province', 'text'],
                    'email' => ['Email', 'email'],
                    'cell_no' => ['Cell number', 'text'],
                    'reference' => ['Reference', 'text'],
                    'reference_no' => ['Reference number', 'text'],
                    'occupation' => ['Occupation', 'text'],
                    'credit_limit' => ['Credit limit', 'number'],
                ];
            @endphp

            @foreach ($fields as $name => [$label, $type])
                <div class="{{ $name === 'credit_limit' ? 'sm:col-span-2' : '' }}">
                    <label for="{{ $name }}" class="block text-sm font-semibold">
                        {{ $label }}
                    </label>
                    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
                        value="{{ old($name) }}"
                        @if ($type === 'number') min="0" step="0.01" @endif
                        class="mt-2 block w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-stone-900 outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 dark:border-stone-700 dark:bg-stone-950 dark:text-stone-100"
                        required>
                    @error($name)
                        <p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <div class="flex flex-wrap gap-3 sm:col-span-2">
                <button type="submit"
                    class="inline-flex rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">
                    Create Debtor
                </button>
                <a href="{{ route('debtors.index') }}"
                    class="inline-flex rounded-lg border border-stone-300 px-4 py-2.5 text-sm font-semibold hover:bg-stone-50 dark:border-stone-700 dark:hover:bg-stone-800">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
