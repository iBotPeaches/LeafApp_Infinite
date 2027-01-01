<!doctype html>
<html class="h-full overflow-y-scroll bg-page pt-13 antialiased" lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="color-scheme" content="light dark" />
    {{-- Apply the saved (or system) colour scheme before first paint to avoid a flash. --}}
    <script>
        (function () {
            var saved = null;
            try { saved = localStorage.getItem('theme'); } catch (e) {}
            var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', dark);
        })();
    </script>
    @head
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
</head>

<body class="flex min-h-full flex-col px-4 text-body">
    @include('partials.global.navigation')
    <main class="relative mx-auto mt-4 mb-1 w-full grow lg:max-w-[960px] xl:max-w-[1152px] 2xl:max-w-[1344px]">
        @yield('content')
    </main>
    @include('partials.global.footer')
</body>
</html>
