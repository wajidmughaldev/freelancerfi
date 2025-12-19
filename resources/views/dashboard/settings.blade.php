@extends('layouts.dashboard')
@section('title','Settings — FreelanceFi')
@section('dashboard-content')
<!-- Content Container -->
<div class="flex flex-col flex-1 w-full max-w-[800px] mx-auto ">
<!-- Page Heading -->
<div class="mb-10 animate-fade-in-up">
<h2 class="text-[#181811] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em] mb-2">Settings</h2>
<p class="text-[#8c8b5f] dark:text-gray-400 text-lg font-normal">Configure your application preferences</p>
</div>
<!-- Settings Content -->
<div class="flex flex-col gap-10">
<!-- General Section -->
<section class="flex flex-col gap-6">
<h3 class="text-[#181811] dark:text-white tracking-tight text-xl font-bold border-b border-[#e6e6db] dark:border-white/10 pb-4">General Configuration</h3>
<div class="bg-white dark:bg-[#1C1C0C] rounded-lg p-6 shadow-sm border border-[#e6e6db] dark:border-white/5">
<label class="flex flex-col gap-3 max-w-md">
<span class="text-[#181811] dark:text-white text-base font-medium">Default Currency</span>
<p class="text-sm text-[#8c8b5f] dark:text-gray-400 -mt-1 mb-2">Select the primary currency for your dashboard reports.</p>
<div class="relative">
<select class="appearance-none w-full bg-background-light dark:bg-white/5 border border-[#e6e6db] dark:border-white/10 rounded-xl px-5 py-4 pr-12 text-[#181811] dark:text-white text-base font-medium focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent cursor-pointer transition-all hover:border-primary/50">
<option selected="" value="USD">USD - United States Dollar</option>
<option value="SAR">SAR - Saudi Riyal</option>
<option value="PKR">PKR - Pakistani Rupee</option>
</select>
<div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-[#8c8b5f]">
<span class="material-symbols-outlined">expand_more</span>
</div>
</div>
</label>
</div>
</section>
<!-- Account Section -->
<section class="flex flex-col gap-6">
<h3 class="text-[#181811] dark:text-white tracking-tight text-xl font-bold border-b border-[#e6e6db] dark:border-white/10 pb-4">Account Actions</h3>
<div class="bg-white dark:bg-[#1C1C0C] rounded-lg p-6 shadow-sm border border-[#e6e6db] dark:border-white/5 flex items-center justify-between flex-wrap gap-4">
<div class="flex flex-col">
<span class="text-[#181811] dark:text-white text-base font-medium">Sign out</span>
<p class="text-sm text-[#8c8b5f] dark:text-gray-400">Log out of your account on this device.</p>
</div>
<button class="bg-[#f8f8f5] dark:bg-white/5 hover:bg-[#ffebee] dark:hover:bg-red-900/20 hover:text-red-600 border border-[#e6e6db] dark:border-white/10 text-[#181811] dark:text-white px-8 py-3 rounded-full font-medium transition-all duration-200 flex items-center gap-2 group">
<span class="material-symbols-outlined text-[20px] group-hover:text-red-600 transition-colors">logout</span>
                                Logout
                            </button>
</div>
</section>
</div>
</div>
@endsection