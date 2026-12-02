@extends('layouts.editorial')

@section('content')
@php
    $firstName = strtoupper(explode(' ', $user->name ?? 'THORIQ')[0]);
    $fullName = strtoupper($user->name ?? 'THORIQ MUHAMMAD PASYA');
    $ghUsername = $user->github_username ?? 'ThoriqMP';
    $firstExp = ($user->experiences && $user->experiences->count() > 0) ? $user->experiences->first() : null;
    $firstExpYear = ($firstExp && $firstExp->start_date)
        ? $firstExp->start_date->format('Y')
        : date('Y');
    $firstExpMonth = ($firstExp && $firstExp->start_date)
        ? strtoupper($firstExp->start_date->format('M')) . ' — ' . ($firstExp->end_date ? strtoupper($firstExp->end_date->format('M Y')) : 'PRESENT')
        : '';
    $firstEduYear = ($user->educations && $user->educations->count() > 0 && $user->educations->first()->start_year)
        ? $user->educations->first()->start_year
        : date('Y');
@endphp

<!-- ====================================================================== -->
<!-- HERO: FULL-BLEED CERULEAN POSTCARD WITH MONUMENTAL CANARY TYPOGRAPHY   -->
<!-- Pins & scales down into Crimson-Bordered Postcard with Flanking Type   -->
<!-- ====================================================================== -->
<section id="hero" data-nav-theme="light" data-hero-postcard-wrap class="relative bg-[#EAE8DF] w-full max-w-full overflow-hidden">
    <!-- Giant Cropped Vermilion Red Flanking Typography (Revealed as Hero shrinks into Postcard) -->
    <div class="hidden lg:flex items-center justify-between absolute inset-0 pointer-events-none select-none z-[1] px-2 overflow-hidden" aria-hidden="true">
        <span data-flank-left class="display-compressed text-[20vw] text-[#607938] leading-none opacity-0 -translate-x-1/3">
            {{ substr($firstName, 0, 3) }}
        </span>
        <span data-flank-right class="display-compressed text-[20vw] text-[#607938] leading-none opacity-0 translate-x-1/3">
            {{ date('y') }}
        </span>
    </div>

    <div data-hero-postcard class="relative z-10 min-h-screen w-full bg-[#2F4A63] text-white overflow-hidden flex flex-col justify-between pt-24 pb-10 sm:pt-28 sm:pb-12 px-5 sm:px-8 lg:px-12 will-change-transform origin-center">
        <!-- Subtle Warm Sunlit Gradient Atmosphere -->
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(91,145,163,0.14)_0%,transparent_55%),linear-gradient(to_bottom,rgba(47,74,99,0.12),rgba(19,27,43,0.45))] pointer-events-none z-[1]"></div>

        <!-- Top Editorial Meta Row: Delicate Canary Italic Serif Date & Location -->
        <div data-hero-stagger class="relative z-10 max-w-[1600px] mx-auto w-full flex items-center justify-between pt-4">
            <span class="editorial-serif text-xl sm:text-2xl md:text-3xl text-[#5B91A3]">
                {{ date('F jS, Y') }}
            </span>
            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-[0.2em] text-[#EAE8DF]/90">
                KOTA BOGOR, JAWA BARAT, INDONESIA &mdash; {{ strtoupper($user->title ?? 'FULLSTACK DEVELOPER') }}
            </span>
        </div>

        <!-- Monumental Wall-to-Wall Canary Yellow Display Headline + Foreground Portrait -->
        <div class="relative z-10 max-w-[1600px] mx-auto w-full my-auto py-8 flex flex-col items-center justify-center text-center">
            <!-- Wall-to-Wall Compressed Headline -->
            <h1 data-hero-kinetic class="display-compressed text-[24vw] sm:text-[21vw] lg:text-[18vw] text-[#EAE8DF] select-none w-full leading-[0.8] tracking-[-0.025em] drop-shadow-[0_12px_32px_rgba(19,27,43,0.45)]">
                {{ $firstName }}
            </h1>

            <!-- Foreground Editorial Portrait Overlapping Lower Headline -->
            <div data-hero-stagger class="relative -mt-10 sm:-mt-20 lg:-mt-28 z-20 flex flex-col items-center">
                <div class="postcard-frame-yellow shadow-[0_24px_60px_rgba(19,27,43,0.35)] w-56 h-72 sm:w-68 sm:h-88 md:w-76 md:h-96 overflow-hidden bg-[#131B2B]">
                    @if ($user->avatar_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar_path))
                        <img src="{{ asset('storage/' . $user->avatar_path) }}"
                             alt="{{ $user->name }}"
                             class="w-full h-full object-cover object-top transition-transform duration-700 hover:scale-105">
                    @else
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=900&q=80"
                             alt="{{ $user->name ?? 'Thoriq' }}"
                             class="w-full h-full object-cover object-top transition-transform duration-700 hover:scale-105">
                    @endif
                </div>

                <!-- Signature Flanked Editorial CTA (—— EXPLORE WORK ——) -->
                <div class="mt-7 sm:mt-8 flex flex-wrap items-center justify-center gap-6">
                    <a href="#projects" data-magnetic data-magnetic-strength="0.3" data-cursor-label="EXPLORE" class="editorial-cta text-2xl sm:text-3xl text-[#5B91A3] hover:text-white">
                        EXPLORE WORK
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Postcard Metadata Strip -->
        <div data-hero-stagger class="relative z-10 max-w-[1600px] mx-auto w-full flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-white/20 text-[11px] uppercase tracking-[0.18em] text-[#EAE8DF]/85">
            <span>{{ $fullName }}</span>
            <a href="#about" class="editorial-serif text-base normal-case tracking-normal text-[#5B91A3] hover:text-white transition-colors">
                Scroll to read the monograph &darr;
            </a>
            <span>EDITION {{ date('Y') }}</span>
        </div>
    </div>
</section>

<!-- ====================================================================== -->
<!-- CHAPTER 1: FOUNDATIONS (#about) — ARCHIVAL CREAM SPLIT-RULE SPREAD     -->
<!-- ====================================================================== -->
<section id="about" data-nav-theme="dark" class="relative bg-[#EAE8DF] text-[#131B2B] py-24 md:py-32 border-b border-[#131B2B]/15">
    <div class="max-w-[1500px] mx-auto px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-0 relative">
            <!-- Crisp 1px Vertical Center Rule (Desktop) -->
            <div class="hidden lg:block absolute top-0 bottom-0 left-1/2 w-px bg-[#131B2B]/20 pointer-events-none"></div>

            <!-- Left 50% (Sticky): Chapter Title & Giant Cobalt Display -->
            <div class="lg:col-span-6 lg:pr-12 xl:pr-16">
                <div class="lg:sticky lg:top-28 space-y-6">
                    <div class="flex items-baseline gap-3">
                        <span class="editorial-serif text-2xl sm:text-3xl text-[#607938]">1. Foundations</span>
                    </div>

                    <h2 data-animate="kinetic" class="display-compressed text-7xl sm:text-8xl xl:text-[8.5rem] text-[#131B2B]">
                        CRAFTING<br>DIGITAL<br>SYSTEMS
                    </h2>

                    <!-- Editorial Metric Strip -->
                    <div class="grid grid-cols-3 gap-6 pt-8 border-t border-[#131B2B]/20 max-w-md">
                        <div>
                            <span class="display-compressed text-5xl sm:text-6xl text-[#607938] block">
                                {{ str_pad(($user->projects ? $user->projects->count() : 4), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#131B2B]/65 mt-1 block">Projects</span>
                        </div>
                        <div>
                            <span class="display-compressed text-5xl sm:text-6xl text-[#131B2B] block">
                                {{ str_pad(($user->experiences ? $user->experiences->count() : 4), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#131B2B]/65 mt-1 block">Milestones</span>
                        </div>
                        <div>
                            <span class="display-compressed text-5xl sm:text-6xl text-[#131B2B] block">10+</span>
                            <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#131B2B]/65 mt-1 block">Core Tools</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right 50% (Scrolling): Large Inter Tight Editorial Copy + Crimson-Framed Photo -->
            <div class="lg:col-span-6 lg:pl-12 xl:pl-16 space-y-10">
                <p data-animate="reveal" class="text-2xl sm:text-3xl md:text-[2rem] font-medium tracking-[-0.02em] leading-[1.28] text-[#131B2B]">
                    {{ $user->bio ?? 'Designing and engineering meaningful digital products that blend architectural precision, expressive typography, and scalable fullstack performance.' }}
                </p>

                <!-- Archival Crimson-Bordered Workplace Photograph (Clip-Path Curtain Unmask) -->
                <div data-photo-unmask class="postcard-frame-red shadow-[0_18px_40px_rgba(19,27,43,0.08)]">
                    <div class="aspect-[4/3] overflow-hidden bg-[#131B2B]/10">
                        @if ($user->about_image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->about_image_path))
                            <img src="{{ asset('storage/' . $user->about_image_path) }}"
                                 alt="{{ $user->name }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
                        @else
                            <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=1200&q=80"
                                 alt="Designing with Purpose"
                                 loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
                        @endif
                    </div>
                </div>

                <!-- Core Disciplines & Tools Editorial Index -->
                <div id="services" data-animate="reveal" class="pt-4 border-t border-[#131B2B]/20 space-y-5">
                    <div class="flex items-center justify-between">
                        <span class="editorial-serif text-xl text-[#607938]">Disciplines &amp; Core Stack</span>
                        <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#131B2B]/60">01 &mdash; 10</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['Laravel', 'PHP', 'Tailwind CSS', 'Figma', 'Rust', 'Supabase', 'MySQL', 'MediaMTX', 'WebRTC', 'GSAP & Three.js'] as $toolName)
                            <span class="px-3.5 py-1.5 border border-[#131B2B]/25 text-xs font-semibold uppercase tracking-[0.12em] text-[#131B2B] hover:bg-[#131B2B] hover:text-[#EAE8DF] hover:border-[#131B2B] transition-colors cursor-default">
                                {{ $toolName }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ====================================================================== -->
<!-- CHAPTER 2: CHRONICLE (#experience) — STICKY ODOMETER TIMELINE          -->
<!-- Exact Daddy Yankee Archetype A: Giant Rolling Navy Year Left | Rule    -->
<!-- ====================================================================== -->
<section id="experience" data-nav-theme="dark" class="relative bg-[#EAE8DF] text-[#131B2B] py-24 md:py-32 border-b border-[#131B2B]/15">
    <div class="max-w-[1500px] mx-auto px-5 sm:px-8 lg:px-12">
        <!-- Chapter Top Bar & Tab Switcher -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-10 mb-14 border-b border-[#131B2B]/20">
            <div>
                <span class="editorial-serif text-2xl sm:text-3xl text-[#607938] block">2. Chronicle</span>
                <h2 data-animate="kinetic" class="display-compressed text-5xl sm:text-7xl text-[#131B2B] mt-1">
                    EXPERIENCE &amp; EDUCATION
                </h2>
            </div>

            <div class="inline-flex items-center border border-[#131B2B]/30 p-1 self-start sm:self-auto">
                <button id="tab-btn-exp" type="button" class="px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] bg-[#131B2B] text-[#EAE8DF] transition-colors cursor-pointer">
                    Work Experience
                </button>
                <button id="tab-btn-edu" type="button" class="px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] text-[#131B2B]/70 hover:text-[#607938] transition-colors cursor-pointer">
                    Education
                </button>
            </div>
        </div>

        <!-- TAB 1: WORK EXPERIENCE ODOMETER SPLIT-SCREEN -->
        <div id="tab-content-exp" data-timeline-container class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-0 relative transition-opacity duration-300">
            <!-- Crisp 1px Vertical Center Rule + Scroll-Driven SVG Spine -->
            <div class="hidden lg:block absolute top-0 bottom-0 left-1/2 w-1 -translate-x-1/2 pointer-events-none" aria-hidden="true">
                <svg data-timeline-svg class="w-full h-full overflow-visible" viewBox="0 0 4 1000" preserveAspectRatio="none">
                    <line x1="2" y1="0" x2="2" y2="1000" stroke="rgba(19,27,43,0.16)" stroke-width="1" />
                    <path d="M 2 0 L 2 1000" stroke="#607938" stroke-width="2.5" fill="none" />
                </svg>
            </div>

            <!-- Left 50% (GSAP-Pinned Giant Odometer Year + Month — tracks full Experience list!) -->
            <div class="lg:col-span-6 lg:pr-12">
                <div data-odometer-pin="exp" class="sticky top-16 lg:static z-20 bg-[#EAE8DF]/95 lg:bg-transparent backdrop-blur-sm lg:backdrop-blur-none py-3 lg:py-0 border-b border-[#131B2B]/15 lg:border-b-0 flex flex-row lg:flex-col items-baseline lg:items-start justify-between gap-2">
                    <div>
                        <div class="overflow-hidden py-1" style="perspective: 900px;">
                            <span data-odometer-year="exp" class="display-compressed block text-7xl sm:text-8xl lg:text-[15rem] xl:text-[18rem] text-[#131B2B] leading-[0.82] select-none tabular-nums will-change-transform">
                                {{ $firstExpYear }}
                            </span>
                        </div>
                        @if (!empty($firstExpMonth))
                            <div class="overflow-hidden mt-1.5 lg:mt-3" style="perspective: 700px;">
                                <span data-odometer-month="exp" class="block text-xs sm:text-sm lg:text-base font-bold uppercase tracking-[0.24em] text-[#607938] tabular-nums will-change-transform">
                                    {{ $firstExpMonth }}
                                </span>
                            </div>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 lg:mt-4">
                        <span class="hidden sm:inline-block w-8 h-[1.5px] bg-[#607938]"></span>
                        <span class="editorial-serif text-lg sm:text-2xl text-[#131B2B]/80">
                            2. Work Chronicle
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right 50% (Scrolling Milestones) -->
            <div data-odometer-list="exp" class="lg:col-span-6 lg:pl-12 xl:pl-16 space-y-12">
                @if ($user->experiences && $user->experiences->count() > 0)
                    @foreach ($user->experiences as $exp)
                        @php
                            $expYear = $exp->start_date ? $exp->start_date->format('Y') : date('Y');
                            $expStartLabel = $exp->start_date ? $exp->start_date->format('M Y') : $expYear;
                            $expEndLabel = $exp->end_date ? $exp->end_date->format('M Y') : 'Present';
                            $expMonthRange = $exp->start_date
                                ? strtoupper($exp->start_date->format('M')) . ' — ' . ($exp->end_date ? strtoupper($exp->end_date->format('M Y')) : 'PRESENT')
                                : $expYear;
                        @endphp
                        <article data-timeline-card
                                 data-milestone-group="exp"
                                 data-milestone-year="{{ $expYear }}"
                                 data-milestone-month="{{ $expMonthRange }}"
                                 class="pb-10 border-b border-[#131B2B]/20 space-y-3 group">
                            <div class="flex items-baseline justify-between gap-4">
                                <span class="editorial-serif text-xl text-[#607938] whitespace-nowrap">
                                    {{ $expStartLabel }} &mdash; {{ $expEndLabel }}
                                </span>
                                <span class="text-xs font-semibold uppercase tracking-[0.14em] text-[#131B2B] text-right">
                                    {{ $exp->company_name }}
                                </span>
                            </div>

                            <h3 class="display-compressed text-4xl sm:text-5xl text-[#131B2B] group-hover:text-[#607938] transition-colors">
                                {{ $exp->position }}
                            </h3>

                            @if ($exp->has_bullet_points)
                                <ul class="space-y-2 text-base text-[#131B2B]/80 leading-relaxed pt-1">
                                    @foreach ($exp->points as $point)
                                        <li class="flex items-start gap-3">
                                            <span class="w-1.5 h-1.5 bg-[#607938] mt-2.5 shrink-0"></span>
                                            <span>{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @elseif ($exp->description)
                                <p class="text-base sm:text-lg text-[#131B2B]/80 leading-relaxed whitespace-pre-line">
                                    {{ $exp->description }}
                                </p>
                            @endif
                        </article>
                    @endforeach
                @else
                    <p class="text-base text-[#131B2B]/60">Belum ada riwayat pengalaman kerja yang ditambahkan.</p>
                @endif
            </div>
        </div>

        <!-- TAB 2: EDUCATION ODOMETER SPLIT-SCREEN -->
        <div id="tab-content-edu" data-timeline-container class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-0 relative hidden opacity-0 transition-opacity duration-300">
            <div class="hidden lg:block absolute top-0 bottom-0 left-1/2 w-1 -translate-x-1/2 pointer-events-none" aria-hidden="true">
                <svg data-timeline-svg class="w-full h-full overflow-visible" viewBox="0 0 4 1000" preserveAspectRatio="none">
                    <line x1="2" y1="0" x2="2" y2="1000" stroke="rgba(19,27,43,0.16)" stroke-width="1" />
                    <path d="M 2 0 L 2 1000" stroke="#131B2B" stroke-width="2.5" fill="none" />
                </svg>
            </div>

            <div class="lg:col-span-6 lg:pr-12">
                <div data-odometer-pin="edu" class="sticky top-16 lg:static z-20 bg-[#EAE8DF]/95 lg:bg-transparent backdrop-blur-sm lg:backdrop-blur-none py-3 lg:py-0 border-b border-[#131B2B]/15 lg:border-b-0 flex flex-row lg:flex-col items-baseline lg:items-start justify-between">
                    <div class="overflow-hidden py-1" style="perspective: 900px;">
                        <span data-odometer-year="edu" class="display-compressed block text-7xl sm:text-8xl lg:text-[15rem] xl:text-[18rem] text-[#607938] leading-[0.82] select-none tabular-nums will-change-transform">
                            {{ $firstEduYear }}
                        </span>
                    </div>
                    <div class="flex items-center gap-3 lg:mt-4">
                        <span class="hidden sm:inline-block w-8 h-[1.5px] bg-[#131B2B]"></span>
                        <span class="editorial-serif text-lg sm:text-2xl text-[#131B2B]/80">
                            2. Academic Archive
                        </span>
                    </div>
                </div>
            </div>

            <div data-odometer-list="edu" class="lg:col-span-6 lg:pl-12 xl:pl-16 space-y-12">
                @if ($user->educations && $user->educations->count() > 0)
                    @foreach ($user->educations as $edu)
                        <article data-timeline-card data-milestone-group="edu" data-milestone-year="{{ $edu->start_year }}" class="pb-10 border-b border-[#131B2B]/20 space-y-3 group">
                            <div class="flex items-baseline justify-between gap-4">
                                <span class="editorial-serif text-xl text-[#131B2B]">
                                    {{ $edu->start_year }} &mdash; {{ $edu->end_year ?? 'Selesai' }}
                                </span>
                                <span class="text-xs font-semibold uppercase tracking-[0.14em] text-[#607938]">
                                    {{ $edu->institution_name }}
                                </span>
                            </div>

                            <h3 class="display-compressed text-4xl sm:text-5xl text-[#131B2B] group-hover:text-[#131B2B] transition-colors">
                                {{ $edu->degree }}{{ !empty($edu->major) ? ' — ' . $edu->major : '' }}
                            </h3>

                            @if ($edu->has_bullet_points)
                                <ul class="space-y-2 text-base text-[#131B2B]/80 leading-relaxed pt-1">
                                    @foreach ($edu->points as $point)
                                        <li class="flex items-start gap-3">
                                            <span class="w-1.5 h-1.5 bg-[#131B2B] mt-2.5 shrink-0"></span>
                                            <span>{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @elseif ($edu->description)
                                <p class="text-base sm:text-lg text-[#131B2B]/80 leading-relaxed whitespace-pre-line">
                                    {{ $edu->description }}
                                </p>
                            @endif
                        </article>
                    @endforeach
                @else
                    <p class="text-base text-[#131B2B]/60">Belum ada riwayat pendidikan yang ditambahkan.</p>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- ====================================================================== -->
<!-- ARCHETYPE B: PINNED FULL-BLEED COBALT KINETIC POSTER DIVIDER           -->
<!-- Pinned with Blurred Reverse-Scrolling Project Poster Wall Behind Type  -->
<!-- ====================================================================== -->
@php
    $posterPresetImages = [
        'https://images.unsplash.com/photo-1555774698-0b77e0d5fac6?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=900&q=80',
    ];
    $posterWallImages = [];
    if ($user->projects && $user->projects->count() > 0) {
        foreach ($user->projects as $pIdx => $proj) {
            $src = ($proj->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($proj->image_path))
                ? asset('storage/' . $proj->image_path)
                : $posterPresetImages[$pIdx % count($posterPresetImages)];
            $posterWallImages[] = [
                'src' => $src,
                'title' => $proj->title,
                'num' => str_pad($pIdx + 1, 2, '0', STR_PAD_LEFT),
            ];
        }
    }
    if (empty($posterWallImages)) {
        foreach ($posterPresetImages as $idx => $src) {
            $posterWallImages[] = [
                'src' => $src,
                'title' => 'Selected Project ' . ($idx + 1),
                'num' => str_pad($idx + 1, 2, '0', STR_PAD_LEFT),
            ];
        }
    }
    $basePosterCount = count($posterWallImages);
    while (count($posterWallImages) < 6) {
        $posterWallImages[] = $posterWallImages[count($posterWallImages) % $basePosterCount];
    }
    $posterCols = [
        array_slice($posterWallImages, 0, 2),
        array_slice($posterWallImages, 2, 2),
        array_slice($posterWallImages, 4, 2),
    ];
@endphp
<section data-nav-theme="light" data-poster-pin class="relative min-h-[85vh] lg:min-h-screen flex items-center bg-[#131B2B] text-[#EAE8DF] py-20 lg:py-0 overflow-hidden">
    <!-- Layer 1 (Initially Crisp Pure Dark Blue + Typography, Gradually Blurs as Posters Glide Over It) -->
    <div data-poster-backdrop class="relative z-10 max-w-[1600px] mx-auto px-5 sm:px-8 lg:px-12 w-full will-change-[filter,transform,opacity]">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-6 text-center lg:text-left">
            <div data-poster-col="left" class="lg:col-span-3 flex justify-center lg:justify-start will-change-transform">
                <span class="display-compressed text-[20vw] lg:text-[13vw] text-[#5B91A3] leading-none">
                    20
                </span>
            </div>
            <div data-poster-col="center" class="lg:col-span-6 text-center will-change-transform">
                <span class="editorial-serif text-xl sm:text-2xl text-[#5B91A3] block mb-2">3. Selected Work</span>
                <h2 data-animate="kinetic" class="display-compressed text-[18vw] sm:text-[14vw] lg:text-[10.5vw] text-[#EAE8DF] leading-[0.82]">
                    BUILD<br>WITH<br>CRAFT
                </h2>
            </div>
            <div data-poster-col="right" class="lg:col-span-3 flex justify-center lg:justify-end will-change-transform">
                <span class="display-compressed text-[20vw] lg:text-[13vw] text-[#5B91A3] leading-none">
                    {{ date('y') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Layer 2 (Foreground Project Posters: Enter on Scroll & Glide Slowly Downward in Front of Blurred Backdrop) -->
    <div class="absolute inset-0 z-20 overflow-hidden pointer-events-none select-none px-5 sm:px-10 lg:px-16" aria-hidden="true">
        <div class="max-w-[1500px] mx-auto h-full grid grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-10 lg:gap-14 items-start">
            @foreach ($posterCols as $cIdx => $colItems)
                <div data-poster-reel="{{ $cIdx }}"
                     class="flex flex-col gap-12 sm:gap-20 will-change-transform opacity-0 {{ $cIdx === 2 ? 'hidden lg:flex' : 'flex' }} {{ $cIdx === 1 ? 'mt-24 sm:mt-36' : ($cIdx === 2 ? 'mt-12 sm:mt-20' : '') }}">
                    @foreach ($colItems as $pItem)
                        <div class="bg-[#EAE8DF] p-2 sm:p-2.5 shadow-[0_28px_70px_rgba(0,0,0,0.65)] border border-[#EAE8DF]/40 rounded-sm">
                            <div class="relative aspect-[4/3] w-full overflow-hidden bg-[#131B2B]">
                                <img src="{{ $pItem['src'] }}"
                                     alt="{{ $pItem['title'] }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover">
                                <span class="absolute top-2 left-2 bg-[#131B2B]/85 text-[#EAE8DF] text-[10px] font-bold tracking-[0.2em] px-2 py-0.5">
                                    {{ $pItem['num'] }}
                                </span>
                            </div>
                            <div class="pt-2 px-1 flex items-center justify-between gap-2 text-[#131B2B]">
                                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] truncate">{{ $pItem['title'] }}</span>
                                <span class="editorial-serif text-xs text-[#607938] shrink-0">{{ date('Y') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ====================================================================== -->
<!-- CHAPTER 3: SELECTED WORK (#projects) — PINNED POSTCARD GALLERY         -->
<!-- Pinned Horizontal Scroll Gallery on ALL Screen Sizes (Mobile & Desktop)-->
<!-- ====================================================================== -->
<section id="projects" data-nav-theme="dark" data-horizontal-gallery class="relative min-h-screen flex flex-col justify-center bg-[#EAE8DF] text-[#131B2B] overflow-hidden border-b border-[#131B2B]/15">
    <div class="max-w-[1500px] mx-auto px-5 sm:px-8 lg:px-12 w-full relative z-10 pt-20 sm:pt-24">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 sm:gap-6 mb-8 sm:mb-10 lg:mb-12">
            <div>
                <span class="editorial-serif text-xl sm:text-3xl text-[#607938] block">3. Portfolio Archive</span>
                <h2 data-animate="kinetic" class="display-compressed text-5xl sm:text-7xl lg:text-8xl text-[#131B2B] mt-1">
                    SELECTED PROJECTS
                </h2>
            </div>

            <div class="space-y-3 max-w-sm">
                <p class="text-sm sm:text-base text-[#131B2B]/75 leading-relaxed">
                    A curated collection of digital products, web applications, and brand experiences crafted with precision.
                </p>
                <div class="flex items-center gap-3 pt-1">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#131B2B]/60 shrink-0">Scroll Archive</span>
                    <div class="h-[2px] flex-1 bg-[#131B2B]/15 overflow-hidden">
                        <div data-horizontal-progress class="h-full w-full bg-[#607938] origin-left scale-x-0"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Horizontal Viewport Track (Mobile & Desktop) -->
    <div data-horizontal-viewport class="w-full overflow-hidden relative z-10 pb-12 sm:pb-14">
        <div data-horizontal-track class="flex flex-nowrap w-max gap-5 sm:gap-8 lg:gap-10 px-5 sm:px-8 lg:px-12 xl:px-20">
            @if ($user->projects && $user->projects->count() > 0)
                @foreach ($user->projects as $index => $project)
                    @php
                        $presetImages = [
                            'https://images.unsplash.com/photo-1555774698-0b77e0d5fac6?auto=format&fit=crop&w=1000&q=80',
                            'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1000&q=80',
                            'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1000&q=80',
                            'https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=1000&q=80',
                        ];
                        $imgSrc = ($project->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($project->image_path))
                            ? asset('storage/' . $project->image_path)
                            : ($presetImages[$index % 4]);
                        $yearBadge = $project->created_at ? $project->created_at->format('Y') : date('Y');
                        $cardNumber = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                    @endphp

                    <article data-project-card data-cursor-label="VIEW" class="group w-[82vw] sm:w-[440px] lg:w-[540px] xl:w-[600px] shrink-0 bg-[#EAE8DF] border-2 border-[#607938] p-3 sm:p-4 shadow-[0_18px_40px_rgba(19,27,43,0.08)] hover:shadow-[0_24px_56px_rgba(96,121,56,0.18)] transition-shadow duration-300">
                        <a href="{{ route('projects.show', $project->id) }}" class="block space-y-4">
                            <!-- Framed Image with Internal Parallax -->
                            <div class="relative aspect-[16/10] overflow-hidden bg-[#131B2B]">
                                <img src="{{ $imgSrc }}"
                                     alt="{{ $project->title }}"
                                     loading="lazy"
                                     data-parallax-img
                                     class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105 will-change-transform">
                                <span class="absolute top-3 left-3 bg-[#607938] text-[#5B91A3] display-compressed text-xl px-2.5 py-1">
                                    {{ $cardNumber }}
                                </span>
                                <span class="absolute top-3 right-3 bg-[#EAE8DF]/95 text-[#131B2B] editorial-serif text-base px-3 py-0.5">
                                    {{ $yearBadge }}
                                </span>
                            </div>

                            <!-- Editorial Postcard Caption -->
                            <div class="px-1 pb-1 flex items-end justify-between gap-4">
                                <div class="space-y-1 min-w-0">
                                    <h3 class="display-compressed text-3xl sm:text-4xl text-[#131B2B] group-hover:text-[#607938] transition-colors truncate">
                                        {{ $project->title }}
                                    </h3>
                                    <p class="text-xs sm:text-sm text-[#131B2B]/70 line-clamp-2">
                                        {{ Str::limit(strip_tags($project->cv_description ?: $project->description), 88) }}
                                    </p>
                                </div>
                                <span class="text-xs font-semibold uppercase tracking-[0.16em] text-[#131B2B] group-hover:text-[#607938] shrink-0">
                                    VIEW &rarr;
                                </span>
                            </div>
                        </a>
                    </article>
                @endforeach
            @else
                <p class="text-base text-[#131B2B]/60">Belum ada proyek yang ditambahkan.</p>
            @endif
        </div>
    </div>
</section>

<!-- ====================================================================== -->
<!-- FULL-BLEED VERMILION RED SPLIT-RULE SPREAD: TECH STACK MARQUEE         -->
<!-- ====================================================================== -->
@php
    $marqueeBadges = collect();
    if ($user->badges && $user->badges->count() > 0) {
        foreach ($user->badges as $b) {
            $marqueeBadges->push($b->name);
        }
    }
    $fallbackStack = ['Laravel 13', 'PHP 8.4', 'Tailwind CSS', 'GSAP & Three.js', 'Figma UI/UX', 'Rust & Tauri', 'WebRTC & MediaMTX', 'MySQL & SQLite'];
    if ($marqueeBadges->count() < 6) {
        foreach ($fallbackStack as $item) {
            if (!$marqueeBadges->contains($item)) {
                $marqueeBadges->push($item);
            }
        }
    }
@endphp

<section id="skills-marquee" data-nav-theme="light" class="relative py-20 md:py-24 bg-[#28301C] text-[#EAE8DF] overflow-hidden border-t border-[#607938]/40">
    <div class="max-w-[1500px] mx-auto px-5 sm:px-8 lg:px-12 mb-10 flex items-baseline justify-between border-b border-[#EAE8DF]/30 pb-5">
        <span class="editorial-serif text-2xl sm:text-3xl text-[#5B91A3]">Tools &amp; Technologies</span>
        <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#EAE8DF]/80 hidden sm:inline">Hover to slow down</span>
    </div>

    <div class="space-y-4 marquee-mask">
        <div class="overflow-hidden">
            <div data-marquee-track data-marquee-direction="left" data-marquee-speed="24" class="flex items-center gap-6 w-max will-change-transform">
                @for ($dup = 0; $dup < 2; $dup++)
                    @foreach ($marqueeBadges as $badgeName)
                        <span class="display-compressed text-5xl sm:text-7xl text-[#EAE8DF] hover:text-[#5B91A3] transition-colors whitespace-nowrap cursor-default">
                            {{ strtoupper($badgeName) }}
                        </span>
                        <span class="editorial-serif text-3xl text-[#5B91A3]">&bull;</span>
                    @endforeach
                @endfor
            </div>
        </div>

        <div class="overflow-hidden">
            <div data-marquee-track data-marquee-direction="right" data-marquee-speed="28" class="flex items-center gap-6 w-max will-change-transform">
                @for ($dup = 0; $dup < 2; $dup++)
                    @foreach ($marqueeBadges->reverse() as $badgeName)
                        <span class="display-compressed text-4xl sm:text-6xl text-[#5B91A3]/90 hover:text-white transition-colors whitespace-nowrap cursor-default">
                            {{ strtoupper($badgeName) }}
                        </span>
                        <span class="editorial-serif text-2xl text-[#EAE8DF]/70">&mdash;</span>
                    @endforeach
                @endfor
            </div>
        </div>
    </div>
</section>

<!-- ====================================================================== -->
<!-- GITHUB CODE ACTIVITY STRIP (DEEP COBALT EDITORIAL BAND)                -->
<!-- ====================================================================== -->
<section id="activity" data-nav-theme="light" class="py-16 md:py-20 bg-[#131B2B] text-[#EAE8DF] border-t border-white/15">
    <div class="max-w-[1500px] mx-auto px-5 sm:px-8 lg:px-12 flex flex-col md:flex-row items-center justify-between gap-8">
        <div class="flex items-center gap-4">
            <img id="gh-avatar" src="https://github.com/{{ $ghUsername }}.png" alt="{{ $ghUsername }}" loading="lazy" class="w-14 h-14 border-2 border-[#5B91A3] object-cover">
            <div>
                <span class="editorial-serif text-lg text-[#5B91A3] block">Open Source &amp; Code</span>
                <a href="https://github.com/{{ $ghUsername }}" target="_blank" rel="noopener noreferrer" class="display-compressed text-3xl sm:text-4xl text-white hover:text-[#5B91A3] transition-colors">
                    GITHUB.COM/{{ strtoupper($ghUsername) }}
                </a>
            </div>
        </div>

        <div class="flex items-center gap-8 sm:gap-12 text-center">
            <div>
                <span id="gh-repos" class="display-compressed text-4xl sm:text-5xl text-[#5B91A3] block">&mdash;</span>
                <span class="text-[11px] uppercase tracking-[0.16em] text-white/75">Repos</span>
            </div>
            <div>
                <span id="gh-followers" class="display-compressed text-4xl sm:text-5xl text-white block">&mdash;</span>
                <span class="text-[11px] uppercase tracking-[0.16em] text-white/75">Followers</span>
            </div>
            <div>
                <span id="gh-following" class="display-compressed text-4xl sm:text-5xl text-white block">&mdash;</span>
                <span class="text-[11px] uppercase tracking-[0.16em] text-white/75">Following</span>
            </div>
        </div>
    </div>
</section>

<!-- ====================================================================== -->
<!-- CHAPTER 4: VOICES (#testimonials) — ARCHIVAL CREAM + 3D TILT CARD      -->
<!-- ====================================================================== -->
<section id="testimonials" data-nav-theme="dark" class="py-24 md:py-32 bg-[#EAE8DF] text-[#131B2B]">
    <div class="max-w-[1500px] mx-auto px-5 sm:px-8 lg:px-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-10 mb-14 border-b border-[#131B2B]/20">
            <div>
                <span class="editorial-serif text-2xl sm:text-3xl text-[#607938] block">4. Voices</span>
                <h2 data-animate="kinetic" class="display-compressed text-6xl sm:text-7xl lg:text-8xl text-[#131B2B] mt-1">
                    CLIENT TESTIMONIALS
                </h2>
            </div>

            @if (isset($testimonials) && $testimonials->count() > 0)
                <button id="toggle-t-form-btn" type="button" data-magnetic data-magnetic-strength="0.25" class="editorial-cta text-xl text-[#607938] hover:text-[#131B2B] cursor-pointer self-start md:self-auto">
                    WRITE A REVIEW
                </button>
            @endif
        </div>

        @if (isset($testimonials) && $testimonials->count() > 0)
            <!-- Crimson-Framed 3D Perspective Tilt Editorial Testimonial Card -->
            <div data-tilt-card class="relative bg-[#F4F2EB] border-2 border-[#607938] p-8 sm:p-12 md:p-16 shadow-[0_20px_48px_rgba(19,27,43,0.08)] mb-10 overflow-hidden">
                <div class="tilt-glare" aria-hidden="true"></div>

                <div class="editorial-serif text-7xl text-[#607938] leading-none mb-4 select-none relative z-10">&ldquo;</div>

                <div id="testimonial-container" class="relative z-10">
                    @foreach ($testimonials as $tIndex => $testi)
                        <div class="testimonial-slide {{ $tIndex === 0 ? 'active' : 'hidden opacity-0' }} transition-opacity duration-300">
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                                <div class="md:col-span-3 flex justify-center md:justify-start">
                                    <div class="w-24 h-24 sm:w-28 sm:h-28 border-2 border-[#131B2B] overflow-hidden bg-[#131B2B] text-[#5B91A3] flex items-center justify-center">
                                        @if (!empty($testi->avatar_path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($testi->avatar_path))
                                            <img src="{{ asset('storage/' . $testi->avatar_path) }}" alt="{{ $testi->name }}" loading="lazy" class="w-full h-full object-cover">
                                        @else
                                            <span class="display-compressed text-5xl">{{ strtoupper(substr($testi->name, 0, 1)) }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="md:col-span-9 space-y-4 text-center md:text-left">
                                    @if ($testi->rating)
                                        <div class="flex items-center justify-center md:justify-start gap-1 text-[#607938] text-base">
                                            @for ($s = 1; $s <= 5; $s++)
                                                <span>{{ $s <= $testi->rating ? '★' : '☆' }}</span>
                                            @endfor
                                            <span class="text-xs font-semibold text-[#131B2B]/60 ml-2">{{ $testi->rating }}.0 / 5.0</span>
                                        </div>
                                    @endif
                                    <p class="text-xl sm:text-2xl md:text-3xl font-medium tracking-tight text-[#131B2B] leading-snug">
                                        &ldquo;{{ $testi->content ?? $testi->message }}&rdquo;
                                    </p>
                                    <div>
                                        <span class="display-compressed text-2xl sm:text-3xl text-[#131B2B] block">{{ $testi->name }}</span>
                                        <span class="editorial-serif text-lg text-[#131B2B]/70 block">
                                            {{ $testi->role ?? 'Client' }}{{ $testi->company ? ' — ' . $testi->company : '' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($testimonials->count() > 1)
                    <div class="flex items-center justify-center md:justify-end gap-3 pt-8 border-t border-[#131B2B]/15 mt-8 relative z-10">
                        <button id="prev-testimonial" type="button" class="w-11 h-11 border border-[#131B2B]/30 hover:bg-[#131B2B] hover:text-[#EAE8DF] flex items-center justify-center transition-colors cursor-pointer" aria-label="Previous Testimonial">&larr;</button>
                        <button id="next-testimonial" type="button" class="w-11 h-11 bg-[#607938] hover:bg-[#131B2B] text-[#EAE8DF] flex items-center justify-center transition-colors cursor-pointer" aria-label="Next Testimonial">&rarr;</button>
                    </div>
                @endif
            </div>
        @endif

        <!-- Visitor Testimonial Submission Form (Archival Cream Editorial Card) -->
        <div id="visitor-form-container" class="{{ (isset($testimonials) && $testimonials->count() > 0) ? 'hidden' : '' }} transition-all duration-300">
            <div class="bg-[#F4F2EB] border-2 border-[#131B2B] p-6 sm:p-10 max-w-2xl mx-auto">
                <div class="space-y-6">
                    <div class="text-center space-y-1">
                        <span class="editorial-serif text-xl text-[#607938] block">Feedback &amp; Ulasan</span>
                        <h3 class="display-compressed text-4xl text-[#131B2B]">TINGGALKAN ULASAN</h3>
                        <p class="text-xs sm:text-sm text-[#131B2B]/65 max-w-md mx-auto">
                            Setiap perangkat dibatasi mengirimkan 1 testimoni.
                        </p>
                    </div>

                    <div id="testimonial-already-submitted" class="hidden p-5 bg-[#131B2B] text-[#EAE8DF] text-xs sm:text-sm text-center">
                        <p class="font-bold text-sm">✓ Anda telah mengirimkan ulasan dari perangkat ini.</p>
                        <p class="text-[#EAE8DF]/80 mt-1">Terima kasih banyak atas feedback dan kepercayaan Anda!</p>
                    </div>

                    <form id="testimonial-form" class="space-y-4">
                        @csrf
                        <input type="hidden" name="device_fingerprint" id="device_fingerprint">
                        <input type="hidden" name="rating" id="t-rating" value="5">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="t-name" class="block text-xs font-semibold uppercase tracking-wider text-[#131B2B]/75 mb-1">Nama Lengkap *</label>
                                <input type="text" id="t-name" name="name" required placeholder="Nama Lengkap Anda"
                                       class="w-full text-sm px-3.5 py-2.5 border border-[#131B2B]/25 focus:outline-none focus:border-[#607938] bg-[#EAE8DF]">
                            </div>
                            <div>
                                <label for="t-role" class="block text-xs font-semibold uppercase tracking-wider text-[#131B2B]/75 mb-1">Jabatan &amp; Perusahaan</label>
                                <input type="text" id="t-role" name="role" placeholder="Jabatan / Perusahaan (Opsional)"
                                       class="w-full text-sm px-3.5 py-2.5 border border-[#131B2B]/25 focus:outline-none focus:border-[#607938] bg-[#EAE8DF]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[#131B2B]/75 mb-1.5">Rating Kepuasan</label>
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1 text-[#607938] text-2xl" id="star-rating-container">
                                    <button type="button" class="star-btn cursor-pointer" data-star="1">★</button>
                                    <button type="button" class="star-btn cursor-pointer" data-star="2">★</button>
                                    <button type="button" class="star-btn cursor-pointer" data-star="3">★</button>
                                    <button type="button" class="star-btn cursor-pointer" data-star="4">★</button>
                                    <button type="button" class="star-btn cursor-pointer" data-star="5">★</button>
                                </div>
                                <span id="rating-text" class="text-xs font-medium text-[#131B2B]/65">5 dari 5 Bintang</span>
                            </div>
                        </div>

                        <div>
                            <label for="t-message-input" class="block text-xs font-semibold uppercase tracking-wider text-[#131B2B]/75 mb-1">Pesan Ulasan *</label>
                            <textarea id="t-message-input" name="content" rows="3" required placeholder="Tuliskan pengalaman Anda selama bekerja sama..."
                                      class="w-full text-sm px-3.5 py-2.5 border border-[#131B2B]/25 focus:outline-none focus:border-[#607938] bg-[#EAE8DF]"></textarea>
                        </div>

                        <div id="t-message" class="hidden text-xs font-semibold p-2.5 text-center"></div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            @if (isset($testimonials) && $testimonials->count() > 0)
                                <button type="button" id="cancel-t-form-btn" class="px-5 py-2 border border-[#131B2B]/30 text-[#131B2B] text-xs font-semibold uppercase tracking-wider cursor-pointer">
                                    Tutup
                                </button>
                            @endif
                            <button type="submit" id="t-submit-btn" class="px-6 py-2.5 bg-[#607938] hover:bg-[#131B2B] text-[#EAE8DF] text-xs font-semibold uppercase tracking-[0.16em] transition-colors cursor-pointer">
                                Kirim Ulasan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Swup-Safe Interactive Elements (Tabs, GitHub Stats, Testimonial Slider & Visitor Form) -->
<script data-swup-reload-script>
(function initEditorialHome() {
    // 1. Live GitHub Profile Stats
    const ghUser = @json($ghUsername);
    fetch('https://api.github.com/users/' + encodeURIComponent(ghUser))
        .then(r => r.ok ? r.json() : null)
        .then(data => {
            if (!data) return;
            const reposEl = document.getElementById('gh-repos');
            const followersEl = document.getElementById('gh-followers');
            const followingEl = document.getElementById('gh-following');
            const avatarEl = document.getElementById('gh-avatar');
            if (reposEl && data.public_repos !== undefined) reposEl.textContent = data.public_repos;
            if (followersEl && data.followers !== undefined) followersEl.textContent = data.followers;
            if (followingEl && data.following !== undefined) followingEl.textContent = data.following;
            if (avatarEl && data.avatar_url) avatarEl.src = data.avatar_url;
        })
        .catch(() => {});

    // 2. Experience & Education Tabs
    const tabBtnExp = document.getElementById('tab-btn-exp');
    const tabBtnEdu = document.getElementById('tab-btn-edu');
    const tabContentExp = document.getElementById('tab-content-exp');
    const tabContentEdu = document.getElementById('tab-content-edu');

    if (tabBtnExp && tabBtnEdu && tabContentExp && tabContentEdu) {
        tabBtnExp.addEventListener('click', () => {
            tabBtnExp.className = 'px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] bg-[#131B2B] text-[#EAE8DF] transition-colors cursor-pointer';
            tabBtnEdu.className = 'px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] text-[#131B2B]/70 hover:text-[#607938] transition-colors cursor-pointer';
            tabContentEdu.classList.add('hidden', 'opacity-0');
            tabContentExp.classList.remove('hidden');
            setTimeout(() => {
                tabContentExp.classList.remove('opacity-0');
                window.PortfolioApp?.refreshScrollTriggers?.();
            }, 30);
        });

        tabBtnEdu.addEventListener('click', () => {
            tabBtnEdu.className = 'px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] bg-[#131B2B] text-[#EAE8DF] transition-colors cursor-pointer';
            tabBtnExp.className = 'px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] text-[#131B2B]/70 hover:text-[#607938] transition-colors cursor-pointer';
            tabContentExp.classList.add('hidden', 'opacity-0');
            tabContentEdu.classList.remove('hidden');
            setTimeout(() => {
                tabContentEdu.classList.remove('opacity-0');
                window.PortfolioApp?.refreshScrollTriggers?.();
            }, 30);
        });
    }

    // 3. Testimonial Slider
    const slides = document.querySelectorAll('.testimonial-slide');
    const prevBtn = document.getElementById('prev-testimonial');
    const nextBtn = document.getElementById('next-testimonial');
    let currentSlide = 0;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            if (i === index) {
                slide.classList.remove('hidden');
                setTimeout(() => {
                    slide.classList.remove('opacity-0');
                    slide.classList.add('opacity-100');
                }, 20);
            } else {
                slide.classList.add('opacity-0');
                slide.classList.remove('opacity-100');
                setTimeout(() => slide.classList.add('hidden'), 260);
            }
        });
    }

    if (prevBtn && nextBtn && slides.length > 1) {
        prevBtn.addEventListener('click', () => {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(currentSlide);
        });
        nextBtn.addEventListener('click', () => {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        });
    }

    // 4. Visitor Testimonial Form Toggle, Star Rating & Submission
    const toggleFormBtn = document.getElementById('toggle-t-form-btn');
    const cancelFormBtn = document.getElementById('cancel-t-form-btn');
    const formContainer = document.getElementById('visitor-form-container');
    const form = document.getElementById('testimonial-form');
    const alreadySubmittedBox = document.getElementById('testimonial-already-submitted');
    const fpInput = document.getElementById('device_fingerprint');

    if (toggleFormBtn && formContainer) {
        toggleFormBtn.addEventListener('click', () => formContainer.classList.toggle('hidden'));
    }
    if (cancelFormBtn && formContainer) {
        cancelFormBtn.addEventListener('click', () => formContainer.classList.add('hidden'));
    }

    let fp = localStorage.getItem('portfolio_device_fp');
    if (!fp) {
        fp = 'fp_' + Math.random().toString(36).substring(2) + '_' + Date.now();
        localStorage.setItem('portfolio_device_fp', fp);
    }
    if (fpInput) fpInput.value = fp;

    if (localStorage.getItem('portfolio_testimonial_submitted') === 'true' && form && alreadySubmittedBox) {
        form.classList.add('hidden');
        alreadySubmittedBox.classList.remove('hidden');
    }

    const starBtns = document.querySelectorAll('.star-btn');
    const ratingInput = document.getElementById('t-rating');
    const ratingText = document.getElementById('rating-text');
    starBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const val = parseInt(btn.getAttribute('data-star'), 10);
            if (ratingInput) ratingInput.value = val;
            if (ratingText) ratingText.textContent = val + ' dari 5 Bintang';
            starBtns.forEach((b) => {
                b.textContent = parseInt(b.getAttribute('data-star'), 10) <= val ? '★' : '☆';
            });
        });
    });

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = document.getElementById('t-submit-btn');
            const msgBox = document.getElementById('t-message');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';
            }

            try {
                const formData = new FormData(form);
                const response = await fetch('{{ route('testimonials.store') }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });
                const data = await response.json().catch(() => null);

                if (response.ok && data && data.success) {
                    localStorage.setItem('portfolio_testimonial_submitted', 'true');
                    location.reload();
                } else {
                    if (msgBox) {
                        msgBox.classList.remove('hidden');
                        msgBox.className = 'text-xs font-semibold p-2.5 text-center bg-[#607938] text-[#EAE8DF]';
                        msgBox.textContent = (data && data.message) ? data.message : 'Gagal mengirim ulasan. Silakan coba lagi.';
                    }
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Kirim Ulasan';
                    }
                }
            } catch {
                if (msgBox) {
                    msgBox.classList.remove('hidden');
                    msgBox.className = 'text-xs font-semibold p-2.5 text-center bg-[#607938] text-[#EAE8DF]';
                    msgBox.textContent = 'Gagal terhubung ke server.';
                }
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Kirim Ulasan';
                }
            }
        });
    }
})();
</script>
@endsection
