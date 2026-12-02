@php
    $fullName = strtoupper(trim($user->name ?? 'THORIQ MUHAMMAD PASYA'));
    $nameParts = array_values(array_filter(preg_split('/\s+/', $fullName)));
    if (empty($nameParts)) {
        $nameParts = ['THORIQ', 'MUHAMMAD', 'PASYA'];
    }

    $roleTitle = trim($user->title ?? 'Software Developer & UI/UX Designer');
    $roleParts = array_values(array_filter(array_map('trim', preg_split('/[,•|\/&]+/', $roleTitle))));
    if (empty($roleParts)) {
        $roleParts = ['Software Developer', 'UI/UX Designer'];
    }

    $workPositions = (isset($user) && isset($user->experiences) && $user->experiences->count() > 0)
        ? $user->experiences->take(3)->map(fn ($e) => [
            'position' => strtoupper($e->position),
            'company' => $e->company_name,
        ])->values()->all()
        : [
            ['position' => 'FULLSTACK WEB DEVELOPER', 'company' => 'Freelance & Studio'],
            ['position' => 'UI/UX DESIGNER', 'company' => 'Digital Products'],
        ];

    $skillBadges = (isset($user) && isset($user->badges) && $user->badges->count() > 0)
        ? $user->badges->take(10)->pluck('name')->map(fn ($n) => strtoupper($n))->values()->all()
        : ['LARAVEL', 'PHP', 'TAILWIND CSS', 'JAVASCRIPT', 'THREE.JS', 'FIGMA', 'MYSQL', 'RUST'];

    // Asymmetric scattered positions for kinetic badges across the viewport
    $badgeSlots = [
        ['top' => '15%', 'left' => '6%',  'rot' => '-4deg', 'delay' => 280],
        ['top' => '22%', 'left' => '74%', 'rot' => '3deg',  'delay' => 400],
        ['top' => '37%', 'left' => '4%',  'rot' => '2deg',  'delay' => 520],
        ['top' => '34%', 'left' => '82%', 'rot' => '-3deg', 'delay' => 640],
        ['top' => '63%', 'left' => '7%',  'rot' => '-2deg', 'delay' => 760],
        ['top' => '66%', 'left' => '76%', 'rot' => '4deg',  'delay' => 880],
        ['top' => '76%', 'left' => '24%', 'rot' => '2deg',  'delay' => 980],
        ['top' => '74%', 'left' => '60%', 'rot' => '-3deg', 'delay' => 1080],
        ['top' => '14%', 'left' => '42%', 'rot' => '1.5deg','delay' => 1160],
        ['top' => '80%', 'left' => '43%', 'rot' => '-2deg', 'delay' => 1240],
    ];
@endphp

<!-- Editorial Modernist Kinetic Typography Preloader (With Interactive ENTER Button & Ambient Sound Trigger) -->
<div id="preloader"
     class="fixed inset-0 z-[99999] bg-[#131B2B] text-[#EAE8DF] flex flex-col justify-between p-5 sm:p-8 md:p-12 overflow-hidden select-none"
     aria-label="Monograph Loading Screen">

    <style>
        @keyframes kineticFloatA {
            0%, 100% { transform: translate3d(0, 0, 0) rotate(var(--k-rot, 0deg)); }
            50% { transform: translate3d(0, -8px, 0) rotate(calc(var(--k-rot, 0deg) + 1.5deg)); }
        }
        @keyframes kineticMarquee {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        @keyframes kineticShimmer {
            0% { transform: translateX(-140%) skewX(-18deg); }
            100% { transform: translateX(240%) skewX(-18deg); }
        }
        .kinetic-reveal-line {
            transform: translateY(115%);
            opacity: 0;
            transition: transform 0.95s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.7s ease;
        }
        .kinetic-reveal-line.is-in {
            transform: translateY(0);
            opacity: 1;
        }
        .kinetic-slide-left {
            transform: translateX(-36px);
            opacity: 0;
            transition: transform 0.9s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.75s ease;
        }
        .kinetic-slide-right {
            transform: translateX(36px);
            opacity: 0;
            transition: transform 0.9s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.75s ease;
        }
        .kinetic-slide-left.is-in,
        .kinetic-slide-right.is-in {
            transform: translateX(0);
            opacity: 1;
        }
        .kinetic-badge-chip {
            opacity: 0;
            transform: translate3d(0, 18px, 0) scale(0.88) rotate(var(--k-rot, 0deg));
            transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.65s ease;
        }
        .kinetic-badge-chip.is-in {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1) rotate(var(--k-rot, 0deg));
            animation: kineticFloatA 5.5s ease-in-out infinite;
            animation-delay: var(--k-float-delay, 0s);
        }
        .kinetic-enter-btn {
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(16px) scale(0.95);
            transition: opacity 0.55s ease, transform 0.55s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }
        .kinetic-enter-btn.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        .kinetic-enter-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.32), transparent);
            animation: kineticShimmer 2.8s ease-in-out infinite;
            pointer-events: none;
        }
        .kinetic-bg-track {
            display: flex;
            width: max-content;
            animation: kineticMarquee 26s linear infinite;
        }
    </style>

    <!-- Subtle Ambient Background Kinetic Ghost Marquee -->
    <div class="pointer-events-none absolute inset-0 flex flex-col justify-around opacity-[0.045] overflow-hidden" aria-hidden="true">
        <div class="kinetic-bg-track display-compressed text-[16vw] sm:text-[11vw] whitespace-nowrap text-[#EAE8DF]">
            <span class="pr-12">{{ $fullName }} &bull; {{ implode(' • ', $roleParts) }} &bull; {{ implode(' • ', array_slice($skillBadges, 0, 5)) }} &bull;</span>
            <span class="pr-12">{{ $fullName }} &bull; {{ implode(' • ', $roleParts) }} &bull; {{ implode(' • ', array_slice($skillBadges, 0, 5)) }} &bull;</span>
        </div>
        <div class="kinetic-bg-track display-compressed text-[14vw] sm:text-[9vw] whitespace-nowrap text-[#5B91A3]" style="animation-direction: reverse; animation-duration: 32s;">
            <span class="pr-12">{{ implode(' • ', $skillBadges) }} &bull; PORTFOLIO MONOGRAPH &bull;</span>
            <span class="pr-12">{{ implode(' • ', $skillBadges) }} &bull; PORTFOLIO MONOGRAPH &bull;</span>
        </div>
    </div>

    <!-- Top Editorial Metadata Bar -->
    <div class="relative z-20 flex items-center justify-between w-full max-w-[1500px] mx-auto text-[11px] uppercase tracking-[0.22em]">
        <span class="editorial-serif text-lg sm:text-xl normal-case tracking-normal text-[#5B91A3]">
            {{ date('F Y') }}
        </span>
        <span class="font-semibold text-[#EAE8DF]/75 hidden sm:inline">
            KOTA BOGOR, INDONESIA &mdash; MONOGRAPH EDITION
        </span>
        <span class="font-bold text-[#607938] bg-[#EAE8DF]/10 border border-[#EAE8DF]/15 px-2.5 py-1 rounded-full text-[10px]">
            VOL. {{ date('Y') }}
        </span>
    </div>

    <!-- Kinetic Typography Stage (Asymmetric Multi-Position Layout) -->
    <div id="kinetic-stage" class="relative z-20 flex-1 w-full max-w-[1500px] mx-auto my-4 flex flex-col justify-center">

        <!-- Asymmetric Top-Left Expertise Block -->
        <div class="hidden md:block absolute top-2 left-0 max-w-xs kinetic-slide-left" data-kinetic-delay="180">
            <span class="block text-[10px] font-bold uppercase tracking-[0.25em] text-[#5B91A3] mb-1">01 / EXPERTISE</span>
            <div class="flex flex-col gap-0.5">
                @foreach (array_slice($roleParts, 0, 2) as $rIdx => $rPart)
                    <span class="{{ $rIdx === 0 ? 'font-bold text-sm uppercase tracking-[0.12em] text-[#EAE8DF]' : 'editorial-serif text-xl text-[#EAE8DF]/80' }}">
                        {{ $rPart }}
                    </span>
                @endforeach
            </div>
        </div>

        <!-- Asymmetric Top-Right Work Positions Block -->
        <div class="hidden md:block absolute top-2 right-0 text-right max-w-xs kinetic-slide-right" data-kinetic-delay="320">
            <span class="block text-[10px] font-bold uppercase tracking-[0.25em] text-[#607938] mb-1">02 / WORK ROLES</span>
            <div class="flex flex-col gap-1">
                @foreach (array_slice($workPositions, 0, 2) as $wp)
                    <div class="leading-tight">
                        <span class="block text-xs font-bold tracking-[0.14em] text-[#EAE8DF]">{{ $wp['position'] }}</span>
                        <span class="block editorial-serif text-sm text-[#5B91A3]">@ {{ $wp['company'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Scattered Kinetic Skill Badges (Varied Positions & Rotations) -->
        <div class="pointer-events-none absolute inset-0 hidden sm:block" aria-hidden="true">
            @foreach ($skillBadges as $bIdx => $badgeName)
                @php
                    $slot = $badgeSlots[$bIdx % count($badgeSlots)];
                    $isMoss = $bIdx % 3 === 1;
                    $isCyan = $bIdx % 3 === 2;
                @endphp
                <span class="kinetic-badge-chip absolute px-3 py-1 rounded-full text-[10px] md:text-[11px] font-bold uppercase tracking-[0.18em] backdrop-blur-xs border {{ $isMoss ? 'bg-[#607938]/25 border-[#607938]/60 text-[#EAE8DF]' : ($isCyan ? 'bg-[#5B91A3]/20 border-[#5B91A3]/55 text-[#EAE8DF]' : 'bg-[#EAE8DF]/10 border-[#EAE8DF]/25 text-[#EAE8DF]/90') }}"
                      style="top: {{ $slot['top'] }}; left: {{ $slot['left'] }}; --k-rot: {{ $slot['rot'] }}; --k-float-delay: {{ ($bIdx * 0.35) }}s;"
                      data-kinetic-delay="{{ $slot['delay'] }}">
                    {{ $badgeName }}
                </span>
            @endforeach
        </div>

        <!-- Center Monumental Staggered Kinetic Full Name -->
        <div class="relative z-10 w-full flex flex-col items-center justify-center text-center px-2">
            @foreach ($nameParts as $nIdx => $word)
                @php
                    $offsetClass = match ($nIdx % 3) {
                        0 => 'sm:-translate-x-10 md:-translate-x-16',
                        1 => 'sm:translate-x-10 md:translate-x-20',
                        default => 'sm:-translate-x-4 md:-translate-x-6',
                    };
                    $colorClass = ($nIdx === 1) ? 'text-[#5B91A3]' : 'text-[#EAE8DF]';
                @endphp
                <div class="overflow-hidden py-0.5 {{ $offsetClass }}">
                    <span class="kinetic-reveal-line display-compressed block text-[17vw] sm:text-[12vw] lg:text-[9.5vw] leading-[0.86] tracking-[-0.02em] {{ $colorClass }}"
                          data-kinetic-delay="{{ 120 + ($nIdx * 190) }}">
                        {{ $word }}
                    </span>
                </div>
            @endforeach

            <!-- Mobile-friendly Role + Work + Badges Strip -->
            <div class="mt-4 flex flex-col items-center gap-2 max-w-xl">
                <div class="overflow-hidden">
                    <p class="kinetic-reveal-line editorial-serif text-xl sm:text-2xl md:text-3xl text-[#EAE8DF]/90" data-kinetic-delay="760">
                        {{ $roleTitle }}
                    </p>
                </div>

                @if (!empty($workPositions[0]))
                    <div class="overflow-hidden md:hidden">
                        <p class="kinetic-reveal-line text-[11px] font-bold uppercase tracking-[0.2em] text-[#5B91A3]" data-kinetic-delay="900">
                            {{ $workPositions[0]['position'] }} &mdash; {{ $workPositions[0]['company'] }}
                        </p>
                    </div>
                @endif

                <div class="flex sm:hidden flex-wrap items-center justify-center gap-1.5 mt-1">
                    @foreach (array_slice($skillBadges, 0, 5) as $mIdx => $mBadge)
                        <span class="kinetic-badge-chip px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-[0.16em] bg-[#EAE8DF]/10 border border-[#EAE8DF]/20 text-[#EAE8DF]"
                              style="--k-rot: 0deg;"
                              data-kinetic-delay="{{ 920 + ($mIdx * 80) }}">
                            {{ $mBadge }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Progress Bar -> Morphs into Interactive [ ENTER MONOGRAPH ↵ ] Button -->
    <div class="relative z-20 w-full max-w-[1500px] mx-auto">
        <!-- Progress Phase -->
        <div id="preloader-progress-wrap" class="space-y-3 transition-all duration-300">
            <div class="w-full h-[2px] bg-white/15 overflow-hidden">
                <div id="preloader-progress-bar" class="h-full bg-[#5B91A3] transition-all duration-75 ease-out" style="width: 0%;"></div>
            </div>

            <div class="flex items-center justify-between text-[11px] uppercase tracking-[0.2em] text-[#EAE8DF]/80">
                <span id="preloader-status-text">COMPOSING KINETIC ARCHIVE</span>
                <span class="hidden sm:inline-block opacity-60">AMBIENT AUDIO READY</span>
                <span id="preloader-counter" class="display-compressed text-2xl sm:text-3xl text-[#5B91A3] tabular-nums">0%</span>
            </div>
        </div>

        <!-- Interactive Enter Phase (Revealed at 100% so Audio Plays Guaranteed on Click/Enter) -->
        <div id="preloader-enter-wrap" class="hidden flex-col items-center justify-center gap-2.5 py-1">
            <button type="button"
                    id="preloader-enter-btn"
                    class="kinetic-enter-btn inline-flex items-center gap-3 px-7 sm:px-9 py-3.5 rounded-full bg-[#EAE8DF] hover:bg-[#5B91A3] text-[#131B2B] hover:text-white border border-[#EAE8DF] font-bold text-xs sm:text-sm uppercase tracking-[0.22em] shadow-xl cursor-pointer">
                <span>ENTER MONOGRAPH</span>
                <span class="text-base leading-none">&crarr;</span>
            </button>
            <span class="text-[10px] uppercase tracking-[0.22em] text-[#EAE8DF]/55">
                CLICK OR PRESS ENTER &bull; WITH AMBIENT SOUND
            </span>
        </div>
    </div>
</div>

<script>
    (function() {
        const preloader = document.getElementById('preloader');
        if (!preloader) return;

        const progressWrap = document.getElementById('preloader-progress-wrap');
        const progressBar = document.getElementById('preloader-progress-bar');
        const counter = document.getElementById('preloader-counter');
        const statusText = document.getElementById('preloader-status-text');
        const enterWrap = document.getElementById('preloader-enter-wrap');
        const enterBtn = document.getElementById('preloader-enter-btn');
        const kineticStage = document.getElementById('kinetic-stage');

        let isReadyToEnter = false;
        let dismissed = false;

        // 1. Trigger staggered kinetic typography entrances
        const kineticEls = preloader.querySelectorAll('[data-kinetic-delay]');
        kineticEls.forEach(function(el) {
            const delay = parseInt(el.getAttribute('data-kinetic-delay') || '0', 10);
            setTimeout(function() {
                el.classList.add('is-in');
            }, delay);
        });

        // Subtle interactive mouse parallax on the kinetic stage
        const onMouseMove = function(e) {
            if (dismissed || !kineticStage) return;
            const nx = (e.clientX / window.innerWidth - 0.5) * 14;
            const ny = (e.clientY / window.innerHeight - 0.5) * 10;
            kineticStage.style.transform = 'translate3d(' + (-nx).toFixed(1) + 'px, ' + (-ny).toFixed(1) + 'px, 0)';
        };
        window.addEventListener('mousemove', onMouseMove, { passive: true });

        function dismissPreloader(withAudioGesture) {
            if (dismissed) return;
            dismissed = true;
            window.removeEventListener('mousemove', onMouseMove);
            window.removeEventListener('keydown', onKeyDown);

            if (progressBar) progressBar.style.width = '100%';
            if (counter) counter.textContent = '100%';
            if (statusText) statusText.textContent = 'READY';

            // Fire synchronous enter event inside user gesture so ambient audio plays immediately!
            if (withAudioGesture) {
                window.dispatchEvent(new CustomEvent('editorial:enter'));
            }

            document.body.classList.remove('preloader-active');
            document.body.classList.add('page-loaded');

            window.dispatchEvent(new CustomEvent('portfolio:preloader:done'));
            if (window.PortfolioApp && typeof window.PortfolioApp.playHeroEntrance === 'function') {
                window.PortfolioApp.playHeroEntrance();
            }

            preloader.classList.add('preloader-curtain-up');

            setTimeout(function() {
                preloader.style.display = 'none';
                if (preloader.parentNode) preloader.parentNode.removeChild(preloader);
            }, 1150);
        }

        function revealEnterButton() {
            if (isReadyToEnter || dismissed) return;
            isReadyToEnter = true;

            if (progressWrap) {
                progressWrap.style.opacity = '0';
                progressWrap.style.transform = 'translateY(-6px)';
                setTimeout(function() {
                    progressWrap.classList.add('hidden');
                    if (enterWrap) {
                        enterWrap.classList.remove('hidden');
                        enterWrap.classList.add('flex');
                        requestAnimationFrame(function() {
                            if (enterBtn) enterBtn.classList.add('is-visible');
                        });
                    }
                }, 260);
            }
        }

        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            dismissPreloader(false);
            return;
        }

        if (enterBtn) {
            enterBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                dismissPreloader(true);
            });
        }

        function onKeyDown(e) {
            if (e.key === 'Escape') {
                dismissPreloader(true);
            } else if ((e.key === 'Enter' || e.key === ' ') && isReadyToEnter) {
                e.preventDefault();
                dismissPreloader(true);
            }
        }
        window.addEventListener('keydown', onKeyDown);

        // Smooth 2.1s kinetic choreography progress -> reveals ENTER MONOGRAPH button
        const duration = 2100;
        const startTime = performance.now();

        function tick(now) {
            if (dismissed) return;
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const ease = 1 - Math.pow(1 - progress, 3);
            const currentPercent = Math.min(Math.round(ease * 100), 100);

            if (progressBar) progressBar.style.width = currentPercent + '%';
            if (counter) counter.textContent = currentPercent + '%';

            if (currentPercent > 30 && currentPercent < 70) {
                if (statusText) statusText.textContent = 'ARRANGING TYPOGRAPHY & BADGES';
            } else if (currentPercent >= 70 && currentPercent < 100) {
                if (statusText) statusText.textContent = 'PREPARING AMBIENT SOUNDSTAGE';
            }

            if (progress < 1) {
                requestAnimationFrame(tick);
            } else {
                if (statusText) statusText.textContent = 'READY TO ENTER';
                setTimeout(revealEnterButton, 220);
            }
        }

        requestAnimationFrame(tick);
    })();
</script>
