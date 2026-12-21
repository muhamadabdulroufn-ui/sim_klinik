<!doctype html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="theme-color" content="#0f8a7e">
    <title>@yield('title', 'KLIK UNUSA — Klinik Pratama')</title>
    <script>
        try {
            const theme = localStorage.getItem('klik-theme');
            document.documentElement.classList.toggle('dark', theme === 'dark');
        } catch (_) {}

        function toggleTheme() {
            try {
                const isDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem('klik-theme', isDark ? 'dark' : 'light');
                updateThemeIcons();
            } catch (_) {}
        }
        function updateThemeIcons() {
            try {
                const isDark = document.documentElement.classList.contains('dark');
                document.querySelectorAll('.theme-icon-sun').forEach(el => el.classList.toggle('hidden', !isDark));
                document.querySelectorAll('.theme-icon-moon').forEach(el => el.classList.toggle('hidden', isDark));
            } catch (_) {}
        }
        document.addEventListener('DOMContentLoaded', updateThemeIcons);
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[#fbfdfc] font-sans text-slate-800 antialiased transition-colors dark:bg-slate-950 dark:text-slate-100">
    @yield('content')
    <x-toast />
</body>
</html>
