@extends('layouts.public')

@section('title', $project->title . ' — ' . ($user->name ?? 'Thoriq'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($project->cv_description ?: $project->description), 160))
@section('og_title', $project->title . ' — Studi Kasus Portofolio')
@section('og_description', \Illuminate\Support\Str::limit(strip_tags($project->cv_description ?: $project->description), 160))
@section('og_image', $project->thumbnail_url)

@section('content')
<!-- Project Detail Section (Obsidian Dark Mode + Hero Expansion + Scroll Parallax) -->
<section class="relative py-28 md:py-36 min-h-screen bg-[#0A0A0A] text-[#F8FAFC] overflow-hidden">
    <!-- Subtle Ambient Glow -->
    <div class="absolute -top-24 right-0 w-[520px] h-[420px] bg-accent-500/12 blur-[150px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 md:space-y-14 relative z-10">
        
        <!-- Back Navigation & Category Pill -->
        <div data-project-meta-stagger class="flex items-center justify-between pb-5 border-b border-white/10">
            <a href="{{ route('home') }}#projects" data-magnetic data-magnetic-strength="0.28" class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-white/15 bg-white/[0.04] hover:border-accent-500/70 hover:text-accent-400 text-xs font-semibold text-slate-200 backdrop-blur-md transition-colors">
                &larr; Kembali ke Portofolio
            </a>
            
            <span class="text-xs font-mono font-bold uppercase tracking-[0.2em] text-accent-400">
                STUDI KASUS PROYEK
            </span>
        </div>

        <!-- Header: Title & Badges -->
        <div class="space-y-4">
            <div data-project-meta-stagger class="flex flex-wrap items-center gap-2">
                @forelse ($project->badges as $badge)
                    <span class="px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase inline-block border"
                          style="background-color: {{ $badge->bg_color }}; color: {{ $badge->text_color }}; border-color: rgba(255,255,255,0.12);">
                        {{ $badge->name }}
                    </span>
                @empty
                    <span class="px-3 py-1 rounded-full bg-accent-500/15 text-accent-400 text-xs font-bold tracking-wider uppercase border border-accent-500/30">
                        Web Application
                    </span>
                @endforelse
            </div>

            <h1 data-project-meta-stagger class="font-brand text-3xl sm:text-4xl md:text-5xl font-black text-white tracking-tight leading-[1.08]">
                {{ $project->title }}
            </h1>
        </div>

        <!-- ======================================================== -->
        <!-- FOTO UTAMA & CAROUSEL MINI (SHOWCASE MEDIA PROYEK)      -->
        <!-- ======================================================== -->
        @php
            $carouselSlides = $slides ?? $project->carousel_slides;
            $allGalleryItems = collect();

            $hasCoverInSlides = $carouselSlides->contains(function ($slide) use ($project) {
                return ($slide['url'] ?? '') === $project->thumbnail_url || !empty($slide['is_cover']);
            });

            if (!$hasCoverInSlides && !empty($project->thumbnail_url)) {
                $allGalleryItems->push([
                    'url' => $project->thumbnail_url,
                    'badge' => 'Cover Proyek',
                    'title' => 'Cover Utama Proyek',
                    'is_cover' => true,
                ]);
            }

            foreach ($carouselSlides as $idx => $slide) {
                $isCover = !empty($slide['is_cover']) || ($slide['url'] === $project->thumbnail_url && $allGalleryItems->isEmpty());
                $allGalleryItems->push([
                    'url' => $slide['url'],
                    'badge' => $isCover ? 'Cover Proyek' : 'Dokumentasi ' . ($allGalleryItems->count() + 1),
                    'title' => $isCover ? 'Cover Proyek' : 'Dokumentasi Proyek #' . ($allGalleryItems->count() + 1),
                    'is_cover' => $isCover,
                ]);
            }

            if ($allGalleryItems->isEmpty()) {
                $allGalleryItems->push([
                    'url' => $project->thumbnail_url,
                    'badge' => 'Cover Proyek',
                    'title' => 'Cover Utama Proyek',
                    'is_cover' => true,
                ]);
            }

            $firstItem = $allGalleryItems->first();
        @endphp

        <div class="space-y-3">
            <div data-project-meta-stagger class="flex items-center justify-between px-1">
                <span class="text-xs font-mono font-bold uppercase tracking-widest text-slate-400">
                    // FOTO &amp; DOKUMENTASI PROYEK
                </span>
                <div class="flex items-center gap-2">
                    @if ($allGalleryItems->count() > 1)
                        <span class="text-[11px] font-semibold text-slate-400 hidden sm:inline-block">
                            {{ $allGalleryItems->count() }} Foto Galeri
                        </span>
                    @endif
                    <span id="active-badge-indicator" class="text-[11px] font-bold text-accent-400 bg-accent-500/15 px-3 py-0.5 rounded-full border border-accent-500/30 transition-all">
                        {{ $firstItem['badge'] }}
                    </span>
                </div>
            </div>

            <!-- Obsidian Glass Showcase Frame -->
            <div data-project-hero-frame class="rounded-3xl p-3 sm:p-4 bg-[#121218]/90 border border-white/10 shadow-[0_24px_60px_rgba(0,0,0,0.65)] overflow-hidden relative space-y-3 sm:space-y-4">
                
                <!-- Main Large Display Frame -->
                <div id="project-main-display" data-cursor-label="ZOOM" class="relative w-full h-[38vh] sm:h-[52vh] md:h-[64vh] min-h-[300px] max-h-[720px] bg-black rounded-2xl overflow-hidden select-none group flex items-center justify-center">
                    
                    <!-- Main Display Image with Smooth Fade Transition -->
                    <img id="main-display-img"
                         src="{{ $firstItem['url'] }}" 
                         alt="{{ $project->title }}" 
                         class="w-full h-full object-contain md:object-cover transition-opacity duration-300 cursor-zoom-in"
                         onclick="openActiveZoom()">
                    
                    <!-- Vignette Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-black/20 pointer-events-none"></div>

                    <!-- Top Left: Current Slide Pill -->
                    <div class="absolute top-4 left-4 z-20 flex items-center gap-2">
                        <span id="main-slide-badge" class="px-3 py-1 rounded-full bg-black/65 backdrop-blur-md border border-white/15 text-white text-[11px] sm:text-xs font-bold tracking-wide shadow-sm">
                            {{ $firstItem['badge'] }}
                        </span>
                    </div>

                    <!-- Top Right: Slide Counter (if > 1 items) -->
                    @if ($allGalleryItems->count() > 1)
                        <div class="absolute top-4 right-4 z-20 bg-black/65 backdrop-blur-md border border-white/20 text-white text-xs font-bold px-3.5 py-1.5 rounded-full flex items-center gap-1.5 shadow-sm">
                            <svg class="w-3.5 h-3.5 text-accent-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span id="slide-counter-current">1</span>
                            <span class="text-white/50">/</span>
                            <span>{{ $allGalleryItems->count() }}</span>
                        </div>
                    @endif

                    <!-- Bottom Right: Click to Zoom CTA -->
                    <button type="button" 
                            onclick="openActiveZoom()"
                            class="absolute bottom-4 right-4 z-20 bg-black/65 hover:bg-accent-500 backdrop-blur-md text-white text-xs font-semibold px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full flex items-center gap-1.5 transition-all shadow-sm active:scale-95 cursor-pointer border border-white/15">
                        <svg class="w-3.5 h-3.5 text-accent-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                        </svg>
                        <span>Perbesar Foto (+)</span>
                    </button>

                    <!-- Navigation Arrows (If > 1 items) -->
                    @if ($allGalleryItems->count() > 1)
                        <button type="button" 
                                id="showcase-prev-btn" 
                                class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/55 hover:bg-accent-500 text-white backdrop-blur-md border border-white/20 flex items-center justify-center transition-all duration-200 shadow-xl opacity-90 sm:opacity-0 group-hover:opacity-100 hover:scale-105 active:scale-95 cursor-pointer"
                                aria-label="Foto Sebelumnya">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>

                        <button type="button" 
                                id="showcase-next-btn" 
                                class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/55 hover:bg-accent-500 text-white backdrop-blur-md border border-white/20 flex items-center justify-center transition-all duration-200 shadow-xl opacity-90 sm:opacity-0 group-hover:opacity-100 hover:scale-105 active:scale-95 cursor-pointer"
                                aria-label="Foto Selanjutnya">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    @endif
                </div>

                <!-- Compact Carousel Strip Directly Underneath Main Photo -->
                @if ($allGalleryItems->count() > 1)
                    <div class="pt-2 sm:pt-3 border-t border-white/10">
                        <div class="flex items-center justify-between mb-2 px-1">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-accent-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-300">
                                    Carousel Foto &amp; Dokumentasi
                                </span>
                            </div>
                            <span class="text-[10px] sm:text-[11px] font-medium text-slate-500">
                                Klik thumbnail untuk menampilkan foto di atas
                            </span>
                        </div>

                        <div class="relative flex items-center">
                            <div id="carousel-strip" class="flex items-center gap-2.5 overflow-x-auto py-1 px-0.5 w-full scroll-smooth">
                                @foreach ($allGalleryItems as $idx => $item)
                                    <button type="button"
                                            class="carousel-thumb relative shrink-0 w-20 h-13 sm:w-24 sm:h-16 md:w-28 md:h-18 rounded-xl overflow-hidden border-2 transition-all duration-200 cursor-pointer group/thumb {{ $idx === 0 ? 'border-accent-500 ring-2 ring-accent-500/40 opacity-100 scale-102' : 'border-white/15 opacity-55 hover:opacity-100 hover:border-white/40' }}"
                                            data-thumb-index="{{ $idx }}"
                                            title="{{ $item['title'] }}"
                                            aria-label="{{ $item['title'] }}">
                                        <img src="{{ $item['url'] }}" 
                                             alt="{{ $item['title'] }}" 
                                             loading="lazy"
                                             class="w-full h-full object-cover">
                                        
                                        @if($item['is_cover'])
                                            <div class="absolute bottom-0 inset-x-0 bg-accent-500/90 text-white text-[9px] font-bold uppercase py-0.5 text-center leading-none tracking-wider">
                                                Cover
                                            </div>
                                        @else
                                            <div class="absolute bottom-0 inset-x-0 bg-black/70 backdrop-blur-xs text-white text-[9px] font-bold py-0.5 text-center leading-none">
                                                #{{ $idx + 1 }}
                                            </div>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>

        <!-- ======================================================== -->
        <!-- DESKRIPSI & SPESIFIKASI PROYEK                           -->
        <!-- ======================================================== -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start pt-4">
            <!-- Left: Description / Story (Article Format from Quill.js) -->
            <div data-animate="reveal" class="lg:col-span-8 space-y-5">
                <h2 class="font-brand text-xl sm:text-2xl font-bold text-white tracking-tight">
                    Deskripsi &amp; Ruang Lingkup Proyek
                </h2>
                <div class="article-body text-base text-slate-300 leading-relaxed font-normal">
                    @if (strip_tags($project->description) !== $project->description)
                        <div class="article-content space-y-4">
                            {!! $project->description !!}
                        </div>
                    @else
                        <div class="whitespace-pre-line leading-relaxed text-slate-300">
                            {!! nl2br(e($project->description)) !!}
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Right: Meta Specs Sidebar Card -->
            <aside data-project-meta-stagger class="lg:col-span-4 rounded-3xl bg-[#121218]/90 border border-white/10 p-6 sm:p-7 space-y-5 sticky top-28 shadow-xl">
                <span class="text-xs font-mono font-bold uppercase tracking-[0.2em] text-accent-400 block">
                    SPESIFIKASI PROYEK
                </span>
                
                <div class="space-y-3.5 text-xs font-medium text-slate-400">
                    <div class="pb-3 border-b border-white/10">
                        <span class="block text-slate-500 mb-0.5">Pengembang:</span>
                        <span class="text-sm font-bold text-white">{{ $project->user->name ?? $user->name }}</span>
                    </div>

                    <div class="pb-3 border-b border-white/10">
                        <span class="block text-slate-500 mb-0.5">Fokus Teknis:</span>
                        <span class="text-sm font-bold text-white">{{ $project->user->title ?? 'Fullstack Web Development' }}</span>
                    </div>

                    @if($project->project_link)
                        <div class="pt-2">
                            <a href="{{ $project->project_link }}" target="_blank" rel="noopener noreferrer" data-magnetic data-magnetic-strength="0.3"
                               class="w-full inline-flex items-center justify-center gap-2 py-3 px-6 rounded-full bg-accent-500 hover:bg-accent-600 text-white font-semibold text-xs sm:text-sm shadow-lg shadow-accent-500/25 transition-colors">
                                Buka Aplikasi Live
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    @else
                        <div class="pb-1">
                            <span class="block text-slate-500 mb-1">Akses:</span>
                            <span class="text-xs font-semibold text-slate-300 bg-white/[0.06] border border-white/10 px-3 py-1 rounded-full inline-block">Sistem Internal / Portofolio Riil</span>
                        </div>
                    @endif
                </div>
            </aside>
        </div>

        <!-- Bottom Return CTA -->
        <div class="pt-12 text-center space-y-3">
            <div>
                <a href="{{ route('home') }}#projects" data-magnetic data-magnetic-strength="0.3" class="inline-flex items-center gap-2 px-7 py-3 rounded-full bg-white/[0.07] hover:bg-accent-500 border border-white/15 hover:border-accent-500 text-white font-semibold text-xs sm:text-sm transition-colors shadow-sm">
                    &larr; Kembali ke Semua Proyek
                </a>
            </div>
        </div>

    </div>
</section>

<!-- Zoom Modal Component -->
<div id="zoom-modal" class="fixed inset-0 z-[9995] bg-black/92 backdrop-blur-md hidden items-center justify-center p-4" onclick="closeZoomModal()">
    <button type="button" class="absolute top-6 right-6 text-white/80 hover:text-white p-3 rounded-full bg-white/10 hover:bg-white/20 transition cursor-pointer" aria-label="Tutup modal">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
    <img id="zoom-modal-img" src="" alt="Zoomed view" class="max-w-[92vw] max-h-[88vh] object-contain rounded-2xl shadow-2xl" onclick="event.stopPropagation()">
</div>

<!-- Swup-Safe Carousel & Zoom Script -->
<script data-swup-reload-script>
(function () {
    const galleryItems = @json($allGalleryItems->values());
    let currentIndex = 0;
    const totalItems = galleryItems.length;

    const mainDisplayImg = document.getElementById('main-display-img');
    const mainSlideBadge = document.getElementById('main-slide-badge');
    const activeBadgeIndicator = document.getElementById('active-badge-indicator');
    const counterCurrent = document.getElementById('slide-counter-current');
    const thumbs = document.querySelectorAll('.carousel-thumb');

    function updateDisplay(index) {
        if (!totalItems || !galleryItems[index]) return;

        if (index < 0) {
            currentIndex = totalItems - 1;
        } else if (index >= totalItems) {
            currentIndex = 0;
        } else {
            currentIndex = index;
        }

        const item = galleryItems[currentIndex];

        if (mainDisplayImg) {
            mainDisplayImg.style.opacity = '0.35';
            setTimeout(() => {
                mainDisplayImg.src = item.url;
                mainDisplayImg.alt = item.title || 'Foto Proyek';
                mainDisplayImg.style.opacity = '1';
            }, 120);
        }

        if (mainSlideBadge) mainSlideBadge.textContent = item.badge || 'Foto Proyek';
        if (activeBadgeIndicator) activeBadgeIndicator.textContent = item.badge || 'Foto Proyek';
        if (counterCurrent) counterCurrent.textContent = currentIndex + 1;

        thumbs.forEach((thumb, i) => {
            if (i === currentIndex) {
                thumb.classList.remove('border-white/15', 'opacity-55');
                thumb.classList.add('border-accent-500', 'ring-2', 'ring-accent-500/40', 'opacity-100', 'scale-102');
                thumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            } else {
                thumb.classList.remove('border-accent-500', 'ring-2', 'ring-accent-500/40', 'opacity-100', 'scale-102');
                thumb.classList.add('border-white/15', 'opacity-55');
            }
        });
    }

    function nextSlide() { updateDisplay(currentIndex + 1); }
    function prevSlide() { updateDisplay(currentIndex - 1); }

    const prevBtn = document.getElementById('showcase-prev-btn');
    const nextBtn = document.getElementById('showcase-next-btn');
    if (prevBtn) prevBtn.addEventListener('click', prevSlide);
    if (nextBtn) nextBtn.addEventListener('click', nextSlide);

    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            const idx = parseInt(thumb.getAttribute('data-thumb-index'), 10);
            updateDisplay(idx);
        });
    });

    if (window.__projectKeyHandler) {
        document.removeEventListener('keydown', window.__projectKeyHandler);
    }
    window.__projectKeyHandler = (e) => {
        if (e.key === 'ArrowLeft') prevSlide();
        else if (e.key === 'ArrowRight') nextSlide();
        else if (e.key === 'Escape') window.closeZoomModal();
    };
    document.addEventListener('keydown', window.__projectKeyHandler);

    const displayEl = document.getElementById('project-main-display');
    if (displayEl) {
        let touchStartX = 0;
        displayEl.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        displayEl.addEventListener('touchend', (e) => {
            const diff = e.changedTouches[0].screenX - touchStartX;
            if (Math.abs(diff) > 40) {
                if (diff < 0) nextSlide();
                else prevSlide();
            }
        }, { passive: true });
    }

    window.openZoomModal = function (imgSrc) {
        const modal = document.getElementById('zoom-modal');
        const modalImg = document.getElementById('zoom-modal-img');
        if (modal && modalImg) {
            modalImg.src = imgSrc;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeZoomModal = function () {
        const modal = document.getElementById('zoom-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }
    };

    window.openActiveZoom = function () {
        if (galleryItems[currentIndex]) {
            window.openZoomModal(galleryItems[currentIndex].url);
        }
    };

    document.querySelectorAll('.article-content img').forEach((img) => {
        img.addEventListener('click', function () {
            window.openZoomModal(this.src);
        });
    });
})();
</script>

<style>
    .article-content {
        color: #cbd5e1;
        font-size: 1rem;
        line-height: 1.85;
    }
    .article-content p {
        margin-bottom: 1.25rem;
    }
    .article-content h2 {
        font-family: 'Unbounded', 'Plus Jakarta Sans', sans-serif;
        font-size: 1.45rem;
        font-weight: 800;
        color: #f8fafc;
        letter-spacing: -0.02em;
        margin-top: 2.25rem;
        margin-bottom: 0.75rem;
    }
    .article-content h3 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #f1f5f9;
        letter-spacing: -0.01em;
        margin-top: 1.65rem;
        margin-bottom: 0.5rem;
    }
    .article-content ul {
        list-style-type: disc;
        padding-left: 1.5rem;
        margin-bottom: 1.25rem;
    }
    .article-content ol {
        list-style-type: decimal;
        padding-left: 1.5rem;
        margin-bottom: 1.25rem;
    }
    .article-content li {
        margin-bottom: 0.4rem;
    }
    .article-content blockquote {
        border-left: 4px solid #ff4d2d;
        padding: 0.9rem 1.25rem;
        margin: 1.5rem 0;
        background-color: rgba(255, 77, 45, 0.08);
        border-radius: 0 14px 14px 0;
        color: #e2e8f0;
        font-style: italic;
    }
    .article-content pre {
        background-color: #121218;
        color: #e2e8f0;
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 1rem 1.25rem;
        border-radius: 12px;
        overflow-x: auto;
        font-size: 0.875rem;
        margin: 1.25rem 0;
    }
    .article-content a {
        color: #ff6e4f;
        text-decoration: underline;
        font-weight: 600;
        transition: color 0.15s;
    }
    .article-content a:hover {
        color: #ff4d2d;
    }
    .article-content img {
        display: block;
        width: 100%;
        max-width: 100%;
        height: auto;
        max-height: 580px;
        object-fit: cover;
        border-radius: 1rem;
        margin: 2rem 0;
        box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.65);
        border: 1px solid rgba(255, 255, 255, 0.12);
        cursor: zoom-in;
        will-change: transform, opacity;
        transition: border-color 0.25s ease, box-shadow 0.25s ease;
    }
    .article-content img:hover {
        border-color: rgba(255, 77, 45, 0.5);
        box-shadow: 0 24px 48px -12px rgba(255, 77, 45, 0.2);
    }
</style>
@endsection
