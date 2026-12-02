<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="GPI LMS - Government Polytechnic Institute, Gilgit Learning Management System">

    <title>GPI LMS - Government Polytechnic Institute, Gilgit</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Google Fonts (Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Bootstrap 5 & Vite Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    @endif

    <!-- GPI LMS Custom Theme Stylesheet -->
    <script>(function(){document.documentElement.setAttribute('data-bs-theme',localStorage.getItem('gpi-theme')||'light');})();</script>
    <link rel="stylesheet" href="{{ asset('css/gpi.css') }}?v={{ filemtime(public_path('css/gpi.css')) }}">
</head>
<body class="gpi-body">

    {{-- Top Navbar / Header Section --}}
    @include('sections.navbar')

    {{-- Main Content Sections --}}
    <main>
        {{-- Hero Section --}}
        @include('sections.hero')

        {{-- Main Dashboard Service Cards (12 Cards Grid) --}}
        @include('sections.services')

        {{-- Our Departments Section --}}
        @include('sections.departments')

        {{-- Learning Features Section --}}
        @include('sections.features')

        {{-- Why Choose GPI LMS? & Statistics Section --}}
        @include('sections.why-choose')

        {{-- Testimonial / Quote Banner Section --}}
        @include('sections.quote')
    </main>

    {{-- Footer Section --}}
    @include('sections.footer')

    {{-- Interactive Modals (Timetable, Date Sheet, Events, Support, Video, Notices, FAQs) --}}
    @include('sections.modals')

    <!-- Theme Toggle & Smooth Scroll Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const themeToggleBtn = document.getElementById('themeToggleBtn');
            const themeIcon = document.getElementById('themeIcon');
            const htmlElement = document.documentElement;

            // Check saved theme in localStorage
            const savedTheme = localStorage.getItem('gpi-theme') || 'light';
            setTheme(savedTheme);

            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', function () {
                    const currentTheme = htmlElement.getAttribute('data-bs-theme');
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    setTheme(newTheme);
                });
            }

            function setTheme(theme) {
                htmlElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('gpi-theme', theme);

                if (themeIcon) {
                    if (theme === 'dark') {
                        themeIcon.classList.remove('bi-sun', 'text-secondary');
                        themeIcon.classList.add('bi-moon-stars-fill', 'text-warning');
                    } else {
                        themeIcon.classList.remove('bi-moon-stars-fill', 'text-warning');
                        themeIcon.classList.add('bi-sun', 'text-secondary');
                    }
                }
            }
        });
    </script>
</body>
</html>
