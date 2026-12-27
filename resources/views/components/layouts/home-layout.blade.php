
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'آموزش صف‌ها در لاراول')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">

{{-- Header --}}
<header class="border-b border-white/10 bg-slate-900/80 backdrop-blur-xl">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">

        <a href="/" class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-600 text-xl font-bold shadow-lg shadow-violet-600/20">
                Q
            </div>

            <div>
                <h1 class="text-base font-bold text-white">
                    Laravel Queue
                </h1>
                <p class="mt-1 text-xs text-slate-400">
                    پروژه‌های عملی آموزش صف‌ها
                </p>
            </div>
        </a>

        <span class="rounded-full border border-violet-500/30 bg-violet-500/10 px-3 py-1.5 text-xs font-medium text-violet-300">
                نسخه آموزشی
            </span>

    </div>
</header>

{{-- Main Content --}}
<main class="mx-auto min-h-[calc(100vh-145px)] max-w-6xl px-4 py-8 sm:px-6 sm:py-12">

    @yield('content')

</main>

{{-- Footer --}}
<footer class="border-t border-white/10 bg-slate-900/50">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-5 text-xs text-slate-500 sm:flex-row sm:px-6">

        <p>
            پروژه‌های عملی دوره پیشرفته Queue در Laravel
        </p>

        <p dir="ltr">
            Powered by Laravel
        </p>

    </div>
</footer>

</body>
</html>
