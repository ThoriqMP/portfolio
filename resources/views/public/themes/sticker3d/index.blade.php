@extends('layouts.sticker3d')

@section('body_class', 'is-sticker-board')

@section('content')
@php
    $firstName = strtoupper(explode(' ', $user->name ?? 'THORIQ')[0]);
    $roleShort = strtoupper($user->title ?? 'FULLSTACK DEV');
    $locationLabel = 'KOTA BOGOR, JAWA BARAT, INDONESIA';
    $portfolioMeta = [
        'name' => $user->name ?? 'Thoriq Muhammad Pasya',
        'title' => $user->title ?? 'Fullstack Web Developer',
        'email' => $user->email_contact ?: ($user->email ?: 'thoriqpasya860@gmail.com'),
        'cv_url' => url('/cv/download'),
        'domicile' => 'Kota Bogor, Jawa Barat, Indonesia',
    ];
@endphp

<!-- Inject Dynamic SQLite Data Payload for Three.js & GSAP -->
<script>
    window.__CANVAS_ITEMS__ = @json($canvasItems ?? []);
    window.__PORTFOLIO_META__ = @json($portfolioMeta);
</script>

<!-- 3D Extruded Logo Pop-Up Preloader with Interactive [ENTER] & Radiant Light Flash -->
<div id="preloader-3d" aria-label="Loading 3D Portfolio">
    <div id="preloader-light-sweep" aria-hidden="true"></div>
    <div id="preloader-light-flash" aria-hidden="true"></div>

    <div class="relative z-10 flex flex-col items-center gap-4 px-6 text-center">
        <!-- Three.js 3D Extruded Monogram Canvas -->
        <div id="preloader-3d-canvas" class="w-60 h-60 sm:w-72 sm:h-72 flex items-center justify-center"></div>

        <div class="space-y-1.5">
            <span class="font-brand text-xl sm:text-2xl font-black tracking-[0.26em] uppercase text-[#EBEBD8] block">
                {{ $firstName }}
            </span>
            <span id="preloader-status-label" class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#9BA685] block">
                PREPARING 3D WORKSPACE
            </span>
        </div>

        <!-- Smooth Progress Bar (morphs into [ENTER] button at 100%) -->
        <div id="preloader-progress-wrap" class="w-52 sm:w-60 space-y-1.5 pt-2">
            <div class="w-full h-[3px] bg-[#EBEBD8]/20 rounded-full overflow-hidden">
                <div id="preloader-3d-bar" class="h-full bg-[#EBEBD8] transition-all duration-75" style="width: 0%;"></div>
            </div>
            <div class="flex items-center justify-between font-mono text-[10px] font-bold text-[#EBEBD8]/80">
                <span>LOADING 3D</span>
                <span id="preloader-3d-counter" class="tabular-nums text-[#EBEBD8]">0%</span>
            </div>
        </div>

        <!-- Interactive [ENTER] Button (Appears at 100% — Click or Press Enter) -->
        <button id="preloader-enter-btn" type="button" class="hidden mt-2 px-8 py-3 bg-[#EBEBD8] hover:bg-[#9BA685] text-[#455230] hover:text-[#EBEBD8] border-2 border-[#EBEBD8] font-mono text-xs sm:text-sm font-bold uppercase tracking-[0.22em] rounded-xs shadow-[4px_4px_0px_#637544] hover:shadow-[2px_2px_0px_#EBEBD8] transition-all duration-200 cursor-pointer">
            ENTER PORTFOLIO &crarr;
        </button>
    </div>
</div>

<!-- Single-Viewport 100vw x 100vh Interactive 3D Sticker Board -->
<div class="sticker-board-shell">

    <!-- ================================================================ -->
    <!-- MODULAR BRUTALIST TOP NAVIGATION BAR (Chande Bootcamp Aesthetic) -->
    <!-- ================================================================ -->
    <header class="brutalist-header">
        <!-- Block 1: White Brand Identity + Real-Time WIB Clock -->
        <div class="brutalist-block brutalist-brand px-3 sm:px-4 py-2 gap-3 sm:gap-5 shrink-0">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group" aria-label="{{ $user->name }}">
                <div class="w-7 h-7 bg-[#455230] text-[#637544] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 32 32" fill="none">
                        <path d="M 4 6 L 28 6 L 26.5 11.5 L 18.5 11.5 L 18.5 27 L 13.5 27 L 13.5 11.5 L 5.5 11.5 Z" fill="currentColor"/>
                    </svg>
                </div>
                <div class="leading-none">
                    <span class="font-brand text-[11px] sm:text-xs font-black tracking-wider block text-[#455230]">
                        {{ $firstName }}
                    </span>
                    <span class="font-mono text-[9px] font-bold tracking-wider text-[#455230]/70 block mt-0.5 max-w-[110px] truncate">
                        {{ $roleShort }}
                    </span>
                </div>
            </a>

            <div class="hidden sm:flex flex-col items-end leading-tight pl-3 border-l border-[#455230]/15 font-mono text-[10px] font-bold text-[#455230]">
                <span class="tracking-widest">{{ $locationLabel }}</span>
                <span id="live-wib-clock" class="text-[#455230]/75 tabular-nums">--:-- GMT+7</span>
            </div>
        </div>

        <!-- Block 2: Neon Lime (#637544) Status & Interactive Sticker Filter Strip -->
        <div class="brutalist-block brutalist-lime px-3 sm:px-4 gap-2 flex-1 min-w-0 overflow-x-auto">
            <div class="hidden xl:flex items-center gap-1.5 pr-2 mr-1 border-r border-[#455230]/20 shrink-0">
                <span class="w-2 h-2 rounded-full bg-[#455230] animate-pulse"></span>
                <span class="font-mono text-[10px] font-bold tracking-wider uppercase whitespace-nowrap">
                    AVAILABLE FOR WORK
                </span>
            </div>

            <div class="flex items-center gap-1.5" role="group" aria-label="Filter stickers">
                <button type="button" data-sticker-filter="all" class="filter-pill is-active">ALL</button>
                <button type="button" data-sticker-filter="projects" class="filter-pill">PROJECTS</button>
                <button type="button" data-sticker-filter="experience" class="filter-pill">EXPERIENCE</button>
                <button type="button" data-sticker-filter="profile" class="filter-pill">PROFILE</button>
                <button type="button" data-sticker-filter="badges" class="filter-pill">BADGES</button>
            </div>
        </div>

        <!-- Block 3: Tab 01 GALLERY -->
        <button type="button" data-board-tab="gallery" class="hidden md:flex brutalist-block brutalist-tab-dark is-active px-4 lg:px-6 flex-col justify-center items-start shrink-0 cursor-pointer">
            <span class="font-mono text-[9px] text-slate-400 leading-none">01</span>
            <span class="font-mono text-xs font-bold tracking-wider uppercase mt-0.5">GALLERY</span>
        </button>

        <!-- Block 4: Tab 02 ABOUT & CV (Deep Forest Green Accent) -->
        <button type="button" data-board-tab="about" class="hidden md:flex brutalist-block brutalist-tab-forest px-4 lg:px-6 flex-col justify-center items-start shrink-0 cursor-pointer">
            <span class="font-mono text-[9px] text-emerald-200/80 leading-none">02</span>
            <span class="font-mono text-xs font-bold tracking-wider uppercase mt-0.5">ABOUT &amp; CV</span>
        </button>

        <!-- Block 5: Tab 03 CONTACT -->
        <button type="button" data-board-tab="contact" class="hidden lg:flex brutalist-block brutalist-tab-obsidian px-4 lg:px-6 flex-col justify-center items-start shrink-0 cursor-pointer">
            <span class="font-mono text-[9px] text-[#637544] leading-none">03</span>
            <span class="font-mono text-xs font-bold tracking-wider uppercase mt-0.5">CONTACT</span>
        </button>

        <!-- Block 6: Far-Right Neon Lime Shuffle / Organize Grid Toggle -->
        <button id="btn-layout-toggle" type="button" class="brutalist-block brutalist-lime px-4 sm:px-5 justify-center shrink-0 cursor-pointer hover:brightness-105" title="Organize 3D Grid" aria-label="Toggle Shuffle or Organize 3D Grid">
            <div class="dots-grid-icon" aria-hidden="true">
                <span></span><span></span>
                <span></span><span></span>
            </div>
        </button>
    </header>

    <!-- ================================================================ -->
    <!-- MAIN 3D WEBGL STICKER CANVAS STAGE                               -->
    <!-- ================================================================ -->
    <main id="sticker-canvas-stage" class="sticker-grid-bg">
        <!-- Three.js WebGL Canvas mounts here in Fase 2 -->

        <!-- Loading HUD (fades out once 3D stickers mount) -->
        <div id="canvas-loading-hud" class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none select-none z-10 px-6 text-center">
            <span class="font-mono text-[11px] uppercase tracking-[0.25em] text-[#637544] font-bold mb-2">
                // WEAVING 3D STICKER CANVAS
            </span>
            <p class="font-brand text-2xl sm:text-4xl font-black uppercase tracking-tight text-[#455230]">
                {{ $user->name ?? 'THORIQ MUHAMMAD PASYA' }}
            </p>
            <p class="font-mono text-xs text-[#637544] mt-2 max-w-md">
                {{ count($canvasItems ?? []) }} dynamic items loaded from SQLite.
            </p>
        </div>

        <!-- Semantic Accessible Portfolio Summary (for Screen Readers & Search Engine Crawlers indexing the 3D WebGL Canvas) -->
        <section class="sr-only" aria-label="Ringkasan Portofolio {{ $user->name ?? 'Thoriq Muhammad Pasya' }}">
            <h1>{{ $user->name ?? 'Thoriq Muhammad Pasya' }} — {{ $user->title ?? 'Fullstack Web Developer & UI/UX Designer' }}</h1>
            <p>{{ strip_tags($user->bio ?? 'Portofolio resmi Thoriq Muhammad Pasya, Fullstack Web Developer dan UI/UX Designer berbasis di Kota Bogor, Jawa Barat, Indonesia.') }}</p>
            <p>Lokasi: Kota Bogor, Jawa Barat, Indonesia.</p>

            @if($user->projects && $user->projects->count() > 0)
                <h2>Proyek Portofolio {{ $user->name ?? 'Thoriq Muhammad Pasya' }}</h2>
                <ul>
                    @foreach($user->projects as $project)
                        <li>
                            <a href="{{ route('projects.show', $project->id) }}">{{ $project->title }}</a>
                            — {{ \Illuminate\Support\Str::limit(strip_tags($project->cv_description ?: $project->description), 160) }}
                        </li>
                    @endforeach
                </ul>
            @endif

            @if($user->experiences && $user->experiences->count() > 0)
                <h2>Pengalaman Kerja</h2>
                <ul>
                    @foreach($user->experiences as $exp)
                        <li>{{ $exp->position }} di {{ $exp->company_name }}</li>
                    @endforeach
                </ul>
            @endif

            @if($user->badges && $user->badges->count() > 0)
                <h2>Keahlian Teknologi</h2>
                <p>{{ $user->badges->pluck('name')->implode(', ') }}</p>
            @endif

            @if($user->socialLinks && $user->socialLinks->count() > 0)
                <h2>Tautan Resmi &amp; Sosial Media</h2>
                <ul>
                    @foreach($user->socialLinks as $social)
                        @if(!empty($social->link))
                            <li><a href="{{ $social->link }}" rel="me noopener noreferrer">{{ $social->name }}</a></li>
                        @endif
                    @endforeach
                </ul>
            @endif
        </section>

        <!-- Bottom Floating Archival Paper HUD Bar -->
        <div class="absolute bottom-3.5 left-3.5 right-3.5 z-20 flex items-center justify-between pointer-events-none font-mono text-[10px] sm:text-[11px] uppercase tracking-wider">
            <div class="flex items-center gap-2 pointer-events-auto">
                <div class="paper-hud-pill flex items-center gap-2 px-3.5 py-1.5 rounded-md">
                    <span class="w-2 h-2 rounded-full bg-[#455230]"></span>
                    <span id="hud-mode-label" class="text-[#455230] font-bold">COLLAGE</span>
                    <span class="text-[#637544]/50">|</span>
                    <span id="hud-sticker-count" class="text-[#637544] font-bold">{{ count($canvasItems ?? []) }} STICKERS</span>
                </div>

                <button type="button"
                        id="hud-audio-toggle"
                        aria-label="Toggle Ambient Sound"
                        aria-pressed="false"
                        class="paper-hud-pill flex items-center gap-1.5 px-3 py-1.5 rounded-md cursor-pointer hover:bg-[#455230] hover:text-[#EBEBD8] transition-colors text-[#455230] font-bold">
                    <svg data-audio-icon="on" class="w-3.5 h-3.5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                    </svg>
                    <svg data-audio-icon="off" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 9.75L19.5 12m0 0l2.25 2.25M19.5 12l2.25-2.25M19.5 12l-2.25 2.25m-10.5-6l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                    </svg>
                    <span data-audio-label>SOUND OFF</span>
                </button>
            </div>

            <div class="paper-hud-pill hidden sm:flex items-center gap-3 px-3.5 py-1.5 rounded-md">
                <span class="text-[#455230] font-bold">DRAG ANY ITEM TO MOVE</span>
                <span class="text-[#637544]">&bull;</span>
                <span class="text-[#455230] font-bold">CLICK TO INSPECT</span>
                <span class="text-[#637544]">&bull;</span>
                <span class="text-[#637544] font-bold">ESC TO RESET</span>
            </div>
        </div>
    </main>

    <!-- Floating Modal Mount Point (Populated in Fase 3) -->
    <div id="sticker-modal-root" class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-black/65 backdrop-blur-xs" aria-hidden="true"></div>
</div>
@endsection
