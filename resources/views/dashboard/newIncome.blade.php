@extends('layouts.dashboard')

@section('dashboard-content')
    <!-- Main Content Area -->

    <div class="w-full max-w-[640px] mx-auto flex flex-col gap-8">
        <!-- Page Heading -->
        <header class="flex flex-wrap justify-between items-end gap-6 mb-12">
            <div class="flex flex-col gap-2">
                <h2
                    class="text-text-main-light dark:text-text-main-dark text-4xl md:text-5xl font-black leading-tight tracking-[-0.033em]">
                    New Income</h2>
                <p class="text-text-sub-light dark:text-text-sub-dark text-lg font-normal">Record your earnings and get paid.
                </p>
            </div>
        </header>
        @if (Session('success'))
            <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-200 dark:text-green-800"
                role="alert">
                {{ Session('success') }}
            </div>
        @endif

        @if (Session('error'))
            <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800" role="alert">
                {{ Session('error') }}
            </div>
        @endif

        <!-- Form Section -->
        <form action="{{ route('new-income.store') }}" method="post"
            class="flex flex-col  bg-white dark:bg-[#1c1c15] rounded-xl p-6 sm:p-10 shadow-sm border border-[#e6e6db] dark:border-[#3a3a30] gap-8 ">
            @csrf
            <!-- Amount title -->
            <div class="flex flex-col gap-2">
                <label class="text-text-main-light dark:text-text-main-dark text-base font-medium" for="amount">Income
                    Title</label>
                <div class="relative group">
                    <input autofocus="" name="income_title" value="{{ old('income_title') }}"
                        class="form-input w-full rounded-xl border-border-light dark:border-border-dark bg-background-light dark:bg-surface-dark text-text-main-light dark:text-text-main-dark focus:ring-2 focus:ring-primary focus:border-primary h-20 px-6 text-3xl font-semibold placeholder:text-text-sub-light/50 transition-all"
                        id="amount" placeholder="John Monthly Salary..." type="text" value="" />
                </div>
                @if ($errors->has('income_title'))
                    <small
                        class="text-text-sub-light text-red-500 dark:text-text-sub-dark">{{ $errors->first('income_title') }}</small>
                @endif
            </div>
            <!-- Amount Field -->
            <div class="flex flex-col gap-2">
                <label class="text-text-main-light dark:text-text-main-dark text-base font-medium" for="amount">Total
                    Amount</label>
                <div class="relative group">
                    <input autofocus="" name="income_amount" value="{{ old('income_amount') }}"
                        class="form-input w-full rounded-xl border-border-light dark:border-border-dark bg-background-light dark:bg-surface-dark text-text-main-light dark:text-text-main-dark focus:ring-2 focus:ring-primary focus:border-primary h-20 px-6 text-3xl font-semibold placeholder:text-text-sub-light/50 transition-all"
                        id="amount" placeholder="$0.00" type="number" value="" />
                </div>
                @if ($errors->has('income_amount'))
                    <small
                        class="text-text-sub-light text-red-500 dark:text-text-sub-dark">{{ $errors->first('income_amount') }}</small>
                @endif
            </div>


            <!-- Date & Source Group -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Date Field -->
                <div class="flex flex-col gap-2">
                    <label class="text-text-main-light dark:text-text-main-dark text-base font-medium" for="date">Date
                        Received</label>
                    <div class="relative flex items-center">
                        <input name="income_date" value="{{ old('income_date') }}"
                            class="form-input w-full rounded-xl border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark text-text-main-light dark:text-text-main-dark focus:ring-2 focus:ring-primary focus:border-primary h-14 px-4 pr-10 text-base font-normal shadow-sm"
                            id="date" type="date" />

                    </div>
                    @if ($errors->has('income_date'))
                        <small
                            class="text-text-sub-light text-red-500 dark:text-text-sub-dark">{{ $errors->first('income_date') }}</small>
                    @endif
                </div>
                <!-- Source Field -->
                <div class="flex flex-col gap-2">
                    <label class="text-text-main-light dark:text-text-main-dark text-base font-medium"
                        for="source">Source</label>
                    <div class="relative flex items-center">
                        <select name="income_source" value="{{ old('income_source') }}"
                            class="form-select w-full rounded-xl border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark text-text-main-light dark:text-text-main-dark focus:ring-2 focus:ring-primary focus:border-primary h-14 px-4 pr-10 text-base font-normal appearance-none shadow-sm cursor-pointer"
                            id="source">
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
                    @if ($errors->has('income_source'))
                        <small
                            class="text-text-sub-light text-red-500 dark:text-text-sub-dark">{{ $errors->first('income_source') }}</small>
                    @endif
                </div>
            </div>
            <!-- Notes Field -->
            <div class="flex flex-col gap-2">
                <label class="text-text-main-light dark:text-text-main-dark text-base font-medium" for="notes">Notes
                    (Optional)</label>
                <textarea name="income_notes" value="{{ old('income_notes') }}"
                    class="form-textarea w-full rounded-xl border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark text-text-main-light dark:text-text-main-dark focus:ring-2 focus:ring-primary focus:border-primary p-4 text-base font-normal resize-none placeholder:text-text-sub-light shadow-sm"
                    id="notes" placeholder="Invoice number, project details, etc..." rows="4"></textarea>
            </div>

            @if ($errors->has('income-notes'))
                <small
                    class="text-text-sub-light text-red-500 dark:text-text-sub-dark">{{ $errors->first('income-notes') }}</small>
            @endif
            <!-- Actions -->
            <div
                class="flex flex-col-reverse md:flex-row items-center gap-4 mt-4 pt-4 border-t border-transparent md:border-border-light md:dark:border-border-dark">
                <button
                    class="w-full md:w-auto px-8 h-14 rounded-full text-text-main-light dark:text-text-main-dark font-medium hover:bg-background-light dark:hover:bg-background-dark/50 transition-colors"
                    type="reset">
                    Cancel
                </button>
                <button
                    class="w-full md:w-auto flex-1 md:flex-none px-10 h-14 rounded-full bg-primary hover:bg-yellow-400 text-black font-bold text-lg shadow-lg shadow-primary/20 transition-all transform active:scale-95 flex items-center justify-center gap-2"
                    type="submit">
                    <span class="material-symbols-outlined">check</span>
                    Save Record
                </button>
            </div>
        </form>
    </div>
@endsection
