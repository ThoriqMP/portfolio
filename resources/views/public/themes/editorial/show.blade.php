@extends('layouts.editorial')

@section('title', $project->title . ' — ' . ($user->name ?? 'Thoriq'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($project->cv_description ?: $project->description), 160))
@section('og_title', $project->title . ' — Studi Kasus Portofolio')
@section('og_description', \Illuminate\Support\Str::limit(strip_tags($project->cv_description ?: $project->description), 160))
@section('og_image', $project->thumbnail_url)

@section('content')
<!-- Project Detail Monograph (Archival Cream #EAE8DF + Cobalt #131B2B + Vermilion #607938) -->
<section data-nav-theme="dark" class="relative py-28 md:py-36 min-h-screen bg-[#EAE8DF] text-[#131B2B]">
    <div class="max-w-[1400px] mx-auto px-5 sm:px-8 lg:px-12 space-y-10 md:space-y-14">

        <!-- Top Back Navigation & Monograph Tag -->
        <div data-project-meta-stagger class="flex items-center justify-between pb-5 border-b border-[#131B2B]/20">
            <a href="{{ route('home') }}#projects" data-magnetic data-magnetic-strength="0.25" class="text-xs font-semibold uppercase tracking-[0.18em] text-[#131B2B] hover:text-[#607938] transition-colors">
                &larr; BACK TO ARCHIVE
            </a>
            <span class="editorial-serif text-lg sm:text-xl text-[#607938]">
                Project Monograph
            </span>
        </div>

        <!-- Header: Badges & Monumental Compressed Title -->
        <div class="space-y-4">
            <div data-project-meta-stagger class="flex flex-wrap items-center gap-2">
                @forelse ($project->badges as $badge)
                    <span class="px-3 py-1 text-[11px] font-semibold tracking-[0.14em] uppercase border border-[#131B2B]/25 bg-[#F4F2EB] text-[#131B2B]">
                        {{ $badge->name }}
                    </span>
                @empty
                    <span class="px-3 py-1 text-[11px] font-semibold tracking-[0.14em] uppercase border border-[#607938] text-[#607938]">
                        Web Application
                    </span>
                @endforelse
            </div>

            <h1 data-project-meta-stagger class="display-compressed text-5xl sm:text-7xl md:text-8xl text-[#131B2B] leading-[0.88]">
                {{ $project->title }}
            </h1>
        </div>

        <!-- Showcase Gallery Logic -->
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

        <!-- Crimson-Bordered Editorial Hero Gallery Frame -->
        <div class="space-y-3">
            <div data-project-meta-stagger class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-[0.18em] text-[#131B2B]/60">
                    // VISUAL ARCHIVE
                </span>
                <span id="active-badge-indicator" class="editorial-serif text-lg text-[#607938]">
                    {{ $firstItem['badge'] }}
                </span>
            </div>

            <div data-project-hero-frame class="border-2 border-[#607938] p-3 sm:p-4 bg-[#F4F2EB] shadow-[0_24px_56px_rgba(19,27,43,0.08)] space-y-4">
                <div id="project-main-display" data-cursor-label="ZOOM" class="relative w-full h-[38vh] sm:h-[52vh] md:h-[64vh] min-h-[300px] max-h-[720px] bg-[#131B2B] overflow-hidden select-none group flex items-center justify-center">
                    <img id="main-display-img"
                         src="{{ $firstItem['url'] }}"
                         alt="{{ $project->title }}"
                         class="w-full h-full object-contain md:object-cover transition-opacity duration-300 cursor-zoom-in"
                         onclick="openActiveZoom()">

                    <div class="absolute top-4 left-4 z-20">
                        <span id="main-slide-badge" class="px-3 py-1 bg-[#607938] text-[#5B91A3] text-xs font-semibold uppercase tracking-[0.14em]">
                            {{ $firstItem['badge'] }}
                        </span>
                    </div>

                    @if ($allGalleryItems->count() > 1)
                        <div class="absolute top-4 right-4 z-20 bg-[#EAE8DF] text-[#131B2B] text-xs font-bold px-3 py-1">
                            <span id="slide-counter-current">1</span> / {{ $allGalleryItems->count() }}
                        </div>

                        <button type="button" id="showcase-prev-btn" class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-11 h-11 bg-[#EAE8DF]/90 hover:bg-[#607938] text-[#131B2B] hover:text-[#EAE8DF] flex items-center justify-center transition-colors cursor-pointer" aria-label="Foto Sebelumnya">&larr;</button>
                        <button type="button" id="showcase-next-btn" class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-11 h-11 bg-[#EAE8DF]/90 hover:bg-[#607938] text-[#131B2B] hover:text-[#EAE8DF] flex items-center justify-center transition-colors cursor-pointer" aria-label="Foto Selanjutnya">&rarr;</button>
                    @endif

                    <button type="button" onclick="openActiveZoom()" class="absolute bottom-4 right-4 z-20 bg-[#131B2B]/85 hover:bg-[#607938] text-[#EAE8DF] text-xs font-semibold uppercase tracking-[0.14em] px-4 py-2 transition-colors cursor-pointer">
                        Zoom (+)
                    </button>
                </div>

                @if ($allGalleryItems->count() > 1)
                    <div id="carousel-strip" class="flex items-center gap-2.5 overflow-x-auto py-1 w-full">
                        @foreach ($allGalleryItems as $idx => $item)
                            <button type="button"
                                    class="carousel-thumb relative shrink-0 w-24 h-16 overflow-hidden border-2 transition-all cursor-pointer {{ $idx === 0 ? 'border-[#607938] opacity-100' : 'border-[#131B2B]/20 opacity-60 hover:opacity-100' }}"
                                    data-thumb-index="{{ $idx }}"
                                    title="{{ $item['title'] }}">
                                <img src="{{ $item['url'] }}" alt="{{ $item['title'] }}" loading="lazy" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Editorial Split Content: Article Left + Specs Sidebar Right -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start pt-4">
            <div data-animate="reveal" class="lg:col-span-8 space-y-5">
                <h2 class="display-compressed text-4xl sm:text-5xl text-[#131B2B]">
                    DESCRIPTION &amp; SCOPE
                </h2>
                <div class="article-body text-base sm:text-lg text-[#131B2B]/85 leading-relaxed">
                    @if (strip_tags($project->description) !== $project->description)
                        <div class="article-content space-y-4">
                            {!! $project->description !!}
                        </div>
                    @else
                        <div class="whitespace-pre-line leading-relaxed">
                            {!! nl2br(e($project->description)) !!}
                        </div>
                    @endif
                </div>
            </div>

            <aside data-project-meta-stagger class="lg:col-span-4 bg-[#F4F2EB] border-2 border-[#131B2B] p-6 sm:p-8 space-y-5 sticky top-28">
                <span class="editorial-serif text-xl text-[#607938] block">Project Specifications</span>

                <div class="space-y-4 text-sm">
                    <div class="pb-3 border-b border-[#131B2B]/15">
                        <span class="block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#131B2B]/55 mb-0.5">Author</span>
                        <span class="font-bold text-[#131B2B]">{{ $project->user->name ?? $user->name }}</span>
                    </div>

                    <div class="pb-3 border-b border-[#131B2B]/15">
                        <span class="block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#131B2B]/55 mb-0.5">Discipline</span>
                        <span class="font-bold text-[#131B2B]">{{ $project->user->title ?? 'Fullstack Web Development' }}</span>
                    </div>

                    @if($project->project_link)
                        <div class="pt-2">
                            <a href="{{ $project->project_link }}" target="_blank" rel="noopener noreferrer" data-magnetic data-magnetic-strength="0.28" class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-6 bg-[#607938] hover:bg-[#131B2B] text-[#EAE8DF] font-semibold text-xs uppercase tracking-[0.18em] transition-colors">
                                OPEN LIVE PROJECT &rarr;
                            </a>
                        </div>
                    @else
                        <div>
                            <span class="block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#131B2B]/55 mb-1">Access</span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-[#131B2B]">Internal System / Real Case Study</span>
                        </div>
                    @endif
                </div>
            </aside>
        </div>

        <!-- Bottom Return CTA -->
        <div class="pt-12 border-t border-[#131B2B]/20 text-center">
            <a href="{{ route('home') }}#projects" data-magnetic data-magnetic-strength="0.3" class="editorial-cta text-2xl sm:text-3xl text-[#131B2B] hover:text-[#607938]">
                ALL PROJECTS
            </a>
        </div>
    </div>
</section>

<!-- Zoom Modal -->
<div id="zoom-modal" class="fixed inset-0 z-[9995] bg-[#131B2B]/95 backdrop-blur-md hidden items-center justify-center p-4" onclick="closeZoomModal()">
    <button type="button" class="absolute top-6 right-6 text-[#EAE8DF] hover:text-[#5B91A3] p-3 border border-white/20 cursor-pointer" aria-label="Tutup modal">&times;</button>
    <img id="zoom-modal-img" src="" alt="Zoomed view" class="max-w-[92vw] max-h-[88vh] object-contain border-2 border-[#607938]" onclick="event.stopPropagation()">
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
            if (i === currentIndex) {
                thumb.classList.remove('border-[#131B2B]/20', 'opacity-60');
                thumb.classList.add('border-[#607938]', 'opacity-100');
            } else {
                thumb.classList.remove('border-[#607938]', 'opacity-100');
                thumb.classList.add('border-[#131B2B]/20', 'opacity-60');
            }
        });
    }

    const prevBtn = document.getElementById('showcase-prev-btn');
    const nextBtn = document.getElementById('showcase-next-btn');
    if (prevBtn) prevBtn.addEventListener('click', () => updateDisplay(currentIndex - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => updateDisplay(currentIndex + 1));

    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            updateDisplay(parseInt(thumb.getAttribute('data-thumb-index'), 10));
        });
    });

    if (window.__projectKeyHandler) {
        document.removeEventListener('keydown', window.__projectKeyHandler);
    }
    window.__projectKeyHandler = (e) => {
        if (e.key === 'ArrowLeft') updateDisplay(currentIndex - 1);
        else if (e.key === 'ArrowRight') updateDisplay(currentIndex + 1);
        else if (e.key === 'Escape') window.closeZoomModal();
    };
    document.addEventListener('keydown', window.__projectKeyHandler);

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
        if (galleryItems[currentIndex]) window.openZoomModal(galleryItems[currentIndex].url);
    };

    document.querySelectorAll('.article-content img').forEach((img) => {
        img.addEventListener('click', function () {
            window.openZoomModal(this.src);
        });
    });
})();
</script>

<style>
    .article-content { color: #262626; font-size: 1.05rem; line-height: 1.85; }
    .article-content p { margin-bottom: 1.25rem; }
    .article-content h2 { font-family: 'Big Shoulders Display', sans-serif; font-size: 2.25rem; font-weight: 900; text-transform: uppercase; color: #131B2B; line-height: 0.95; margin-top: 2.25rem; margin-bottom: 0.75rem; }
    .article-content h3 { font-size: 1.25rem; font-weight: 700; color: #131B2B; margin-top: 1.5rem; margin-bottom: 0.5rem; }
    .article-content ul { list-style-type: disc; padding-left: 1.5rem; margin-bottom: 1.25rem; }
    .article-content ol { list-style-type: decimal; padding-left: 1.5rem; margin-bottom: 1.25rem; }
    .article-content blockquote { border-left: 3px solid #607938; padding: 0.85rem 1.25rem; margin: 1.5rem 0; background-color: #F4F2EB; color: #131B2B; font-style: italic; }
    .article-content pre { background-color: #131B2B; color: #EAE8DF; padding: 1rem 1.25rem; overflow-x: auto; font-size: 0.875rem; margin: 1.25rem 0; }
    .article-content a { color: #607938; text-decoration: underline; font-weight: 600; }
    .article-content img { display: block; width: 100%; max-height: 580px; object-fit: cover; margin: 2rem 0; border: 2px solid #607938; padding: 4px; background: #EAE8DF; cursor: zoom-in; }
</style>
@endsection
