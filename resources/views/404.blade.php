<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>404 Page Not Found - FinanceApp</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&amp;family=Noto+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#135bec",
                        "background-light": "#f6f6f8",
                        "background-dark": "#101622",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"],
                        "body": ["Noto Sans", "sans-serif"],
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-[#111318] dark:text-white overflow-x-hidden min-h-screen flex flex-col">
<!-- Header / Navigation -->
<header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-b-[#f0f2f4] dark:border-b-gray-800 bg-white dark:bg-background-dark px-10 py-3 w-full shrink-0 z-10">
<div class="flex items-center gap-4 text-[#111318] dark:text-white">
<div class="size-8 text-primary">
<svg fill="currentColor" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
<path clip-rule="evenodd" d="M39.475 21.6262C40.358 21.4363 40.6863 21.5589 40.7581 21.5934C40.7876 21.655 40.8547 21.857 40.8082 22.3336C40.7408 23.0255 40.4502 24.0046 39.8572 25.2301C38.6799 27.6631 36.5085 30.6631 33.5858 33.5858C30.6631 36.5085 27.6632 38.6799 25.2301 39.8572C24.0046 40.4502 23.0255 40.7407 22.3336 40.8082C21.8571 40.8547 21.6551 40.7875 21.5934 40.7581C21.5589 40.6863 21.4363 40.358 21.6262 39.475C21.8562 38.4054 22.4689 36.9657 23.5038 35.2817C24.7575 33.2417 26.5497 30.9744 28.7621 28.762C30.9744 26.5497 33.2417 24.7574 35.2817 23.5037C36.9657 22.4689 38.4054 21.8562 39.475 21.6262ZM4.41189 29.2403L18.7597 43.5881C19.8813 44.7097 21.4027 44.9179 22.7217 44.7893C24.0585 44.659 25.5148 44.1631 26.9723 43.4579C29.9052 42.0387 33.2618 39.5667 36.4142 36.4142C39.5667 33.2618 42.0387 29.9052 43.4579 26.9723C44.1631 25.5148 44.659 24.0585 44.7893 22.7217C44.9179 21.4027 44.7097 19.8813 43.5881 18.7597L29.2403 4.41187C27.8527 3.02428 25.8765 3.02573 24.2861 3.36776C22.6081 3.72863 20.7334 4.58419 18.8396 5.74801C16.4978 7.18716 13.9881 9.18353 11.5858 11.5858C9.18354 13.988 7.18717 16.4978 5.74802 18.8396C4.58421 20.7334 3.72865 22.6081 3.36778 24.2861C3.02574 25.8765 3.02429 27.8527 4.41189 29.2403Z" fill-rule="evenodd"></path>
</svg>
</div>
<h2 class="text-lg font-bold leading-tight tracking-[-0.015em]">FinanceApp</h2>
</div>
<!-- Simplified Header: Removed Auth buttons for 404 focus -->
</header>
<!-- Main Content -->
<main class="flex-grow flex flex-col items-center justify-center p-6 w-full max-w-[960px] mx-auto relative z-0">
<div class="flex flex-col items-center justify-center w-full max-w-lg text-center space-y-2 animate-fade-in-up">
<!-- 404 Status Code -->
<div class="relative">
<h1 class="text-primary tracking-tighter text-[120px] md:text-[150px] font-black leading-none select-none opacity-90">
                    404
                </h1>
<!-- Subtle decorative element behind text -->
<div class="absolute -top-10 -right-10 w-32 h-32 bg-primary/5 rounded-full blur-2xl -z-10"></div>
<div class="absolute top-20 -left-10 w-24 h-24 bg-primary/10 rounded-full blur-xl -z-10"></div>
</div>
<!-- Headline -->
<h2 class="text-[#111318] dark:text-white tracking-tight text-3xl md:text-4xl font-bold leading-tight pt-4">
                Page not found
            </h2>
<!-- Body Text -->
<p class="text-gray-600 dark:text-gray-400 text-base md:text-lg font-normal leading-relaxed max-w-md pb-8 pt-2">
                Sorry, we couldn’t find the page you’re looking for. It might have been removed, renamed, or the link is incorrect.
            </p>
<!-- Action Button -->
<button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-8 bg-primary hover:bg-blue-700 transition-colors text-white text-base font-bold leading-normal tracking-[0.015em] shadow-sm hover:shadow-md">
<span class="mr-2 material-symbols-outlined text-[20px]">arrow_back</span>
<span class="truncate">Return to Dashboard</span>
</button>
<!-- Secondary Link -->
<div class="pt-6">
<a class="text-sm font-medium text-gray-500 hover:text-primary transition-colors flex items-center gap-1 dark:text-gray-400 dark:hover:text-primary" href="#">
<span class="material-symbols-outlined text-[16px]">help</span>
                    Visit Help Center
                </a>
</div>
</div>
</main>
<!-- Footer -->
<footer class="w-full py-6 text-center shrink-0">
<p class="text-xs text-gray-400 dark:text-gray-600">
            © 2024 FinanceApp. All rights reserved.
        </p>
</footer>
</body></html>