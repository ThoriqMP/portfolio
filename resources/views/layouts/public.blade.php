<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($user->name ?? 'Thoriq') . ' — ' . ($user->title ?? 'Fullstack Web Developer & UI/UX Designer'))</title>
    
    <!-- Primary Meta Tags for SEO -->
    <meta name="description" content="@yield('meta_description', 'Portofolio resmi ' . ($user->name ?? 'Thoriq') . ' - ' . ($user->title ?? 'Fullstack Web Developer & UI/UX Designer') . '. Menampilkan karya rekayasa perangkat lunak, aplikasi web, dan studi kasus desain.')">
    <meta name="keywords" content="Portfolio, Fullstack Web Developer, Software Engineer, UI/UX Designer, Laravel, Tailwind CSS, Web Design, {{ $user->name ?? 'Thoriq' }}">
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

    <!-- App Favicon & Brand Icons -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Daddy Yankee Editorial Triad (Big Shoulders Display, Inter Tight, Instrument Serif) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@800;900&family=Instrument+Serif:ital@0;1&family=Inter+Tight:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Inter Tight"', 'sans-serif'],
                        brand: ['"Big Shoulders Display"', 'sans-serif'],
                        serif: ['"Instrument Serif"', 'Georgia', 'serif'],
                    },
                    colors: {
                        cream: '#EAE8DF',
                        cerulean: '#2F4A63',
                        cobalt: '#131B2B',
                        'cobalt-deep': '#131B2B',
                        vermilion: '#607938',
                        canary: '#5B91A3',
                        ink: '#131B2B',
                        accent: {
                            50: '#FFF4F2',
                            100: '#FFE5E0',
                            200: '#FFC7BD',
                            300: '#FA9F90',
                            400: '#E56654',
                            500: '#607938', // Vermilion Poppy Red
                            600: '#28301C',
                            700: '#28301C',
                            800: '#782219',
                            900: '#631E17',
                        },
                        paper: {
                            50: '#F4F2EB',
                            100: '#EAE8DF', // Archival Cream Canvas
                            200: '#DFDDD2',
                            300: '#CFCBC0',
                            400: '#B8B3A6',
                        },
                        dark: {
                            800: '#131B2B',
                            900: '#152B58',
                            950: '#131B2B',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Prevent any unwanted horizontal overflow */
        html, body {
            overflow-x: hidden;
            max-width: 100vw;
            width: 100%;
        }

        /* Base Archival Cream Editorial Monograph Theme */
        body {
            font-family: 'Inter Tight', sans-serif;
            background-color: #EAE8DF;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 400 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.04'/%3E%3C/svg%3E");
            color: #131B2B;
        }

        ::selection {
            background-color: #607938;
            color: #5B91A3;
        }

        /* Glassmorphism header with soft paper tint */
        .glass-header {
            background: rgba(250, 248, 245, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        /* Warm tinted paper for contrast sections */
        .bg-paper-warm {
            background-color: #F4EFEB;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 400 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.045'/%3E%3C/svg%3E");
        }

        /* Modern card with smooth paper tactile border */
        .modern-card {
            background-color: #FFFFFF;
            border: 1px solid rgba(226, 232, 240, 0.85);
            border-radius: 1.5rem;
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .modern-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.1), 0 0 25px -5px rgba(255, 77, 45, 0.12);
            border-color: rgba(255, 77, 45, 0.4);
        }

        /* Organic paper card */
        .paper-card {
            background-color: #FFFFFF;
            border: 1px solid #E8E3D8;
            border-radius: 1.5rem;
            box-shadow: 0 4px 18px -2px rgba(45, 35, 25, 0.04);
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .paper-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px -4px rgba(45, 35, 25, 0.09), 0 0 20px -3px rgba(255, 77, 45, 0.1);
            border-color: rgba(255, 77, 45, 0.4);
        }

        /* ======================================================== */
        /* LUXURY ANIMATIONS & MICRO-INTERACTIONS                   */
        /* ======================================================== */

        /* Floating levitation for Hero Glass Card */
        @keyframes floatLevitate {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-10px) rotate(0.4deg);
            }
        }
        .animate-float-levitate {
            animation: floatLevitate 5.5s ease-in-out infinite;
        }

        /* Ambient breathing aura glow */
        @keyframes auraPulse {
            0%, 100% {
                opacity: 0.12;
                transform: scale(1);
            }
            50% {
                opacity: 0.22;
                transform: scale(1.08);
            }
        }
        .animate-aura-pulse {
            animation: auraPulse 7s ease-in-out infinite;
        }

        /* GitHub Radar beam sweep */
        @keyframes radarSweep {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }
        .animate-radar-sweep {
            animation: radarSweep 5s linear infinite;
            transform-origin: center center;
        }

        /* Sonar radar ping beacon */
        @keyframes sonarPing {
            0% {
                transform: scale(0.85);
                opacity: 0.9;
            }
            70% {
                opacity: 0.3;
            }
            100% {
                transform: scale(3.2);
                opacity: 0;
            }
        }
        .animate-sonar {
            animation: sonarPing 2.4s cubic-bezier(0, 0, 0.2, 1) infinite;
        }

        /* Scroll Reveal Utility Classes (GPU accelerated) */
        .reveal-on-scroll {
            opacity: 0;
            transform: translate3d(0, 32px, 0);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1), transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-on-scroll.revealed {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        .reveal-left {
            opacity: 0;
            transform: translate3d(-36px, 0, 0);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1), transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-left.revealed {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        .reveal-right {
            opacity: 0;
            transform: translate3d(36px, 0, 0);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1), transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-right.revealed {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        .reveal-scale {
            opacity: 0;
            transform: scale(0.93);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1), transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-scale.revealed {
            opacity: 1;
            transform: scale(1);
        }

        /* Stagger Delays for Transitions & Animations */
        .delay-50 { animation-delay: 50ms; transition-delay: 50ms; }
        .delay-75 { animation-delay: 75ms; transition-delay: 75ms; }
        .delay-100 { animation-delay: 100ms; transition-delay: 100ms; }
        .delay-150 { animation-delay: 150ms; transition-delay: 150ms; }
        .delay-200 { animation-delay: 200ms; transition-delay: 200ms; }
        .delay-250 { animation-delay: 250ms; transition-delay: 250ms; }
        .delay-300 { animation-delay: 300ms; transition-delay: 300ms; }
        .delay-350 { animation-delay: 350ms; transition-delay: 350ms; }
        .delay-400 { animation-delay: 400ms; transition-delay: 400ms; }
        .delay-450 { animation-delay: 450ms; transition-delay: 450ms; }
        .delay-500 { animation-delay: 500ms; transition-delay: 500ms; }
        .delay-600 { animation-delay: 600ms; transition-delay: 600ms; }
        .delay-700 { animation-delay: 700ms; transition-delay: 700ms; }

        /* ======================================================== */
        /* HERO MORPH-IN ENTRANCE SUITE (PAGE LOAD CHOREOGRAPHY)    */
        /* ======================================================== */

        /* 1. Left Hero Column: Morphs in with elastic slide, blur fade & scale */
        @keyframes heroMorphLeft {
            0% {
                opacity: 0;
                transform: translate3d(-48px, 24px, 0) scale(0.92);
                filter: blur(12px);
            }
            55% {
                filter: blur(0);
            }
            85% {
                transform: translate3d(4px, -2px, 0) scale(1.01);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
                filter: blur(0);
            }
        }
        .animate-morph-left {
            animation: heroMorphLeft 1.5s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        /* 2. Middle Portrait Cutout: Morphs from organic capsule with blur into sharp card */
        @keyframes heroMorphPortrait {
            0% {
                opacity: 0;
                transform: translate3d(0, 50px, 0) scale(0.85);
                border-radius: 4rem;
                filter: blur(16px) contrast(1.1);
            }
            55% {
                filter: blur(0) contrast(1.02);
            }
            80% {
                transform: translate3d(0, -6px, 0) scale(1.02);
                border-radius: 2rem;
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
                border-radius: 1.5rem;
                filter: blur(0) contrast(1);
            }
        }
        .animate-morph-portrait {
            animation: heroMorphPortrait 1.6s cubic-bezier(0.16, 1, 0.3, 1) 0.25s both;
        }

        /* 3. Glassmorphism Tools Card: Dramatic Morph from frosted capsule with sheen sweep */
        @keyframes heroMorphGlass {
            0% {
                opacity: 0;
                transform: translate3d(0, 55px, 0) scale(0.78);
                border-radius: 9999px;
                filter: blur(14px) brightness(1.2);
                box-shadow: 0 0 0 rgba(255, 77, 45, 0);
            }
            50% {
                filter: blur(0);
            }
            75% {
                transform: translate3d(0, -8px, 0) scale(1.04);
                border-radius: 2.2rem;
                box-shadow: 0 20px 45px rgba(255, 77, 45, 0.22);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
                border-radius: 1.5rem;
                filter: blur(0) brightness(1);
                box-shadow: 0 16px 36px rgba(15, 23, 42, 0.12);
            }
        }
        .animate-morph-glass {
            animation: heroMorphGlass 1.7s cubic-bezier(0.16, 1, 0.3, 1) 0.5s both;
        }

        /* 4. Individual Tool Icons: Staggered Morph Pop */
        @keyframes heroMorphTool {
            0% {
                opacity: 0;
                transform: scale(0.3) translateY(14px);
                filter: blur(4px);
            }
            70% {
                transform: scale(1.15) translateY(-2px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
                filter: blur(0);
            }
        }
        .animate-morph-tool {
            animation: heroMorphTool 0.85s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }

        /* 5. Right Hero Column: Morphs in with elastic slide from right */
        @keyframes heroMorphRight {
            0% {
                opacity: 0;
                transform: translate3d(48px, 24px, 0) scale(0.92);
                filter: blur(12px);
            }
            55% {
                filter: blur(0);
            }
            85% {
                transform: translate3d(-4px, -2px, 0) scale(1.01);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
                filter: blur(0);
            }
        }
        .animate-morph-right {
            animation: heroMorphRight 1.5s cubic-bezier(0.16, 1, 0.3, 1) 0.35s both;
        }

        /* 6. Title Pill & Badge Elastic Morph Pop */
        @keyframes heroMorphPill {
            0% {
                opacity: 0;
                transform: scale(0.65) rotate(-3deg);
                filter: blur(8px);
            }
            65% {
                transform: scale(1.08) rotate(1deg);
                filter: blur(0);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
                filter: blur(0);
            }
        }
        .animate-morph-pill {
            animation: heroMorphPill 1.1s cubic-bezier(0.34, 1.56, 0.64, 1) 0.45s both;
        }

        /* 7. Social Pills Cascade Morph */
        @keyframes heroMorphSocial {
            0% {
                opacity: 0;
                transform: scale(0.35) rotate(-15deg);
            }
            75% {
                transform: scale(1.2) rotate(3deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }
        .animate-morph-social {
            animation: heroMorphSocial 0.85s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }

        /* 8. Specular Light Ray Sheen Sweep across Card */
        @keyframes morphShimmerWipe {
            0% {
                transform: translateX(-150%) skewX(-25deg);
                opacity: 0;
            }
            35% {
                opacity: 0.75;
            }
            100% {
                transform: translateX(250%) skewX(-25deg);
                opacity: 0;
            }
        }
        .morph-shimmer {
            position: relative;
            overflow: hidden;
        }
        .morph-shimmer::after {
            content: '';
            position: absolute;
            inset: -50% -100%;
            background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.7) 50%, transparent 100%);
            pointer-events-none;
            animation: morphShimmerWipe 2.2s cubic-bezier(0.16, 1, 0.3, 1) 0.7s both;
        }

        /* 9. Background Aura Bloom */
        @keyframes heroAuraBloom {
            0% {
                opacity: 0;
                transform: translate(-50%, -20%) scale(0.35);
            }
            50% {
                opacity: 0.28;
                transform: translate(-50%, 0) scale(1.15);
            }
            100% {
                opacity: 0.15;
                transform: translate(-50%, 0) scale(1);
            }
        }
        .animate-aura-bloom {
            animation: heroAuraBloom 2.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        /* ======================================================== */
        /* KINETIC LUXURY PRELOADER                                 */
        /* ======================================================== */
        body.preloader-active {
            overflow: hidden !important;
        }

        /* Hold hero entrance animations in initial 0% state while preloader plays */
        body.preloader-active .animate-morph-left,
        body.preloader-active .animate-morph-portrait,
        body.preloader-active .animate-morph-glass,
        body.preloader-active .animate-morph-tool,
        body.preloader-active .animate-morph-right,
        body.preloader-active .animate-morph-pill,
        body.preloader-active .animate-morph-social,
        body.preloader-active .animate-aura-bloom {
            animation-play-state: paused !important;
        }

        /* Kinetic Slide In From Left (THORIQ, PASYA) */
        @keyframes preloaderSlideInLeft {
            0% {
                transform: translate3d(-105%, 0, 0);
                opacity: 0;
                filter: blur(10px);
            }
            55% {
                filter: blur(0);
            }
            85% {
                transform: translate3d(2%, 0, 0);
            }
            100% {
                transform: translate3d(0, 0, 0);
                opacity: 1;
                filter: blur(0);
            }
        }

        /* Kinetic Slide In From Right (MUHAMMAD, PORTFOLIO) */
        @keyframes preloaderSlideInRight {
            0% {
                transform: translate3d(105%, 0, 0);
                opacity: 0;
                filter: blur(10px);
            }
            55% {
                filter: blur(0);
            }
            85% {
                transform: translate3d(-2%, 0, 0);
            }
            100% {
                transform: translate3d(0, 0, 0);
                opacity: 1;
                filter: blur(0);
            }
        }

        .preloader-line-1 {
            animation: preloaderSlideInLeft 1.15s cubic-bezier(0.16, 1, 0.3, 1) 0.20s both;
            will-change: transform, opacity, filter;
        }
        .preloader-line-2 {
            animation: preloaderSlideInRight 1.15s cubic-bezier(0.16, 1, 0.3, 1) 0.75s both;
            will-change: transform, opacity, filter;
        }
        .preloader-line-3 {
            animation: preloaderSlideInLeft 1.15s cubic-bezier(0.16, 1, 0.3, 1) 1.30s both;
            will-change: transform, opacity, filter;
        }
        .preloader-line-4 {
            animation: preloaderSlideInRight 1.15s cubic-bezier(0.16, 1, 0.3, 1) 1.85s both;
            will-change: transform, opacity, filter;
        }

        /* Dramatic Curtain Lift Exit */
        #preloader {
            transition: transform 1.15s cubic-bezier(0.76, 0, 0.24, 1), opacity 1.15s cubic-bezier(0.76, 0, 0.24, 1);
            will-change: transform;
        }
        #preloader.preloader-curtain-up {
            transform: translate3d(0, -100%, 0);
            pointer-events: none;
        }

        /* Card interactive lift & glow */
        .hover-lift {
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 36px -10px rgba(15, 23, 42, 0.12);
        }

        /* Respect Reduced Motion Preferences */
        @media (prefers-reduced-motion: reduce) {
            #preloader {
                display: none !important;
            }
            body.preloader-active {
                overflow: auto !important;
            }
            .reveal-on-scroll, .reveal-left, .reveal-right, .reveal-scale {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
            .animate-float-levitate, .animate-radar-sweep, .animate-sonar, .animate-aura-pulse,
            .animate-morph-left, .animate-morph-portrait, .animate-morph-glass, .animate-morph-tool,
            .animate-morph-right, .animate-morph-pill, .animate-morph-social, .animate-aura-bloom {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
                filter: none !important;
            }
            .morph-shimmer::after {
                display: none !important;
            }
        }

        /* Section scroll offset for fixed pill navbar */
        section {
            scroll-margin-top: 5.5rem;
        }

        /* Clean Editorial scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #EAE8DF;
        }
        ::-webkit-scrollbar-thumb {
            background: #131B2B;
            border-radius: 0;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #607938;
        }
    </style>

    <!-- Modular Interactive Animation Engine (GSAP, Lenis, Three.js, Swup via Vite) -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/animations.css', 'resources/js/app.js'])
    @endif
</head>
<body class="preloader-active min-h-screen flex flex-col antialiased selection:bg-accent-500 selection:text-white w-full max-w-full overflow-x-hidden relative">

    <!-- Luxury Kinetic Preloader -->
    @include('partials.preloader')

    <!-- Swup Page Transition Curtain Overlay -->
    <div id="page-transition-curtain" aria-hidden="true"></div>

    <!-- Header / Navigation (Floating Pill Navbar) -->
    @include('partials.navbar')

    <!-- Main Content (Swup Transition Container) -->
    <main id="swup" class="transition-fade flex-grow w-full max-w-full overflow-x-hidden">
        @yield('content')
    </main>

    <!-- Footer (Daddy Yankee Archetype C: Full-Bleed Atmospheric Cerulean-to-Cobalt Finale) -->
    <footer id="contact" data-nav-theme="light" class="relative bg-gradient-to-b from-[#2F4A63] via-[#131B2B] to-[#131B2B] text-white pt-24 pb-12 overflow-hidden w-full max-w-full">
        <!-- Giant Faded Editorial Watermark -->
        <div class="absolute inset-x-0 bottom-8 flex justify-center pointer-events-none select-none overflow-hidden z-0">
            <span class="display-compressed text-[22vw] text-[#5B91A3]/[0.07] whitespace-nowrap">
                {{ strtoupper(explode(' ', $user->name ?? 'THORIQ')[0]) }}
            </span>
        </div>

        <!-- Subtle Hairline Top Rule -->
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 relative z-10 w-full">
            <!-- Top Editorial Date & Monograph Tag -->
            <div class="flex items-center justify-between pb-12 border-b border-white/20 text-xs uppercase tracking-[0.2em]">
                <span class="editorial-serif text-base sm:text-lg normal-case tracking-normal text-[#5B91A3]">
                    The Next Chapter
                </span>
                <span class="font-medium text-white/75">
                    {{ strtoupper($user->domicile ?? 'INDONESIA') }} &bull; {{ date('Y') }}
                </span>
            </div>

            <!-- Signature 3-Column Strip: Monogram (Left) | Editorial CTA (Center) | Monochrome Socials (Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center py-16 lg:py-20 border-b border-white/20">
                <!-- Left: Geometric Monogram Emblem -->
                <div class="lg:col-span-3 flex flex-col items-center lg:items-start gap-4">
                    <a href="{{ Route::is('home') ? '#hero' : route('home') }}" class="group inline-flex items-center gap-3">
                        <div class="w-14 h-14 border-2 border-[#5B91A3] flex items-center justify-center group-hover:bg-[#5B91A3] transition-colors duration-300">
                            <svg class="w-7 h-7 text-[#5B91A3] group-hover:text-[#131B2B] transition-colors" viewBox="0 0 32 32" fill="none">
                                <path d="M 4 6 L 28 6 L 26.5 11.5 L 18.5 11.5 L 18.5 27 L 13.5 27 L 13.5 11.5 L 5.5 11.5 Z" fill="currentColor"/>
                            </svg>
                        </div>
                    </a>
                    <span class="text-xs font-medium tracking-[0.18em] uppercase text-white/75">
                        {{ $user->title ?? 'Fullstack Developer' }}
                    </span>
                </div>

                <!-- Center: Editorial Inquiry Copy + Signature Flanked CTA -->
                <div class="lg:col-span-6 text-center space-y-6">
                    <p class="text-xl sm:text-2xl md:text-3xl font-medium tracking-tight text-[#EAE8DF] leading-snug max-w-xl mx-auto">
                        Have an idea, a digital product, or a creative collaboration in mind? Let's craft something timeless together.
                    </p>
                    <div class="pt-2">
                        <a href="mailto:{{ $user->email_contact ?: ($user->email ?: 'thoriqpasya860@gmail.com') }}" data-magnetic data-magnetic-strength="0.3" class="editorial-cta text-2xl sm:text-3xl text-[#5B91A3] hover:text-white">
                            LET'S TALK
                        </a>
                    </div>
                    <p class="text-xs font-medium tracking-[0.14em] uppercase text-white/65">
                        {{ $user->email_contact ?: ($user->email ?: 'thoriqpasya860@gmail.com') }}
                    </p>
                </div>

                <!-- Right: 2-Row Monochrome Social Icon Cluster -->
                <div class="lg:col-span-3 flex flex-col items-center lg:items-end gap-4">
                    <span class="editorial-serif text-base text-white/80">Connect</span>
                    <div class="flex items-center justify-center lg:justify-end gap-2.5 flex-wrap max-w-[200px]">
                        @if ($user->socialLinks && $user->socialLinks->count() > 0)
                            @foreach ($user->socialLinks as $social)
                                <a href="{{ $social->link }}" target="_blank" rel="noopener noreferrer" title="{{ $social->name }}" class="w-10 h-10 border border-white/30 text-white hover:bg-[#5B91A3] hover:text-[#131B2B] hover:border-[#5B91A3] flex items-center justify-center transition-all duration-200">
                                    @include('partials.social-icon', ['social' => $social])
                                </a>
                            @endforeach
                        @else
                            <a href="{{ $user->linkedin_link ?? 'https://linkedin.com' }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 border border-white/30 text-white hover:bg-[#5B91A3] hover:text-[#131B2B] flex items-center justify-center transition-all" title="LinkedIn">
                                @include('partials.social-icon', ['type' => 'linkedin'])
                            </a>
                            <a href="{{ $user->github_link ?? 'https://github.com' }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 border border-white/30 text-white hover:bg-[#5B91A3] hover:text-[#131B2B] flex items-center justify-center transition-all" title="GitHub">
                                @include('partials.social-icon', ['type' => 'github'])
                            </a>
                            <a href="{{ $user->instagram_link ?? 'https://instagram.com' }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 border border-white/30 text-white hover:bg-[#5B91A3] hover:text-[#131B2B] flex items-center justify-center transition-all" title="Instagram">
                                @include('partials.social-icon', ['type' => 'instagram'])
                            </a>
                            <a href="mailto:{{ $user->email_contact ?: ($user->email ?: 'thoriqpasya860@gmail.com') }}" class="w-10 h-10 border border-white/30 text-white hover:bg-[#5B91A3] hover:text-[#131B2B] flex items-center justify-center transition-all" title="Email">
                                @include('partials.social-icon', ['type' => 'email'])
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Bottom Bar: Wide-Tracked Italicized Wordmark & Copyright -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/75">
                <span class="editorial-serif text-lg tracking-[0.22em] uppercase text-[#EAE8DF]">
                    {{ strtoupper($user->name ?? 'THORIQ MUHAMMAD PASYA') }}
                </span>
                <div class="flex items-center gap-5 uppercase tracking-[0.14em] text-[11px]">
                    <a href="{{ Route::is('home') ? '#about' : route('home') . '#about' }}" class="hover:text-[#5B91A3] transition-colors">About Me</a>
                    <a href="{{ Route::is('home') ? '#projects' : route('home') . '#projects' }}" class="hover:text-[#5B91A3] transition-colors">Projects</a>
                    <a href="{{ Route::is('home') ? '#experience' : route('home') . '#experience' }}" class="hover:text-[#5B91A3] transition-colors">Experiences</a>
                </div>
                <p class="text-[11px] uppercase tracking-[0.14em]">
                    &copy; {{ date('Y') }} {{ $user->name }}. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Scripts for Navigation, Scrollspy, Animations & Counters -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Mobile Menu Handling
            const menuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('menu-icon-open');
            const iconClose = document.getElementById('menu-icon-close');

            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', () => {
                    const isHidden = mobileMenu.classList.contains('hidden');
                    if (isHidden) {
                        mobileMenu.classList.remove('hidden');
                        iconOpen.classList.add('hidden');
                        iconClose.classList.remove('hidden');
                    } else {
                        mobileMenu.classList.add('hidden');
                        iconOpen.classList.remove('hidden');
                        iconClose.classList.add('hidden');
                    }
                });

                document.querySelectorAll('.mobile-nav-item').forEach(item => {
                    item.addEventListener('click', () => {
                        mobileMenu.classList.add('hidden');
                        iconOpen.classList.remove('hidden');
                        iconClose.classList.add('hidden');
                    });
                });
            }

            // 2. Scrollspy Active Link Highlighting & Navbar Dynamic Style
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.nav-item');
            const mainHeader = document.getElementById('main-header');

            function handleScroll() {
                const scrollPos = window.scrollY;

                // Subtle header elevation
                if (mainHeader) {
                    if (scrollPos > 30) {
                        mainHeader.classList.add('top-2', 'sm:top-3');
                        mainHeader.classList.remove('top-3', 'sm:top-4');
                    } else {
                        mainHeader.classList.add('top-3', 'sm:top-4');
                        mainHeader.classList.remove('top-2', 'sm:top-3');
                    }
                }

                // Active section detection
                const navCheckPos = scrollPos + 220;
                sections.forEach(section => {
                    const top = section.offsetTop;
                    const height = section.offsetHeight;
                    const id = section.getAttribute('id');
                    if (navCheckPos >= top && navCheckPos < top + height) {
                        navLinks.forEach(link => {
                            if (link.getAttribute('href').endsWith('#' + id)) {
                                link.classList.add('text-accent-400', 'font-semibold');
                                link.classList.remove('text-slate-300');
                            } else {
                                link.classList.remove('text-accent-400', 'font-semibold');
                                link.classList.add('text-slate-300');
                            }
                        });
                    }
                });
            }

            window.addEventListener('scroll', handleScroll, { passive: true });
            handleScroll();

            // 3. High Performance Scroll Reveal via IntersectionObserver
            const revealElements = document.querySelectorAll('.reveal-on-scroll, .reveal-left, .reveal-right, .reveal-scale');
            if ('IntersectionObserver' in window && revealElements.length > 0) {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('revealed');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    root: null,
                    threshold: 0.12,
                    rootMargin: '0px 0px -40px 0px'
                });

                revealElements.forEach(el => revealObserver.observe(el));
            } else {
                // Fallback for older browsers
                revealElements.forEach(el => el.classList.add('revealed'));
            }

            // 4. Animated Number Counter Ticker (CountUp with easeOutExpo)
            const counterElements = document.querySelectorAll('[data-counter-target]');
            if ('IntersectionObserver' in window && counterElements.length > 0) {
                const counterObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const el = entry.target;
                            const target = parseFloat(el.getAttribute('data-counter-target'));
                            const suffix = el.getAttribute('data-counter-suffix') || '';
                            const prefix = el.getAttribute('data-counter-prefix') || '';
                            const duration = parseInt(el.getAttribute('data-counter-duration') || '1600', 10);
                            const hasComma = el.getAttribute('data-counter-comma') === 'true';

                            if (!isNaN(target)) {
                                const startTime = performance.now();
                                function updateCounter(currentTime) {
                                    const elapsed = currentTime - startTime;
                                    const progress = Math.min(elapsed / duration, 1);
                                    // Smooth easeOutExpo curve
                                    const ease = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
                                    const currentVal = Math.floor(ease * target);
                                    const formatted = hasComma ? currentVal.toLocaleString('id-ID') : currentVal;
                                    el.textContent = prefix + formatted + suffix;

                                    if (progress < 1) {
                                        requestAnimationFrame(updateCounter);
                                    } else {
                                        const finalFormatted = hasComma ? target.toLocaleString('id-ID') : target;
                                        el.textContent = prefix + finalFormatted + suffix;
                                    }
                                }
                                requestAnimationFrame(updateCounter);
                            }
                            observer.unobserve(el);
                        }
                    });
                }, {
                    threshold: 0.25
                });

                counterElements.forEach(el => counterObserver.observe(el));
            }
        });
    </script>
</body>
</html>
