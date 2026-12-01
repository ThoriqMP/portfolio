<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', ($user->name ?? 'Thoriq') . ' — ' . ($user->title ?? 'Fullstack Web Developer & UI/UX Designer'))</title>

    <!-- Primary Meta Tags for SEO -->
    <meta name="description" content="@yield('meta_description', 'Portofolio resmi ' . ($user->name ?? 'Thoriq') . ' - ' . ($user->title ?? 'Fullstack Web Developer & UI/UX Designer') . '. Menampilkan karya rekayasa perangkat lunak, aplikasi web, dan studi kasus desain.')">
    <meta name="keywords" content="Portfolio, Fullstack Web Developer, Software Engineer, UI/UX Designer, Laravel, Three.js, GSAP, {{ $user->name ?? 'Thoriq' }}">
    <meta name="author" content="{{ $user->name ?? 'Thoriq' }}">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Google Search Console Verification -->
    <meta name="google-site-verification" content="j3s3lFV7BzPwkGdUH12HhrlNfQdM22TWl-fyn-Ushzs" />

    <!-- Open Graph / Facebook / LinkedIn -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $user->name ?? 'Thoriq' }} Portfolio">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', ($user->name ?? 'Thoriq') . ' — ' . ($user->title ?? 'Fullstack Web Developer & UI/UX Designer'))">
    <meta property="og:description" content="@yield('og_description', 'Portofolio resmi ' . ($user->name ?? 'Thoriq') . '. Rekayasa perangkat lunak modern, arsitektur aplikasi web, dan desain antarmuka.')">
    <meta property="og:image" content="@yield('og_image', asset('favicon.svg'))">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('og_title', ($user->name ?? 'Thoriq') . ' — ' . ($user->title ?? 'Fullstack Web Developer & UI/UX Designer'))">
    <meta name="twitter:description" content="@yield('og_description', 'Portofolio resmi ' . ($user->name ?? 'Thoriq') . ' - Fullstack Web Developer & UI/UX Designer.')">
    <meta name="twitter:image" content="@yield('og_image', asset('favicon.svg'))">

    <!-- JSON-LD Structured Data Schema -->
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $user->name ?? 'Thoriq',
        'jobTitle' => $user->title ?? 'Fullstack Web Developer',
        'url' => url('/'),
        'description' => 'Portofolio profesional resmi ' . ($user->name ?? 'Thoriq') . ' di bidang Fullstack Web Development dan UI/UX Design.',
        'sameAs' => isset($user->socialLinks) ? $user->socialLinks->pluck('url')->filter()->values()->all() : []
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>

    <!-- App Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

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
