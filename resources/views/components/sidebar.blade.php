@php $isActive = fn ($name) => $active === $name ? 'bg-[#F9F506] dark:bg-background-[#F9F506] shadow-sm ring-1 ring-border-light dark:ring-border-dark' : 'hover:bg-background-light dark:hover:bg-background-dark/50'; @endphp
<aside id="sidebar" class="-translate-x-full fixed md:flex flex-col w-72 h-screen bg-surface-light dark:bg-surface-dark border-r border-border-light dark:border-border-dark flex-shrink-0 transition-colors duration-200 z-20 md:translate-x-0 bg-background-light dark:bg-background-dark">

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
