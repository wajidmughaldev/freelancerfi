
@extends('layouts.app')
@include('partials.homeHeader')
<main class="flex flex-col items-center w-full">
<div class="layout-container flex flex-col w-full max-w-screen-xl">
<div class="w-full py-16 px-4 md:px-10 lg:px-20 lg:py-24">
<div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between lg:gap-16">
<div class="flex flex-col gap-4 text-left lg:w-3/5">
<h1 class="text-text-dark dark:text-white tracking-tight text-4xl font-black leading-tight sm:text-5xl lg:text-6xl lg:tracking-[-0.033em] max-w-3xl">
                                Finance tracking for freelancers who hate spreadsheets.
                            </h1>
<p class="text-text-light-muted dark:text-slate-400 text-lg font-normal leading-relaxed max-w-xl mt-2">
                                Know exactly what you earn, spend, and keep. No complex accounting jargon. Just the numbers you need to grow.
                            </p>
<div class="pt-4">
<a href="{{route('login')}}">
  <button class="flex min-w-[160px] cursor-pointer items-center justify-center rounded-lg h-12 px-6 bg-primary text-white text-base font-bold tracking-[0.015em] hover:bg-blue-700 transition-all shadow-md">
<span class="truncate">Start Tracking for Free</span>
</button>
</a>
</div>
</div>
<div class="hidden lg:block lg:w-2/5 mt-8 lg:mt-0 lg:ml-auto">
</div>
</div>
</div>
<div class="w-full pb-16 px-4 md:px-10 lg:px-20">
<p class="text-text-light-muted dark:text-slate-500 text-sm font-medium leading-normal text-left uppercase tracking-wider">Trusted by 500+ Freelancers</p>
</div>
<div class="flex flex-col gap-20 px-4 py-10 w-full md:px-10 lg:px-20">
<div class="text-left w-full max-w-3xl">
<h2 class="text-text-dark dark:text-white tracking-tight text-3xl font-bold leading-tight">
                            Clarity in numbers
                        </h2>
<p class="mt-2 text-text-light-muted dark:text-slate-400 text-lg">Everything you need, nothing you don't.</p>
</div>
<div class="flex flex-col gap-20 w-full">
<div class="flex flex-col md:flex-row items-center gap-8 md:gap-16 lg:gap-24">
<div class="md:w-1/2 flex justify-start">
<div class="flex flex-col gap-4 max-w-md">
<div class="text-text-dark dark:text-white size-12 flex items-center justify-center rounded-full bg-soft-grey dark:bg-[#333333]">
<span class="material-symbols-outlined text-2xl">receipt_long</span>
</div>
<h3 class="text-text-dark dark:text-white text-2xl font-bold leading-tight">Income &amp; Expense Logging</h3>
<p class="text-text-light-muted dark:text-slate-400 text-base font-normal leading-relaxed">Capture receipts and invoices in seconds. Categorize them with a single click.</p>
</div>
</div>
<div class="md:w-1/2 min-h-[200px] bg-soft-grey dark:bg-[#333333] rounded-xl flex items-center justify-center p-8">
</div>
</div>
<div class="flex flex-col md:flex-row-reverse items-center gap-8 md:gap-16 lg:gap-24">
<div class="md:w-1/2 flex justify-start">
<div class="flex flex-col gap-4 max-w-md">
<div class="text-text-dark dark:text-white size-12 flex items-center justify-center rounded-full bg-soft-grey dark:bg-[#333333]">
<span class="material-symbols-outlined text-2xl">calculate</span>
</div>
<h3 class="text-text-dark dark:text-white text-2xl font-bold leading-tight">Real-time Tax Estimates</h3>
<p class="text-text-light-muted dark:text-slate-400 text-base font-normal leading-relaxed">Automatically set aside a percentage for taxes so you aren't surprised at year-end.</p>
</div>
</div>
<div class="md:w-1/2 min-h-[200px] bg-soft-grey dark:bg-[#333333] rounded-xl flex items-center justify-center p-8">
</div>
</div>
<div class="flex flex-col md:flex-row items-center gap-8 md:gap-16 lg:gap-24">
<div class="md:w-1/2 flex justify-start">
<div class="flex flex-col gap-4 max-w-md">
<div class="text-text-dark dark:text-white size-12 flex items-center justify-center rounded-full bg-soft-grey dark:bg-[#333333]">
<span class="material-symbols-outlined text-2xl">bar_chart</span>
</div>
<h3 class="text-text-dark dark:text-white text-2xl font-bold leading-tight">Profit First View</h3>
<p class="text-text-light-muted dark:text-slate-400 text-base font-normal leading-relaxed">See your net profit instantly, not just revenue. Understand your real runway.</p>
</div>
</div>
<div class="md:w-1/2 min-h-[200px] bg-soft-grey dark:bg-[#333333] rounded-xl flex items-center justify-center p-8">
</div>
</div>
</div>
</div>
<div class="w-full px-4 py-24 flex justify-end bg-soft-grey dark:bg-[#222222] mt-20">
<div class="flex flex-col gap-4 rounded-2xl border border-solid border-soft-grey dark:border-[#444444] bg-white dark:bg-slate-900 p-8 w-full max-w-md shadow-lg mr-0 lg:mr-20 xl:mr-32">
<div class="flex flex-col gap-1 text-left">
<h2 class="text-lg font-bold leading-tight uppercase tracking-wide text-primary">Beta Access</h2>
<div class="flex items-baseline gap-2 mt-2">
<span class="text-text-dark dark:text-white text-5xl font-black leading-tight tracking-tighter">Free</span>
<span class="text-text-light-muted dark:text-slate-400 text-lg font-medium">while in beta</span>
</div>
</div>
<div class="py-6 flex flex-col gap-3">
<div class="text-sm font-medium leading-normal flex gap-3 text-text-dark dark:text-slate-200">
<span class="material-symbols-outlined text-primary">check_circle</span>
                                Unlimited income tracking
                            </div>
<div class="text-sm font-medium leading-normal flex gap-3 text-text-dark dark:text-slate-200">
<span class="material-symbols-outlined text-primary">check_circle</span>
                                Expense categorization
                            </div>
<div class="text-sm font-medium leading-normal flex gap-3 text-text-dark dark:text-slate-200">
<span class="material-symbols-outlined text-primary">check_circle</span>
                                Real-time Tax estimation
                            </div>
<div class="text-sm font-medium leading-normal flex gap-3 text-text-dark dark:text-slate-200">
<span class="material-symbols-outlined text-primary">check_circle</span>
                                Net Profit dashboard
                            </div>
</div>
<button class="flex w-full cursor-pointer items-center justify-center rounded-lg h-12 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-blue-700 transition-colors">
<span class="truncate">Join the Waitlist</span>
</button>
</div>
</div>
<footer class="w-full border-t border-soft-grey dark:border-[#333333] py-10 mt-10">
<div class="flex flex-col md:flex-row justify-between items-center gap-6 px-4 md:px-10 lg:px-20 text-sm text-text-light-muted dark:text-slate-500">
<div class="flex items-center gap-2">
<span class="font-bold text-text-dark dark:text-slate-300">FreelanceFin</span>
<span>© 2024</span>
</div>
<div class="flex gap-6">
<a class="hover:text-primary transition-colors" href="#">Privacy Policy</a>
<a class="hover:text-primary transition-colors" href="#">Terms of Service</a>
<a class="hover:text-primary transition-colors" href="#">Support</a>
</div>
</div>
</footer>
</div>
</main>
</div>

</body></html>