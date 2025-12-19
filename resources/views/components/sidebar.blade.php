@php $isActive = fn ($name) => $active === $name ? 'bg-[#F9F506] dark:bg-background-[#F9F506] shadow-sm ring-1 ring-border-light dark:ring-border-dark' : 'hover:bg-background-light dark:hover:bg-background-dark/50'; @endphp 
<aside class="hidden fixed md:flex flex-col w-72 h-screen bg-surface-light dark:bg-surface-dark border-r border-border-light dark:border-border-dark flex-shrink-0 transition-colors duration-200">
     {{-- <aside id="sidebar"
    class="fixed inset-y-0 left-0 z-40 w-72 bg-surface-light dark:bg-surface-dark border-r border-border-light dark:border-border-dark transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out"> --}}
    <div class="p-6"> <!-- Navigation -->
        <nav class="flex flex-col gap-2"> <!-- Dashboard --> <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-full transition-colors {{ $isActive('dashboard') }}">
                <span class="material-symbols-outlined">dashboard</span> <span
                    class="text-sm font-medium">Dashboard</span> </a> <!-- Income --> <a
                href="{{ route('new-income.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-full transition-colors {{ $isActive('income') }}"> <span
                    class="material-symbols-outlined">account_balance_wallet</span> <span
                    class="text-sm font-medium">Income</span> </a> <!-- Expenses --> <a
                href="{{ route('log-expenses.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-full transition-colors {{ $isActive('expenses') }}">
                <span class="material-symbols-outlined">receipt_long</span> <span
                    class="text-sm font-medium">Expenses</span> </a> <!-- Reports --> <a
                href="{{ route('reports.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-full transition-colors {{ $isActive('reports') }}">
                <span class="material-symbols-outlined">bar_chart</span> <span
                    class="text-sm font-medium">Reports</span> </a> </nav>
    </div> <!-- Footer -->
    <div class=" p-6"> <a href="{{ route('settings.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-full hover:bg-background-light dark:hover:bg-background-dark/50 transition-colors">
            <span class="material-symbols-outlined">settings</span> <span class="text-sm font-medium">Settings</span>
        </a> </div>
</aside>
