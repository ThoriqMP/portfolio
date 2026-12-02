@php
    $seoName = $user->name ?? 'Thoriq Muhammad Pasya';
    $seoShortName = 'Thoriq Pasya';
    $seoJobTitle = $user->title ?? 'Fullstack Web Developer & UI/UX Designer';
    $seoSiteUrl = rtrim(url('/'), '/');
    $seoDefaultTitle = "{$seoName} — {$seoJobTitle} | Portofolio Resmi";
    $seoDefaultDesc = "Portofolio resmi {$seoName} ({$seoShortName}), {$seoJobTitle} berbasis di Kota Bogor, Jawa Barat, Indonesia. Menampilkan proyek aplikasi web, rekayasa perangkat lunak, pengalaman kerja, dan studi kasus desain UI/UX.";

    $seoDefaultImage = (isset($user) && $user->avatar_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar_path))
        ? asset('storage/' . $user->avatar_path)
        : asset('favicon-512x512.png');

    $seoSameAs = (isset($user) && isset($user->socialLinks))
        ? $user->socialLinks
            ->map(fn ($s) => $s->link ?? $s->url ?? null)
            ->filter(fn ($v) => is_string($v) && str_starts_with(trim($v), 'http'))
            ->unique()
            ->values()
            ->all()
        : [];

    $seoKnowsAbout = (isset($user) && isset($user->badges) && $user->badges->count() > 0)
        ? $user->badges->pluck('name')->filter()->unique()->values()->all()
        : ['Fullstack Web Development', 'Laravel', 'PHP', 'JavaScript', 'Tailwind CSS', 'UI/UX Design'];

    $seoAlumniOf = (isset($user) && isset($user->educations) && $user->educations->count() > 0)
        ? $user->educations->map(fn ($ed) => [
            '@type' => 'EducationalOrganization',
            'name' => $ed->institution_name,
        ])->filter(fn ($item) => !empty($item['name']))->values()->all()
        : [];

    $personSchema = [
        '@type' => 'Person',
        '@id' => $seoSiteUrl . '/#person',
        'name' => $seoName,
        'alternateName' => array_values(array_unique(['Thoriq Muhammad Pasya', $seoShortName, 'Thoriq', 'ThoriqMP', $seoName])),
        'givenName' => 'Thoriq',
        'additionalName' => 'Muhammad',
        'familyName' => 'Pasya',
        'jobTitle' => $seoJobTitle,
        'url' => $seoSiteUrl . '/',
        'image' => [
            '@type' => 'ImageObject',
            'url' => $seoDefaultImage,
        ],
        'description' => $seoDefaultDesc,
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Kota Bogor',
            'addressRegion' => 'Jawa Barat',
            'addressCountry' => 'ID',
        ],
        'knowsAbout' => $seoKnowsAbout,
        'sameAs' => $seoSameAs,
    ];

    if (!empty($seoAlumniOf)) {
        $personSchema['alumniOf'] = $seoAlumniOf;
    }

    $seoJsonLd = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                '@id' => $seoSiteUrl . '/#website',
                'url' => $seoSiteUrl . '/',
                'name' => $seoName,
                'alternateName' => [$seoShortName, "{$seoName} Portfolio", 'thoriqpasya.my.id'],
                'description' => $seoDefaultDesc,
                'inLanguage' => 'id-ID',
                'publisher' => [
                    '@id' => $seoSiteUrl . '/#person',
                ],
            ],
            $personSchema,
            [
                '@type' => 'ProfilePage',
                '@id' => url()->current() . '#profilepage',
                'url' => url()->current(),
                'name' => $seoDefaultTitle,
                'isPartOf' => [
                    '@id' => $seoSiteUrl . '/#website',
                ],
                'mainEntity' => [
                    '@id' => $seoSiteUrl . '/#person',
                ],
                'inLanguage' => 'id-ID',
            ],
        ],
    ];
@endphp

    <title>@yield('title', $seoDefaultTitle)</title>

    <!-- Primary Meta Tags for SEO -->
    <meta name="description" content="@yield('meta_description', $seoDefaultDesc)">
    <meta name="keywords" content="{{ $seoName }}, {{ $seoShortName }}, Thoriq, thoriqpasya, Portofolio {{ $seoName }}, Fullstack Web Developer, Software Engineer, UI/UX Designer, Web Developer Bogor, Laravel Developer Indonesia">
    <meta name="author" content="{{ $seoName }}">
    <meta name="application-name" content="{{ $seoName }}">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Google Search Console Verification -->
    <meta name="google-site-verification" content="j3s3lFV7BzPwkGdUH12HhrlNfQdM22TWl-fyn-Ushzs" />

    <!-- Open Graph / Facebook / LinkedIn / WhatsApp -->
    <meta property="og:type" content="profile">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $seoName }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', $seoDefaultTitle)">
    <meta property="og:description" content="@yield('og_description', $seoDefaultDesc)">
    <meta property="og:image" content="@yield('og_image', $seoDefaultImage)">
    <meta property="profile:first_name" content="Thoriq">
    <meta property="profile:last_name" content="Pasya">

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('og_title', $seoDefaultTitle)">
    <meta name="twitter:description" content="@yield('og_description', $seoDefaultDesc)">
    <meta name="twitter:image" content="@yield('og_image', $seoDefaultImage)">

    <!-- Google-Compliant Favicons & Web Manifest (48px multiples + ICO + SVG + Apple Touch) -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192x192.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#090D16">

    <!-- Rich JSON-LD Structured Data (@graph: WebSite + Person + ProfilePage) -->
    <script type="application/ld+json">
    {!! json_encode($seoJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
