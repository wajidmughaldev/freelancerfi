<div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-hidden">
    <header
        class="w-full border-b border-solid border-b-soft-grey dark:border-b-[#333333] bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md sticky top-0 z-50">
        <div class="layout-container flex justify-center w-full">
            <div class="flex items-center justify-between w-full max-w-screen-xl px-4 py-3 sm:px-10 lg:px-20">
                <div class="flex items-center gap-4 text-text-dark dark:text-white cursor-pointer select-none">
                    <div class="size-6 text-primary">
                        <span class="material-symbols-outlined text-2xl">account_balance_wallet</span>
                    </div>
                    <h2 class="text-lg font-bold leading-tight tracking-[-0.015em]">FreelanceFin</h2>
                </div>
                @auth
                <div class="flex gap-3 items-center">
                <a href="{{ route('dashboard') }}">
                        <button
                            class="flex min-w-[84px] cursor-pointer items-center justify-center rounded-lg h-9 px-4 text-sm font-bold text-text-dark dark:text-white hover:bg-soft-grey dark:hover:bg-[#333333] transition-colors">
                            <span class="truncate">Dashboard</span>
                        </button>
                    </a>
                        <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                            @csrf
                            <button type="submit"><span class="material-symbols-outlined">
                                    logout
                                </span></button>
                        </form>
                </div>
                    
                @else
                    <div class="flex gap-3">
                        <a href="{{ route('login') }}">
                            <button
                                class="flex min-w-[84px] cursor-pointer items-center justify-center rounded-lg h-9 px-4 text-sm font-bold text-text-dark dark:text-white hover:bg-soft-grey dark:hover:bg-[#333333] transition-colors">
                                <span class="truncate">Login</span>
                            </button>
                        </a>
                        <a href="{{ route('register') }}">
                            <button
                                class="flex min-w-[84px] cursor-pointer items-center justify-center rounded-lg h-9 px-4 bg-primary text-white text-sm font-bold hover:bg-blue-700 transition-colors shadow-sm">
                                <span class="truncate">Get Started</span>
                            </button>
                        </a>
                    </div>
                @endauth

            </div>
        </div>
    </header>
