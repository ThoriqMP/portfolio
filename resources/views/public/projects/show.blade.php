@extends('layouts.public')

@section('title', $project->title . ' — ' . ($user->name ?? 'Thoriq'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($project->cv_description ?: $project->description), 160))
@section('og_title', $project->title . ' — Studi Kasus Portofolio')
@section('og_description', \Illuminate\Support\Str::limit(strip_tags($project->cv_description ?: $project->description), 160))
@section('og_image', $project->thumbnail_url)

@section('content')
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

    foreach ($carouselSlides as $slide) {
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

<!-- Woven Straw Background with Archival Paper Full-Article Monograph Sheet -->
<div class="sticker-grid-bg min-h-screen py-6 sm:py-10 px-3 sm:px-6 lg:px-10">
    <div class="max-w-6xl mx-auto">

        <!-- Modular Brutalist Top Navigation Bar -->
        <header class="brutalist-header rounded-t-xl overflow-hidden border-2 border-[#455230] shadow-[6px_6px_0px_#637544]">
            <a href="{{ route('home') }}" class="brutalist-block brutalist-brand px-4 sm:px-6 py-3 font-mono text-xs font-bold uppercase tracking-wider hover:bg-[#EBEBD8] shrink-0">
                &larr; STICKER BOARD
            </a>

            <div class="brutalist-block brutalist-lime px-4 py-3 flex-1 min-w-0 justify-between">
                <span class="font-mono text-[11px] font-bold uppercase tracking-widest text-[#EBEBD8] truncate">
                    CASE STUDY // {{ strtoupper($project->title) }}
                </span>
                <span class="hidden sm:inline-block font-mono text-[10px] font-bold px-2 py-0.5 bg-[#455230] text-[#EBEBD8] rounded-xs ml-3 shrink-0">
                    {{ $project->created_at ? $project->created_at->format('Y') : date('Y') }}
                </span>
            </div>

            @if($project->project_link)
                <a href="{{ $project->project_link }}" target="_blank" rel="noopener noreferrer" class="brutalist-block brutalist-tab-dark px-4 sm:px-6 py-3 font-mono text-xs font-bold uppercase tracking-wider shrink-0">
                    LIVE DEMO ↗
                </a>
            @endif
        </header>

        <!-- Main Archival Paper Monograph Sheet -->
        <article class="bg-[#EBEBD8] border-x-2 border-b-2 border-[#455230] rounded-b-xl shadow-[6px_6px_0px_#637544] p-5 sm:p-10 lg:p-12 space-y-10"
                 style="background-image: url(&quot;data:image/svg+xml,%3Csvg viewBox='0 0 300 300' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='p'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='3'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23p)' opacity='0.05'/%3E%3C/svg%3E&quot;);">

            <!-- Header: Badges & Title -->
            <div class="space-y-4 pb-6 paper-dashed-divider border-t-0 border-b-[1.5px] border-dashed border-[#637544]/40">
                <div class="flex flex-wrap items-center gap-2">
                    @forelse ($project->badges as $badge)
                        <span class="px-3 py-1 bg-[#EBEBD8] border border-[#637544] text-[#455230] font-mono text-[11px] font-bold uppercase tracking-wider rounded-xs">
                            {{ $badge->name }}
                        </span>
                    @empty
                        <span class="px-3 py-1 bg-[#EBEBD8] border border-[#637544] text-[#455230] font-mono text-[11px] font-bold uppercase tracking-wider rounded-xs">
                            Featured Case Study
                        </span>
                    @endforelse
                </div>

                <h1 class="font-brand text-3xl sm:text-4xl md:text-5xl font-black text-[#455230] tracking-tight leading-tight">
                    {{ $project->title }}
                </h1>
            </div>

            <!-- Interactive Gallery Frame (Paper Stamp Style) -->
            <div class="space-y-3">
                <div class="flex items-center justify-between font-mono text-[11px] uppercase tracking-widest text-[#637544]">
                    <span>// PROJECT GALLERY</span>
                    <span id="active-badge-indicator" class="font-bold text-[#455230]">{{ $firstItem['badge'] }}</span>
                </div>

                <div class="bg-[#EBEBD8] border-2 border-[#455230] p-3 sm:p-4 shadow-[5px_5px_0px_#9BA685] space-y-3">
                    <div id="project-main-display" class="relative w-full h-[36vh] sm:h-[52vh] md:h-[60vh] min-h-[260px] max-h-[680px] bg-[#455230] overflow-hidden select-none group flex items-center justify-center">
                        <img id="main-display-img"
                             src="{{ $firstItem['url'] }}"
                             alt="{{ $project->title }}"
                             class="w-full h-full object-contain md:object-cover transition-opacity duration-300 cursor-zoom-in"
                             onclick="openActiveZoom()">

                        <span id="main-slide-badge" class="absolute top-3 left-3 px-3 py-1 bg-[#637544] text-[#EBEBD8] font-mono text-[11px] font-bold uppercase">
                            {{ $firstItem['badge'] }}
                        </span>

                        @if ($allGalleryItems->count() > 1)
                            <div class="absolute top-3 right-3 px-3 py-1 bg-[#EBEBD8] border border-[#455230] font-mono text-xs font-bold text-[#455230]">
                                <span id="slide-counter-current">1</span> / {{ $allGalleryItems->count() }}
                            </div>

                            <button type="button" id="showcase-prev-btn" class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-[#EBEBD8] hover:bg-[#455230] text-[#455230] hover:text-[#EBEBD8] border border-[#455230] font-bold transition-colors cursor-pointer" aria-label="Previous">&larr;</button>
                            <button type="button" id="showcase-next-btn" class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-[#EBEBD8] hover:bg-[#455230] text-[#455230] hover:text-[#EBEBD8] border border-[#455230] font-bold transition-colors cursor-pointer" aria-label="Next">&rarr;</button>
                        @endif

                        <button type="button" onclick="openActiveZoom()" class="absolute bottom-3 right-3 px-3.5 py-1.5 bg-[#455230] hover:bg-[#637544] text-[#EBEBD8] font-mono text-[11px] font-bold uppercase cursor-pointer transition-colors">
                            ZOOM (+)
                        </button>
                    </div>

                    @if ($allGalleryItems->count() > 1)
                        <div id="carousel-strip" class="flex items-center gap-2.5 overflow-x-auto py-1">
                            @foreach ($allGalleryItems as $idx => $item)
                                <button type="button"
                                        class="carousel-thumb relative shrink-0 w-24 h-16 overflow-hidden border-2 transition-all cursor-pointer {{ $idx === 0 ? 'border-[#637544] opacity-100' : 'border-[#455230]/25 opacity-60 hover:opacity-100' }}"
                                        data-thumb-index="{{ $idx }}">
                                    <img src="{{ $item['url'] }}" alt="{{ $item['title'] }}" loading="lazy" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Full Quill.js Article Body + Paper Specs Sidebar -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-8 space-y-5">
                    <h2 class="font-brand text-xl sm:text-2xl font-black text-[#455230] uppercase">
                        Deskripsi &amp; Studi Kasus Lengkap
                    </h2>

                    <div class="article-body">
                        @if (strip_tags($project->description) !== $project->description)
                            <div class="article-content space-y-4">
                                {!! $project->description !!}
                            </div>
                        @else
                            <div class="whitespace-pre-line text-base leading-relaxed text-[#455230]">
                                {!! nl2br(e($project->description)) !!}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Paper Sidebar Card -->
                <aside class="lg:col-span-4 bg-[#EBEBD8] border-2 border-[#455230] p-6 shadow-[5px_5px_0px_#637544] space-y-5 sticky top-6">
                    <span class="font-mono text-xs font-bold uppercase tracking-widest text-[#637544] block">
                        // SPESIFIKASI PROYEK
                    </span>

                    <div class="space-y-4 text-sm">
                        <div class="pb-3 border-b border-dashed border-[#637544]/40">
                            <span class="font-mono text-[10px] uppercase tracking-wider text-[#637544] block">Pengembang</span>
                            <span class="font-bold text-[#455230]">{{ $project->user->name ?? $user->name }}</span>
                        </div>

                        <div class="pb-3 border-b border-dashed border-[#637544]/40">
                            <span class="font-mono text-[10px] uppercase tracking-wider text-[#637544] block">Fokus Teknis</span>
                            <span class="font-bold text-[#455230]">{{ $project->user->title ?? 'Fullstack Web Developer' }}</span>
                        </div>

                        <div class="space-y-2.5 pt-1">
                            @if($project->project_link)
                                <a href="{{ $project->project_link }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 bg-[#455230] hover:bg-[#637544] text-[#EBEBD8] font-mono text-xs font-bold uppercase tracking-wider transition-colors shadow-[3px_3px_0px_#637544]">
                                    BUKA APLIKASI LIVE &rarr;
                                </a>
                            @endif

                            <a href="{{ route('public.cv.download') }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 bg-[#EBEBD8] hover:bg-[#455230] text-[#455230] hover:text-[#EBEBD8] border border-[#455230] font-mono text-xs font-bold uppercase tracking-wider transition-colors">
                                ⬇ UNDUH CV (PDF)
                            </a>
                        </div>
                    </div>
                </aside>
            </div>

            <!-- Bottom Return Bar -->
            <div class="pt-8 paper-dashed-divider flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#455230] hover:bg-[#637544] text-[#EBEBD8] font-mono text-xs font-bold uppercase tracking-wider transition-colors shadow-[3px_3px_0px_#637544]">
                    &larr; KEMBALI KE 3D STICKER BOARD
                </a>
                <span class="font-mono text-[11px] uppercase text-[#637544] hidden sm:inline">
                    {{ $user->name ?? 'Thoriq' }} &bull; {{ date('Y') }}
                </span>
            </div>
        </article>
    </div>
</div>

<!-- Lightbox Zoom Modal -->
<div id="zoom-modal" class="fixed inset-0 z-50 bg-[#455230]/92 backdrop-blur-md hidden items-center justify-center p-4" onclick="closeZoomModal()">
    <button type="button" class="absolute top-6 right-6 w-10 h-10 bg-[#EBEBD8] text-[#455230] border-2 border-[#455230] font-bold cursor-pointer" aria-label="Close">&times;</button>
    <img id="zoom-modal-img" src="" alt="Zoomed view" class="max-w-[92vw] max-h-[88vh] object-contain border-4 border-[#EBEBD8] shadow-2xl" onclick="event.stopPropagation()">
</div>

<script>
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
        currentIndex = index < 0 ? totalItems - 1 : (index >= totalItems ? 0 : index);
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
            thumb.classList.toggle('border-[#637544]', i === currentIndex);
            thumb.classList.toggle('opacity-100', i === currentIndex);
            thumb.classList.toggle('border-[#455230]/25', i !== currentIndex);
            thumb.classList.toggle('opacity-60', i !== currentIndex);
        });
    }

    document.getElementById('showcase-prev-btn')?.addEventListener('click', () => updateDisplay(currentIndex - 1));
    document.getElementById('showcase-next-btn')?.addEventListener('click', () => updateDisplay(currentIndex + 1));

    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => updateDisplay(parseInt(thumb.getAttribute('data-thumb-index'), 10)));
    });

    window.openZoomModal = function (imgSrc) {
        const modal = document.getElementById('zoom-modal');
        const modalImg = document.getElementById('zoom-modal-img');
        if (modal && modalImg) {
            modalImg.src = imgSrc;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    };

    window.closeZoomModal = function () {
        const modal = document.getElementById('zoom-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    };

    window.openActiveZoom = function () {
        if (galleryItems[currentIndex]) window.openZoomModal(galleryItems[currentIndex].url);
    };

    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') updateDisplay(currentIndex - 1);
        else if (e.key === 'ArrowRight') updateDisplay(currentIndex + 1);
        else if (e.key === 'Escape') window.closeZoomModal();
    });

    document.querySelectorAll('.article-content img').forEach((img) => {
        img.addEventListener('click', function () {
            window.openZoomModal(this.src);
        });
    });
})();
</script>

<style>
    .article-content { color: #455230; font-size: 1.05rem; line-height: 1.85; }
    .article-content p { margin-bottom: 1.25rem; }
    .article-content h2 { font-family: 'Unbounded', sans-serif; font-size: 1.45rem; font-weight: 800; color: #455230; margin-top: 2rem; margin-bottom: 0.75rem; }
    .article-content h3 { font-size: 1.2rem; font-weight: 700; color: #455230; margin-top: 1.5rem; margin-bottom: 0.5rem; }
    .article-content ul { list-style-type: disc; padding-left: 1.5rem; margin-bottom: 1.25rem; }
    .article-content ol { list-style-type: decimal; padding-left: 1.5rem; margin-bottom: 1.25rem; }
    .article-content blockquote { border-left: 4px solid #637544; padding: 0.9rem 1.25rem; margin: 1.5rem 0; background-color: #EBEBD8; color: #455230; font-style: italic; }
    .article-content pre { background-color: #455230; color: #EBEBD8; padding: 1rem 1.25rem; overflow-x: auto; font-size: 0.875rem; margin: 1.25rem 0; border: 1.5px solid #455230; }
    .article-content a { color: #637544; text-decoration: underline; font-weight: 700; }
    .article-content img { display: block; width: 100%; max-height: 580px; object-fit: cover; margin: 1.75rem 0; border: 2px solid #455230; padding: 6px; background: #EBEBD8; box-shadow: 4px 4px 0px #9BA685; cursor: zoom-in; }
</style>
@endsection
