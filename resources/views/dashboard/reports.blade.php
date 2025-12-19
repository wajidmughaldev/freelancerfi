@extends('layouts.dashboard')
@section('title', 'Financial Reports — FreelanceFi')
@section('dashboard-content')

    <!-- Main Content -->
    <div class="flex flex-col max-w-[1024px] mx-auto w-full gap-8">
        <!-- Page Header -->
        <div class="flex flex-wrap justify-between items-end gap-4">
            <div class="flex flex-col gap-2">
                <h1 class="text-[#111318] dark:text-white text-3xl sm:text-4xl font-black leading-tight tracking-[-0.033em]">
                    Financial Reports</h1>
                <p class="text-[#616f89] dark:text-gray-400 text-base font-normal">Track your income, expenses, and net
                    profit over time.</p>
            </div>
            <button
                class="flex items-center gap-2 cursor-pointer justify-center rounded-lg h-10 px-4 bg-white dark:bg-gray-800 border border-[#dbdfe6] dark:border-gray-700 text-[#111318] dark:text-white text-sm font-bold shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <span class="material-symbols-outlined text-[20px]">download</span>
                <span class="truncate">Export Report</span>
            </button>
        </div>
        <!-- Date Filter -->
        <div
            class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white dark:bg-[#1A202C] p-2 rounded-xl shadow-sm border border-[#f0f2f4] dark:border-gray-800">
            <div class="flex w-full sm:w-auto p-1 bg-[#f0f2f4] dark:bg-gray-800 rounded-lg">
                <label class="flex-1 sm:flex-none cursor-pointer">
                    <input class="peer sr-only" name="date-range" type="radio" />
                    <div
                        class="px-4 py-2 rounded-md text-sm font-medium text-[#616f89] dark:text-gray-400 peer-checked:bg-white dark:peer-checked:bg-gray-700 peer-checked:text-[#111318] dark:peer-checked:text-white peer-checked:shadow-sm transition-all text-center">
                        Last 30 Days</div>
                </label>
                <label class="flex-1 sm:flex-none cursor-pointer">
                    <input class="peer sr-only" name="date-range" type="radio" />
                    <div
                        class="px-4 py-2 rounded-md text-sm font-medium text-[#616f89] dark:text-gray-400 peer-checked:bg-white dark:peer-checked:bg-gray-700 peer-checked:text-[#111318] dark:peer-checked:text-white peer-checked:shadow-sm transition-all text-center">
                        Last Quarter</div>
                </label>
                <label class="flex-1 sm:flex-none cursor-pointer">
                    <input checked="" class="peer sr-only" name="date-range" type="radio" />
                    <div
                        class="px-4 py-2 rounded-md text-sm font-medium text-[#616f89] dark:text-gray-400 peer-checked:bg-white dark:peer-checked:bg-gray-700 peer-checked:text-[#111318] dark:peer-checked:text-white peer-checked:shadow-sm transition-all text-center">
                        Year-to-Date</div>
                </label>
                <label class="flex-1 sm:flex-none cursor-pointer">
                    <input class="peer sr-only" name="date-range" type="radio" />
                    <div
                        class="px-4 py-2 rounded-md text-sm font-medium text-[#616f89] dark:text-gray-400 peer-checked:bg-white dark:peer-checked:bg-gray-700 peer-checked:text-[#111318] dark:peer-checked:text-white peer-checked:shadow-sm transition-all text-center">
                        Custom</div>
                </label>
            </div>
            <div class="hidden sm:flex items-center px-3 text-sm text-[#616f89] dark:text-gray-400 font-medium">
                <span class="material-symbols-outlined mr-2 text-[18px]">calendar_today</span>
                Jan 1, 2023 - Oct 25, 2023
            </div>
        </div>
        <!-- KPI Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div
                class="bg-white dark:bg-[#1A202C] rounded-xl p-6 border border-[#dbdfe6] dark:border-gray-800 shadow-sm flex flex-col gap-1">
                <p class="text-[#616f89] dark:text-gray-400 text-sm font-medium uppercase tracking-wide">Net Profit</p>
                <div class="flex items-end justify-between">
                    <p class="text-[#111318] dark:text-white text-3xl font-bold tracking-tight font-mono">$12,450.00</p>
                    <div class="flex items-center text-[#07883b] bg-[#07883b]/10 px-2 py-1 rounded text-xs font-bold">
                        <span class="material-symbols-outlined text-[14px] mr-0.5">trending_up</span>
                        15%
                    </div>
                </div>
            </div>
            <div
                class="bg-white dark:bg-[#1A202C] rounded-xl p-6 border border-[#dbdfe6] dark:border-gray-800 shadow-sm flex flex-col gap-1">
                <p class="text-[#616f89] dark:text-gray-400 text-sm font-medium uppercase tracking-wide">Total Income</p>
                <div class="flex items-end justify-between">
                    <p class="text-[#111318] dark:text-white text-3xl font-bold tracking-tight font-mono">$18,200.00</p>
                    <div class="flex items-center text-[#07883b] bg-[#07883b]/10 px-2 py-1 rounded text-xs font-bold">
                        <span class="material-symbols-outlined text-[14px] mr-0.5">trending_up</span>
                        8%
                    </div>
                </div>
            </div>
            <div
                class="bg-white dark:bg-[#1A202C] rounded-xl p-6 border border-[#dbdfe6] dark:border-gray-800 shadow-sm flex flex-col gap-1">
                <p class="text-[#616f89] dark:text-gray-400 text-sm font-medium uppercase tracking-wide">Total Expenses</p>
                <div class="flex items-end justify-between">
                    <p class="text-[#111318] dark:text-white text-3xl font-bold tracking-tight font-mono">$5,750.00</p>
                    <div class="flex items-center text-[#e73908] bg-[#e73908]/10 px-2 py-1 rounded text-xs font-bold">
                        <span class="material-symbols-outlined text-[14px] mr-0.5">trending_down</span>
                        2%
                    </div>
                </div>
            </div>
        </div>
        <!-- Breakdown Tables Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Income by Client -->
            <div
                class="bg-white dark:bg-[#1A202C] rounded-xl border border-[#dbdfe6] dark:border-gray-800 shadow-sm overflow-hidden flex flex-col">
                <div class="px-6 py-4 border-b border-[#f0f2f4] dark:border-gray-800 flex justify-between items-center">
                    <h3 class="text-[#111318] dark:text-white text-lg font-bold">Income by Client</h3>
                    <a class="text-primary text-sm font-medium hover:underline" href="#">View All</a>
                </div>
                <div class="flex-1 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-[#f8f9fa] dark:bg-gray-800/50 text-[#616f89] dark:text-gray-400 text-xs uppercase tracking-wider font-semibold border-b border-[#f0f2f4] dark:border-gray-800">
                                <th class="px-6 py-3 font-medium">Client</th>
                                <th class="px-6 py-3 font-medium text-right">Transactions</th>
                                <th class="px-6 py-3 font-medium text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f0f2f4] dark:divide-gray-800">
                            <tr class="group hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium text-[#111318] dark:text-white">TechFlow Inc.</td>
                                <td class="px-6 py-4 text-sm text-[#616f89] dark:text-gray-400 text-right font-mono">12</td>
                                <td class="px-6 py-4 text-sm font-bold text-[#111318] dark:text-white text-right font-mono">
                                    $8,450.00</td>
                            </tr>
                            <tr class="group hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium text-[#111318] dark:text-white">Designify Studio
                                </td>
                                <td class="px-6 py-4 text-sm text-[#616f89] dark:text-gray-400 text-right font-mono">5</td>
                                <td class="px-6 py-4 text-sm font-bold text-[#111318] dark:text-white text-right font-mono">
                                    $5,200.00</td>
                            </tr>
                            <tr class="group hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium text-[#111318] dark:text-white">Global Solutions
                                </td>
                                <td class="px-6 py-4 text-sm text-[#616f89] dark:text-gray-400 text-right font-mono">3</td>
                                <td class="px-6 py-4 text-sm font-bold text-[#111318] dark:text-white text-right font-mono">
                                    $3,100.00</td>
                            </tr>
                            <tr class="group hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium text-[#111318] dark:text-white">StartUp Alpha</td>
                                <td class="px-6 py-4 text-sm text-[#616f89] dark:text-gray-400 text-right font-mono">2</td>
                                <td class="px-6 py-4 text-sm font-bold text-[#111318] dark:text-white text-right font-mono">
                                    $1,450.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Top Expense Categories -->
            <div
                class="bg-white dark:bg-[#1A202C] rounded-xl border border-[#dbdfe6] dark:border-gray-800 shadow-sm overflow-hidden flex flex-col">
                <div class="px-6 py-4 border-b border-[#f0f2f4] dark:border-gray-800 flex justify-between items-center">
                    <h3 class="text-[#111318] dark:text-white text-lg font-bold">Expense Categories</h3>
                    <a class="text-primary text-sm font-medium hover:underline" href="#">View All</a>
                </div>
                <div class="flex-1 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-[#f8f9fa] dark:bg-gray-800/50 text-[#616f89] dark:text-gray-400 text-xs uppercase tracking-wider font-semibold border-b border-[#f0f2f4] dark:border-gray-800">
                                <th class="px-6 py-3 font-medium">Category</th>
                                <th class="px-6 py-3 font-medium text-right">% of Total</th>
                                <th class="px-6 py-3 font-medium text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f0f2f4] dark:divide-gray-800">
                            <tr class="group hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td
                                    class="px-6 py-4 text-sm font-medium text-[#111318] dark:text-white flex items-center gap-2">
                                    <div class="size-2 rounded-full bg-[#135bec]"></div>
                                    Software Subscriptions
                                </td>
                                <td class="px-6 py-4 text-sm text-[#616f89] dark:text-gray-400 text-right font-mono">45%
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-[#111318] dark:text-white text-right font-mono">
                                    $2,580.00</td>
                            </tr>
                            <tr class="group hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td
                                    class="px-6 py-4 text-sm font-medium text-[#111318] dark:text-white flex items-center gap-2">
                                    <div class="size-2 rounded-full bg-[#3b82f6]"></div>
                                    Office Equipment
                                </td>
                                <td class="px-6 py-4 text-sm text-[#616f89] dark:text-gray-400 text-right font-mono">25%
                                </td>
                                <td
                                    class="px-6 py-4 text-sm font-bold text-[#111318] dark:text-white text-right font-mono">
                                    $1,430.00</td>
                            </tr>
                            <tr class="group hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td
                                    class="px-6 py-4 text-sm font-medium text-[#111318] dark:text-white flex items-center gap-2">
                                    <div class="size-2 rounded-full bg-[#93c5fd]"></div>
                                    Travel &amp; Meals
                                </td>
                                <td class="px-6 py-4 text-sm text-[#616f89] dark:text-gray-400 text-right font-mono">15%
                                </td>
                                <td
                                    class="px-6 py-4 text-sm font-bold text-[#111318] dark:text-white text-right font-mono">
                                    $890.00</td>
                            </tr>
                            <tr class="group hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td
                                    class="px-6 py-4 text-sm font-medium text-[#111318] dark:text-white flex items-center gap-2">
                                    <div class="size-2 rounded-full bg-gray-300"></div>
                                    Others
                                </td>
                                <td class="px-6 py-4 text-sm text-[#616f89] dark:text-gray-400 text-right font-mono">15%
                                </td>
                                <td
                                    class="px-6 py-4 text-sm font-bold text-[#111318] dark:text-white text-right font-mono">
                                    $850.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Full Width Monthly Performance -->
        <div
            class="bg-white dark:bg-[#1A202C] rounded-xl border border-[#dbdfe6] dark:border-gray-800 shadow-sm overflow-hidden mb-8">
            <div
                class="px-6 py-4 border-b border-[#f0f2f4] dark:border-gray-800 flex justify-between items-center bg-gray-50/50 dark:bg-gray-800/20">
                <h3 class="text-[#111318] dark:text-white text-lg font-bold">Monthly Performance</h3>
                <div class="flex gap-2">
                    <button class="p-1 hover:bg-gray-200 dark:hover:bg-gray-700 rounded transition-colors text-gray-500">
                        <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                    </button>
                    <button class="p-1 hover:bg-gray-200 dark:hover:bg-gray-700 rounded transition-colors text-gray-500">
                        <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                    </button>
                </div>
               
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="bg-[#f8f9fa] dark:bg-gray-800/50 text-[#616f89] dark:text-gray-400 text-xs uppercase tracking-wider font-semibold border-b border-[#f0f2f4] dark:border-gray-800">
                        <th class="px-6 py-4 font-medium">Month</th>
                        <th class="px-6 py-4 font-medium text-right">Income</th>
                        <th class="px-6 py-4 font-medium text-right">Expenses</th>
                        <th class="px-6 py-4 font-medium text-right">Net Profit</th>
                        <th class="px-6 py-4 font-medium text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0f2f4] dark:divide-gray-800">
                    <tr class="group hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-[#111318] dark:text-white">October 2023</td>
                        <td class="px-6 py-4 text-sm text-[#111318] dark:text-white text-right font-mono">$6,200.00
                        </td>
                        <td class="px-6 py-4 text-sm text-[#e73908] text-right font-mono">($1,200.00)</td>
                        <td class="px-6 py-4 text-sm font-bold text-[#07883b] text-right font-mono">$5,000.00</td>
                        <td class="px-6 py-4 text-right">
                            <span
                                class="inline-flex items-center rounded-full bg-green-50 dark:bg-green-900/30 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400 ring-1 ring-inset ring-green-600/20">On
                                Track</span>
                        </td>
                    </tr>
                    <tr class="group hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-[#111318] dark:text-white">September 2023</td>
                        <td class="px-6 py-4 text-sm text-[#111318] dark:text-white text-right font-mono">$5,800.00
                        </td>
                        <td class="px-6 py-4 text-sm text-[#e73908] text-right font-mono">($2,100.00)</td>
                        <td class="px-6 py-4 text-sm font-bold text-[#07883b] text-right font-mono">$3,700.00</td>
                        <td class="px-6 py-4 text-right">
                            <span
                                class="inline-flex items-center rounded-full bg-yellow-50 dark:bg-yellow-900/30 px-2 py-1 text-xs font-medium text-yellow-700 dark:text-yellow-400 ring-1 ring-inset ring-yellow-600/20">Review</span>
                        </td>
                    </tr>
                    <tr class="group hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-[#111318] dark:text-white">August 2023</td>
                        <td class="px-6 py-4 text-sm text-[#111318] dark:text-white text-right font-mono">$6,200.00
                        </td>
                        <td class="px-6 py-4 text-sm text-[#e73908] text-right font-mono">($2,450.00)</td>
                        <td class="px-6 py-4 text-sm font-bold text-[#07883b] text-right font-mono">$3,750.00</td>
                        <td class="px-6 py-4 text-right">
                            <span
                                class="inline-flex items-center rounded-full bg-green-50 dark:bg-green-900/30 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400 ring-1 ring-inset ring-green-600/20">On
                                Track</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
