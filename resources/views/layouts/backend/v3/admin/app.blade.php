<!DOCTYPE html>
<html lang="id" class="">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <meta name="description" content="@yield('description')">
    {{-- <link rel="stylesheet" href="assets/css/app.css"> --}}
    <link rel="stylesheet" href="{{ asset('backend/v3/assets/css/app.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('frontend/assets/img/logo/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('frontend/assets/img/logo/favicon.png') }}">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('frontend/assets/img/logo/logo_plesiran_black.webp') }}">
    {{-- <link rel="stylesheet" href="assets/css/tailwind.css"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('backend/v3/assets/css/tailwind.css') }}"> --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" /> --}}
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Chart.js untuk Grafik -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        try {
            if (localStorage.getItem('sf_theme') === "dark") {
                document.documentElement.classList.add("dark")
            } else {
                document.documentElement.classList.remove("dark")
            }
        } catch (e) {}
    </script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#ffd500',
                            100: '#fecd00',
                            500: '#fdc500',
                            600: '#6e00b8',
                            700: '#56008f',
                            800: '#470076',
                            900: '#37005d',
                        },
                        accent: {
                            500: '#fdc500',
                            600: '#6e00b8',
                        }
                    }
                }
            }
        }
    </script>
    @yield('css')
</head>

<body>
    <div id="sidebar-container"></div>
    <div id="main-wrapper">
        <div id="header-container"></div>
        <main class="flex-1 p-4 md:p-6 max-w-[1400px]">
            @yield('content')
        </main>
        <!-- Footer -->
        @include('layouts.backend.v3.users.footer')
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-[200] flex flex-col gap-2.5"></div>

    <script>
        window.BASE_PATH = '{{ url("/")."/" }}';
        window.CURRENT_PAGE = 'dashboard';
    </script>
    <script src="{{ asset('backend/v3/assets/js/chart.min.js') }}"></script>
    <script src="{{ asset('backend/v3/assets/js/app.js') }}"></script>
    <script src="{{ asset('backend/v3/assets/js/dashboard.js') }}"></script>
    <script>
        /* ============================================
           Sidebar HTML Template
           ============================================ */
        function getSidebarHTML() {
            return `@include('layouts.backend.v3.admin.menu')`;
        }

        /* ============================================
           Header HTML Template
           ============================================ */
        function getHeaderHTML() {
            return `@include('layouts.backend.v3.admin.header')`;
        }
    </script>
    @yield('js')
</body>

</html>
