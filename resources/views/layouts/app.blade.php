<!doctype html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f8a7e">
    <title>@yield('title', 'KLIK UNUSA — Klinik Pratama')</title>
    <script>
        try {
            const theme = localStorage.getItem('klik-theme');
            document.documentElement.classList.toggle('dark', theme ? theme === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches);
        } catch (_) {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[#fbfdfc] font-sans text-slate-800 antialiased transition-colors dark:bg-slate-950 dark:text-slate-100">
    @yield('content')
    <x-toast />
</body>
</html>
