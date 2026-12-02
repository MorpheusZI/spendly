<!DOCTYPE html>
<html lang="id" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Spendly — Pencatat Keuangan')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#F4F4F5',
                            100: '#E4E4E7',
                            200: '#D4D4D8',
                            300: '#A1A1AA',
                            400: '#71717A',
                            500: '#3F3F46',
                            600: '#27272A',
                            700: '#18181B',
                        }
                    }
                }
            }
        }
    </script>

    @stack('styles')
</head>
<body class="min-h-full font-sans text-zinc-700 antialiased selection:bg-zinc-200 selection:text-zinc-900">
    <div class="min-h-screen flex flex-col">
        @auth
            @include('components.navigation')
        @endauth

        <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @include('components.alert')
            @yield('content')
        </main>

        <footer class="border-t border-zinc-200 bg-white py-5 mt-12">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-zinc-400 gap-2">
                <span>&copy; {{ date('Y') }} Spendly. Pencatat Keuangan Pribadi.</span>
                <span>Dikelola dengan rapi &amp; terstruktur.</span>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>