@extends('layouts.dashboard')
@section('title','Log Expense — FreelanceFi');
@section('dashboard-content')
<!-- Main Content -->
<div class="w-full max-w-[640px] mx-auto flex flex-col gap-8">
<!-- Page Heading -->
<div class="flex flex-col gap-2 text-center sm:text-left">
<h1 class="text-[32px] sm:text-[40px] font-bold leading-tight">Log Expense</h1>
<p class="text-[#8c8b5f] dark:text-[#a3a390] text-base font-normal">Keep track of your spending to calculate net profit accurately.</p>
</div>
<!-- Form Card -->
<div class="bg-white dark:bg-[#1c1c15] rounded-xl p-6 sm:p-10 shadow-sm border border-[#e6e6db] dark:border-[#3a3a30]">
<form class="flex flex-col gap-6" onsubmit="event.preventDefault();">
<!-- Amount Field -->
<div class="flex flex-col gap-2">
<label class="text-sm font-medium ml-1">Amount</label>
<div class="relative flex items-center">
<span class="absolute left-5 text-[#181811] dark:text-white text-2xl font-semibold">$</span>
<input autofocus="" class="w-full h-20 pl-10 pr-6 rounded-xl bg-[#f8f8f5] dark:bg-[#2a2a20] border-0 focus:ring-2 focus:ring-primary text-3xl font-bold placeholder:text-[#cdcDBB] text-[#181811] dark:text-white transition-all" placeholder="0.00" type="number"/>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
<!-- Date Field -->
<div class="flex flex-col gap-2">
<label class="text-sm font-medium ml-1">Date</label>
<div class="relative group">
<input class="w-full h-14 px-5 rounded-full bg-white dark:bg-[#1c1c15] border border-[#e6e6db] dark:border-[#3a3a30] focus:border-primary focus:ring-1 focus:ring-primary text-base placeholder:text-[#8c8b5f] dark:text-white transition-all cursor-pointer" type="date" value="2023-10-27"/>
<div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-[#8c8b5f]">
<span class="material-symbols-outlined">calendar_today</span>
</div>
</div>
</div>
<!-- Category Field -->
<div class="flex flex-col gap-2">
<label class="text-sm font-medium ml-1">Category</label>
<div class="relative">
<select class="w-full h-14 px-5 rounded-full bg-white dark:bg-[#1c1c15] border border-[#e6e6db] dark:border-[#3a3a30] focus:border-primary focus:ring-1 focus:ring-primary text-base text-[#181811] dark:text-white appearance-none cursor-pointer">
<option disabled="" selected="" value="">Select category</option>
<option value="upwork">Upwork Connects</option>
<option value="tools">Tools &amp; Software</option>
<option value="hosting">Hosting</option>
<option value="ads">Ads &amp; Marketing</option>
<option value="other">Other</option>
</select>
<div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-[#8c8b5f]">
<span class="material-symbols-outlined">expand_more</span>
</div>
</div>
</div>
</div>
<!-- Notes Field -->
<div class="flex flex-col gap-2">
<label class="text-sm font-medium ml-1">Description <span class="text-[#8c8b5f] font-normal">(Optional)</span></label>
<textarea class="w-full min-h-[120px] p-5 rounded-xl bg-white dark:bg-[#1c1c15] border border-[#e6e6db] dark:border-[#3a3a30] focus:border-primary focus:ring-1 focus:ring-primary text-base placeholder:text-[#cdcDBB] dark:placeholder:text-[#555] dark:text-white resize-none transition-all" placeholder="e.g. Monthly server fee or annual subscription renewal"></textarea>
</div>
<!-- Actions -->
<div class="flex flex-col-reverse sm:flex-row items-center gap-4 mt-4 pt-4 border-t border-[#f5f5f0] dark:border-[#2a2a20]">
<button class="w-full sm:w-auto h-12 px-8 rounded-full border border-transparent text-[#5c5b4f] dark:text-[#a3a390] font-bold text-sm hover:bg-[#f5f5f0] dark:hover:bg-[#2a2a20] transition-colors" type="button">
                                Cancel
                            </button>
<button class="w-full sm:flex-1 h-12 px-8 rounded-full bg-primary hover:bg-[#eae605] text-[#181811] font-bold text-sm shadow-sm transition-transform active:scale-[0.98] flex items-center justify-center gap-2" type="submit">
<span class="material-symbols-outlined text-[20px]">check</span>
                                Save Expense
                            </button>
</div>
</form>
</div>
<!-- Recent Tip/Insight -->
<div class="flex items-start gap-4 p-4 rounded-xl bg-[#f8f8f5] dark:bg-[#23220f] border border-[#e6e6db] dark:border-[#3a3a30]">
<div class="bg-primary/20 p-2 rounded-full text-primary shrink-0">
<span class="material-symbols-outlined text-[20px]">lightbulb</span>
</div>
<div>
<h4 class="text-sm font-bold mb-1 dark:text-white">Pro Tip</h4>
<p class="text-xs text-[#5c5b4f] dark:text-[#a3a390] leading-relaxed">Categorizing your expenses correctly helps you identify tax deductions at the end of the year. Make sure to attach receipts for expenses over $75.</p>
</div>
</div>
</div>
@endsection