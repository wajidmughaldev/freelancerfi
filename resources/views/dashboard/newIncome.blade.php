@extends('layouts.dashboard')

@section('dashboard-content')
<!-- Main Content Area -->

<div class="w-full max-w-[640px] mx-auto flex flex-col gap-8">
<!-- Page Heading -->
<header class="flex flex-wrap justify-between items-end gap-6 mb-12">
<div class="flex flex-col gap-2">
<h2 class="text-text-main-light dark:text-text-main-dark text-4xl md:text-5xl font-black leading-tight tracking-[-0.033em]">New Income</h2>
<p class="text-text-sub-light dark:text-text-sub-dark text-lg font-normal">Record your earnings and get paid.</p>
</div>
</header>
<!-- Form Section -->
<form class="flex flex-col  bg-white dark:bg-[#1c1c15] rounded-xl p-6 sm:p-10 shadow-sm border border-[#e6e6db] dark:border-[#3a3a30] gap-8 ">
<!-- Amount Field -->
<div class="flex flex-col gap-2">
<label class="text-text-main-light dark:text-text-main-dark text-base font-medium" for="amount">Total Amount</label>
<div class="relative group">
<input autofocus="" class="form-input w-full rounded-xl border-border-light dark:border-border-dark bg-background-light dark:bg-surface-dark text-text-main-light dark:text-text-main-dark focus:ring-2 focus:ring-primary focus:border-primary h-20 px-6 text-3xl font-semibold placeholder:text-text-sub-light/50 transition-all" id="amount" placeholder="$0.00" type="text" value=""/>
</div>
</div>
<!-- Date & Source Group -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<!-- Date Field -->
<div class="flex flex-col gap-2">
<label class="text-text-main-light dark:text-text-main-dark text-base font-medium" for="date">Date Received</label>
<div class="relative flex items-center">
<input class="form-input w-full rounded-xl border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark text-text-main-light dark:text-text-main-dark focus:ring-2 focus:ring-primary focus:border-primary h-14 px-4 pr-10 text-base font-normal shadow-sm" id="date" type="date"/>

</div>
</div>
<!-- Source Field -->
<div class="flex flex-col gap-2">
<label class="text-text-main-light dark:text-text-main-dark text-base font-medium" for="source">Source</label>
<div class="relative flex items-center">
<select class="form-select w-full rounded-xl border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark text-text-main-light dark:text-text-main-dark focus:ring-2 focus:ring-primary focus:border-primary h-14 px-4 pr-10 text-base font-normal appearance-none shadow-sm cursor-pointer" id="source">
<option disabled="" selected="" value="">Select Source</option>
<option value="client">Direct Client</option>
<option value="upwork">Upwork</option>
<option value="fiverr">Fiverr</option>
<option value="other">Other</option>
</select>
{{-- <div class="absolute right-4 pointer-events-none text-text-sub-light dark:text-text-sub-dark flex items-center">
<span class="material-symbols-outlined">expand_more</span>
</div> --}}
</div>
</div>
</div>
<!-- Notes Field -->
<div class="flex flex-col gap-2">
<label class="text-text-main-light dark:text-text-main-dark text-base font-medium" for="notes">Notes (Optional)</label>
<textarea class="form-textarea w-full rounded-xl border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark text-text-main-light dark:text-text-main-dark focus:ring-2 focus:ring-primary focus:border-primary p-4 text-base font-normal resize-none placeholder:text-text-sub-light shadow-sm" id="notes" placeholder="Invoice number, project details, etc..." rows="4"></textarea>
</div>
<!-- Actions -->
<div class="flex flex-col-reverse md:flex-row items-center gap-4 mt-4 pt-4 border-t border-transparent md:border-border-light md:dark:border-border-dark">
<button class="w-full md:w-auto px-8 h-14 rounded-full text-text-main-light dark:text-text-main-dark font-medium hover:bg-background-light dark:hover:bg-background-dark/50 transition-colors" type="button">
                        Cancel
                    </button>
<button class="w-full md:w-auto flex-1 md:flex-none px-10 h-14 rounded-full bg-primary hover:bg-yellow-400 text-black font-bold text-lg shadow-lg shadow-primary/20 transition-all transform active:scale-95 flex items-center justify-center gap-2" type="submit">
<span class="material-symbols-outlined">check</span>
                        Save Record
                    </button>
</div>
</form>
</div>
@endsection