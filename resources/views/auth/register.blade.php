@extends('layouts.app')
@section('title', 'Register — FreelanceFi')
    <!-- Main Container -->
    <div class="w-full h-screen max-w-[440px] flex flex-col items-center justify-center  mx-auto ">
      <!-- Logo / Header -->
      <div class="mb-10 text-center">
        <div
          class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4 text-[#181811]"
        >
          <span class="material-symbols-outlined text-4xl"
            >account_balance_wallet</span
          >
        </div>
        <h1
          class="text-3xl font-bold tracking-tight text-[#181811] dark:text-white"
        >
          FreelanceFi
        </h1>
        <h1
          class="text-2xl font-bold tracking-tight text-[#181811] dark:text-white"
        >
          Create Your Account Freely
        </h1>
        <p class="text-[#8c8b5f] dark:text-[#bebd8a] mt-2 text-sm font-medium">
          Join Thousands Managing Their Freelance Finances
        </p>
      </div>
      <!-- register Form -->
      <form action="{{route('register')}}" method="POST" class="w-full space-y-6">
        @csrf
        <!-- Email Input -->
        <div class="space-y-2">
          <label
            class="block text-sm font-medium pl-1 text-[#181811] dark:text-[#e6e6db]"
            for="email"
            >Email address</label
          >
          <div class="relative">
            <div
              class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none"
            >
              <span class="material-symbols-outlined text-[#8c8b5f] text-[20px]"
                >mail</span
              >
            </div>
            <input
              class="block w-full h-14 pl-12 pr-4 rounded-xl border-none bg-white dark:bg-[#2e2d1a] ring-1 ring-[#e6e6db] dark:ring-[#454425] focus:ring-2 focus:ring-primary text-base placeholder-[#8c8b5f] dark:placeholder-[#666545] text-[#181811] dark:text-white transition-all shadow-sm"
              id="email"
              placeholder="name@example.com"
              type="text"
              name="email"
              value="{{old('email')}}"
            />
          
          </div>
            @if ($errors->has('email'))
              <small class="text-red-500 inline-block mt-5">{{ $errors->first('email') }}</small>
            @endif
        </div>
        <!-- Password Input -->
        <div class="space-y-2">
          <div class="flex justify-between items-center pl-1 pr-1">
            <label
              class="block text-sm font-medium text-[#181811] dark:text-[#e6e6db]"
              for="password"
              >Password</label
            >
            <a
              class="text-xs font-medium text-[#8c8b5f] hover:text-[#181811] dark:text-[#bebd8a] dark:hover:text-white transition-colors"
              href="{{route('forget')}}"
              >Forgot?</a
            >
          </div>
          
          <div class="relative">
            <div
              class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none"
            >
              <span class="material-symbols-outlined text-[#8c8b5f] text-[20px]"
                >lock</span
              >
            </div>
            <input
              class="block w-full h-14 pl-12 pr-4 rounded-xl border-none bg-white dark:bg-[#2e2d1a] ring-1 ring-[#e6e6db] dark:ring-[#454425] focus:ring-2 focus:ring-primary text-base placeholder-[#8c8b5f] dark:placeholder-[#666545] text-[#181811] dark:text-white transition-all shadow-sm"
              id="password"
              placeholder="••••••••"
              type="text"
              name="password"
            />
            @if ($errors->has('password'))
              <small class="text-red-500 inline-block mt-5">{{$errors->first('password')}}</small>
            @endif
            </div>
        </div>

        {{-- Confirm Password --}}
        <div class="space-y-2">
          <div class="flex justify-between items-center pl-1 pr-1">
            <label
              class="block text-sm font-medium text-[#181811] dark:text-[#e6e6db]"
              for="confirm_password"
              >Confirm Password</label
            >
          </div>
          <div class="relative">
            <div
              class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none"
            >
              <span class="material-symbols-outlined text-[#8c8b5f] text-[20px]"
                >lock</span
              >
            </div>
            <input
              class="block w-full h-14 pl-12 pr-4 rounded-xl border-none bg-white dark:bg-[#2e2d1a] ring-1 ring-[#e6e6db] dark:ring-[#454425] focus:ring-2 focus:ring-primary text-base placeholder-[#8c8b5f] dark:placeholder-[#666545] text-[#181811] dark:text-white transition-all shadow-sm"
              id="confirm_password"
              placeholder="••••••••"
              type="text"
              name="password_confirmation"
            />
            @if ($errors->has('password_confirmation'))
              <small class="text-red-500 inline-block mt-5">{{$errors->first('password_confirmation')}}</small>
            @endif
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="pt-2">
          <button
            class="group relative w-full h-14 bg-primary hover:bg-[#eae605] active:scale-[0.98] transition-all rounded-full flex items-center justify-center shadow-md hover:shadow-lg"
            type="submit"
          >
            <span class="text-[#181811] text-base font-bold tracking-wide"
              >Create Account</span
            >
            <div
              class="absolute right-4 flex items-center opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all duration-300"
            >
              <span class="material-symbols-outlined text-[#181811]"
                >arrow_forward</span
              >
            </div>
          </button>
        </div>
      </form>
      <!-- Footer -->
      <div class="mt-8 text-center">
        <p class="text-[#8c8b5f] dark:text-[#bebd8a] text-sm">
          New to FreelanceFi?
          <a
            class="font-semibold text-[#181811] dark:text-white underline decoration-primary decoration-2 underline-offset-4 hover:text-primary transition-colors"
            href="/login"
            >Login</a
          >
        </p>
      </div>
    </div>
