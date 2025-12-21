@extends('layouts.dashboard')
@section('title', 'Dashboard — FreelanceFi')
@section('dashboard-content')
    <!-- Main Content -->
    <!-- Header & Filters Section -->
    <div class="w-full max-w-[960px] mx-auto ">
        <div class=" flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <h1 class="text-[#181811] dark:text-white text-[32px] md:text-[40px] font-bold leading-tight tracking-tight">
                    Dashboard</h1>
                <p class="text-neutral-500 dark:text-neutral-400 mt-2 font-medium">Welcome back, Alex.</p>
            </div>
            <!-- Filter Chips -->
            <div class="flex flex-wrap gap-2">
                <button
                    class="flex h-9 items-center px-4 rounded-full bg-white dark:bg-card-dark border border-border-light dark:border-border-dark hover:border-neutral-300 dark:hover:border-neutral-600 transition-all">
                    <p class="text-neutral-600 dark:text-neutral-300 text-sm font-medium">Last 7 Days</p>
                </button>
                <button
                    class="flex h-9 items-center px-4 rounded-full bg-white dark:bg-card-dark border border-border-light dark:border-border-dark hover:border-neutral-300 dark:hover:border-neutral-600 transition-all">
                    <p class="text-neutral-600 dark:text-neutral-300 text-sm font-medium">Last 15 Days</p>
                </button>
                <button class="flex h-9 items-center px-4 rounded-full bg-primary text-[#181811] shadow-sm transition-all">
                    <p class="text-sm font-bold">Last 30 Days</p>
                </button>
            </div>
        </div>
        <!-- KPI Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4">
            <!-- Income -->
            <div
                class="flex flex-col gap-4 p-6 rounded-lg bg-white dark:bg-card-dark border border-border-light dark:border-border-dark shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="p-2 rounded-full bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400">
                            <span class="material-symbols-outlined text-[20px]">trending_up</span>
                        </div>
                        <p class="text-neutral-500 dark:text-neutral-400 text-sm font-semibold uppercase tracking-wide">
                            Total Income</p>
                    </div>
                </div>
                <div>
                    <p class="text-[#181811] dark:text-white text-3xl font-bold tracking-tight mb-1">{{$incomes->sum('income_amount')}}</p>
                    <p class="text-green-600 dark:text-green-400 text-sm font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">arrow_upward</span>
                        12% vs last period
                    </p>
                </div>
            </div>
            <!-- Expense -->
            <div
                class="flex flex-col gap-4 p-6 rounded-lg bg-white dark:bg-card-dark border border-border-light dark:border-border-dark shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="p-2 rounded-full bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400">
                            <span class="material-symbols-outlined text-[20px]">trending_down</span>
                        </div>
                        <p class="text-neutral-500 dark:text-neutral-400 text-sm font-semibold uppercase tracking-wide">
                            Total Expense</p>
                    </div>
                </div>
                <div>
                    <p class="text-[#181811] dark:text-white text-3xl font-bold tracking-tight mb-1">$850.00</p>
                    <p class="text-red-600 dark:text-red-400 text-sm font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">arrow_downward</span>
                        5% vs last period
                    </p>
                </div>
            </div>
            <!-- Net Profit -->
            <div
                class="flex flex-col gap-4 p-6 rounded-lg bg-white dark:bg-card-dark border border-border-light dark:border-border-dark shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                <div
                    class="absolute right-0 top-0 w-32 h-32 bg-primary/10 rounded-full -mr-10 -mt-10 blur-2xl group-hover:bg-primary/20 transition-all">
                </div>
                <div class="flex items-center justify-between relative z-10">
                    <div class="flex items-center gap-2">
                        <div class="p-2 rounded-full bg-primary/20 dark:bg-primary/10 text-neutral-800 dark:text-primary">
                            <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
                        </div>
                        <p class="text-neutral-500 dark:text-neutral-400 text-sm font-semibold uppercase tracking-wide">Net
                            Profit</p>
                    </div>
                </div>
                <div class="relative z-10">
                    <p class="text-[#181811] dark:text-white text-3xl font-bold tracking-tight mb-1">$3,400.00</p>
                    <div class="flex items-center gap-2">
                        <span
                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-[#E8F5E9] text-[#1B5E20] dark:bg-green-900/40 dark:text-green-300">
                            HEALTHY
                        </span>
                        <p class="text-neutral-500 dark:text-neutral-400 text-sm">On track</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Recent Transactions Section -->
        <div class="pt-6">
            <div class="flex items-center justify-between mb-4 px-2">
                <h2 class="text-[#181811] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em]">Recent
                    Transactions</h2>
                <button
                    class="text-sm font-bold text-neutral-500 hover:text-neutral-800 dark:text-neutral-400 dark:hover:text-white transition-colors">View
                    All</button>
            </div>
            <div
                class="bg-white dark:bg-card-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm overflow-hidden">
                <!-- Transaction Item 1 -->
                <div
                    class="group flex flex-col sm:flex-row sm:items-center justify-between p-4 border-b border-border-light dark:border-border-dark hover:bg-background-light dark:hover:bg-neutral-800/50 transition-colors cursor-pointer gap-4 sm:gap-0">
                    <div class="flex items-center gap-4">
                        <div
                            class="size-12 rounded-full bg-neutral-100 dark:bg-background-dark flex items-center justify-center shrink-0 text-neutral-600 dark:text-neutral-300 group-hover:bg-white dark:group-hover:bg-neutral-700 transition-colors shadow-sm">
                            <span class="material-symbols-outlined">design_services</span>
                        </div>
                        <div class="flex flex-col">
                            <p class="text-[#181811] dark:text-white font-bold text-base">Website Redesign - Acme Corp</p>
                            <p class="text-neutral-500 dark:text-neutral-400 text-sm font-medium">Oct 24, 2023 • Project
                                Milestone</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-6 sm:w-1/2">
                        <span
                            class="px-3 py-1 rounded-full bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark text-xs font-bold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">Income</span>
                        <p class="text-[#181811] dark:text-white font-bold text-lg tabular-nums">+$2,400.00</p>
                    </div>
                </div>
                <!-- Transaction Item 2 -->
                <div
                    class="group flex flex-col sm:flex-row sm:items-center justify-between p-4 border-b border-border-light dark:border-border-dark hover:bg-background-light dark:hover:bg-neutral-800/50 transition-colors cursor-pointer gap-4 sm:gap-0">
                    <div class="flex items-center gap-4">
                        <div
                            class="size-12 rounded-full bg-neutral-100 dark:bg-background-dark flex items-center justify-center shrink-0 text-neutral-600 dark:text-neutral-300 group-hover:bg-white dark:group-hover:bg-neutral-700 transition-colors shadow-sm">
                            <span class="material-symbols-outlined">subscriptions</span>
                        </div>
                        <div class="flex flex-col">
                            <p class="text-[#181811] dark:text-white font-bold text-base">Figma Subscription</p>
                            <p class="text-neutral-500 dark:text-neutral-400 text-sm font-medium">Oct 22, 2023 • Software
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-6 sm:w-1/2">
                        <span
                            class="px-3 py-1 rounded-full bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark text-xs font-bold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">Expense</span>
                        <p class="text-[#181811] dark:text-white font-bold text-lg tabular-nums">-$15.00</p>
                    </div>
                </div>
                <!-- Transaction Item 3 -->
                <div
                    class="group flex flex-col sm:flex-row sm:items-center justify-between p-4 border-b border-border-light dark:border-border-dark hover:bg-background-light dark:hover:bg-neutral-800/50 transition-colors cursor-pointer gap-4 sm:gap-0">
                    <div class="flex items-center gap-4">
                        <div
                            class="size-12 rounded-full bg-neutral-100 dark:bg-background-dark flex items-center justify-center shrink-0 text-neutral-600 dark:text-neutral-300 group-hover:bg-white dark:group-hover:bg-neutral-700 transition-colors shadow-sm">
                            <span class="material-symbols-outlined">campaign</span>
                        </div>
                        <div class="flex flex-col">
                            <p class="text-[#181811] dark:text-white font-bold text-base">Social Media Ads</p>
                            <p class="text-neutral-500 dark:text-neutral-400 text-sm font-medium">Oct 20, 2023 • Marketing
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-6 sm:w-1/2">
                        <span
                            class="px-3 py-1 rounded-full bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark text-xs font-bold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">Expense</span>
                        <p class="text-[#181811] dark:text-white font-bold text-lg tabular-nums">-$120.50</p>
                    </div>
                </div>
                <!-- Transaction Item 4 -->
                <div
                    class="group flex flex-col sm:flex-row sm:items-center justify-between p-4 hover:bg-background-light dark:hover:bg-neutral-800/50 transition-colors cursor-pointer gap-4 sm:gap-0">
                    <div class="flex items-center gap-4">
                        <div
                            class="size-12 rounded-full bg-neutral-100 dark:bg-background-dark flex items-center justify-center shrink-0 text-neutral-600 dark:text-neutral-300 group-hover:bg-white dark:group-hover:bg-neutral-700 transition-colors shadow-sm">
                            <span class="material-symbols-outlined">psychology</span>
                        </div>
                        <div class="flex flex-col">
                            <p class="text-[#181811] dark:text-white font-bold text-base">Consulting Session - TechStart</p>
                            <p class="text-neutral-500 dark:text-neutral-400 text-sm font-medium">Oct 18, 2023 • Hourly</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-6 sm:w-1/2">
                        <span
                            class="px-3 py-1 rounded-full bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark text-xs font-bold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">Income</span>
                        <p class="text-[#181811] dark:text-white font-bold text-lg tabular-nums">+$450.00</p>
                    </div>
                </div>
            </div>
            <div class="mt-4 flex justify-center md:justify-end">
                <button
                    class="flex items-center gap-2 text-sm font-semibold text-neutral-500 dark:text-neutral-400 hover:text-[#181811] dark:hover:text-primary transition-colors">
                    Load more transactions
                    <span class="material-symbols-outlined text-[18px]">expand_more</span>
                </button>
            </div>
        </div>
    </div>
@endsection
