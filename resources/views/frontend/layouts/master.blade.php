<!DOCTYPE html>
<html lang="en" class="scroll-smooth" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'University Website')</title>

    <!-- Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* Smooth animation for theme & header */
        * {
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Custom animations */
        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
            100% { transform: translateY(0) rotate(360deg); }
        }

        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
    </style>
</head>

<body class="bg-light text-gray-800 min-h-screen flex flex-col">
    <!-- ================= HEADER ================= -->
    @include('frontend.layouts.partials.header')

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- ================= FOOTER ================= -->
    @include('frontend.layouts.partials.footer')

    <!-- ================= SCRIPTS ================= -->
<script>
    // Header shrink on scroll
    window.addEventListener('scroll', () => {
        const header = document.getElementById('header');
        if (window.scrollY > 60) {
            header.classList.add('py-2', 'shadow-md');
            header.classList.remove('py-4');
        } else {
            header.classList.add('py-4');
            header.classList.remove('py-2', 'shadow-md');
        }
    });

    // Mobile menu toggle
    const mobileToggle = document.getElementById('mobileToggle');
    const mobileNav = document.getElementById('mobileNav');
    if (mobileToggle && mobileNav) {
        mobileToggle.addEventListener('click', () => {
            mobileNav.classList.toggle('hidden');
        });
    }

    // Dark mode functionality - Default Light Mode
    function initDarkMode() {
        const html = document.documentElement;
        const darkModeToggle = document.getElementById('darkModeToggle');
        const darkModeToggleMobile = document.getElementById('darkModeToggleMobile');
        const sunIcon = document.getElementById('sunIcon');
        const moonIcon = document.getElementById('moonIcon');
        const sunIconMobile = document.getElementById('sunIconMobile');
        const moonIconMobile = document.getElementById('moonIconMobile');

        function toggleDarkMode() {
            const isDark = html.classList.toggle('dark');

            // Update icons
            if (sunIcon) sunIcon.classList.toggle('hidden', isDark);
            if (moonIcon) moonIcon.classList.toggle('hidden', !isDark);
            if (sunIconMobile) sunIconMobile.classList.toggle('hidden', isDark);
            if (moonIconMobile) moonIconMobile.classList.toggle('hidden', !isDark);

            // Save preference
            localStorage.setItem('dark-mode', isDark);
        }

        // Add event listeners
        if (darkModeToggle) {
            darkModeToggle.addEventListener('click', toggleDarkMode);
        }
        if (darkModeToggleMobile) {
            darkModeToggleMobile.addEventListener('click', toggleDarkMode);
        }

        // Initialize - ALWAYS START WITH LIGHT MODE BY DEFAULT
        const savedDarkMode = localStorage.getItem('dark-mode');

        // Only apply dark mode if user explicitly saved it as true
        if (savedDarkMode === 'true') {
            html.classList.add('dark');
            if (sunIcon) sunIcon.classList.add('hidden');
            if (moonIcon) moonIcon.classList.remove('hidden');
            if (sunIconMobile) sunIconMobile.classList.add('hidden');
            if (moonIconMobile) moonIconMobile.classList.remove('hidden');
        } else {
            // DEFAULT: Light mode (ensure no dark class)
            html.classList.remove('dark');
            if (sunIcon) sunIcon.classList.remove('hidden');
            if (moonIcon) moonIcon.classList.add('hidden');
            if (sunIconMobile) sunIconMobile.classList.remove('hidden');
            if (moonIconMobile) moonIconMobile.classList.add('hidden');

            // Save light mode preference
            localStorage.setItem('dark-mode', 'false');
        }
    }

    // Initialize when DOM is loaded
    document.addEventListener('DOMContentLoaded', initDarkMode);
</script>
</body>
</html>
