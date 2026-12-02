<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.seo-head')

    <!-- Google Fonts: Plus Jakarta Sans, Unbounded, Syncopate & Space Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&family=Syncopate:wght@700&family=Unbounded:wght@700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        brand: ['"Unbounded"', '"Syncopate"', 'sans-serif'],
                        mono: ['"Space Mono"', 'monospace'],
                    },
                    colors: {
                        limeboard: '#637544',
                        forest: '#455230',
                        obsidian: '#455230',
                    }
                }
            }
        }
    </script>

    <!-- 3D Sticker Canvas Vite Assets -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/sticker-canvas.css', 'resources/js/sticker-canvas.js'])
    @endif
</head>
<body class="@yield('body_class', '') bg-[#455230] text-[#455230] antialiased selection:bg-[#637544] selection:text-[#EBEBD8]">
    @yield('content')
</body>
</html>
