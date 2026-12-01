<!-- Editorial Modernist Print Preloader (Cerulean + Canary Yellow + Vermilion) -->
<div id="preloader"
     class="fixed inset-0 z-[99999] bg-[#131B2B] text-[#EAE8DF] flex flex-col justify-between p-6 sm:p-10 md:p-14 overflow-hidden select-none cursor-pointer"
     aria-label="Loading screen"
     title="Klik di mana saja atau tekan ESC untuk langsung masuk">

    <!-- Top Metadata Bar -->
    <div class="relative z-10 flex items-center justify-between w-full max-w-[1500px] mx-auto text-xs uppercase tracking-[0.2em]">
        <span class="editorial-serif text-lg sm:text-xl normal-case tracking-normal text-[#5B91A3]">
            {{ date('F Y') }}
        </span>
        <span class="font-semibold text-[#EAE8DF]/80">
            PORTFOLIO MONOGRAPH
        </span>
    </div>

    <!-- Center Monumental Compressed Display Stack -->
    <div class="relative z-10 w-full max-w-[1500px] mx-auto my-auto text-center space-y-2">
        <div class="overflow-hidden">
            <span class="display-compressed block text-[18vw] sm:text-[14vw] lg:text-[12vw] text-[#5B91A3]">
                {{ strtoupper(explode(' ', $user->name ?? 'THORIQ')[0]) }}
            </span>
        </div>
        <div class="overflow-hidden">
            <span class="editorial-serif block text-2xl sm:text-4xl text-[#EAE8DF]/90">
                {{ $user->title ?? 'Fullstack Web Developer & Designer' }}
            </span>
        </div>
    </div>

    <!-- Bottom Progress Bar & Counter -->
    <div class="relative z-10 w-full max-w-[1500px] mx-auto space-y-3">
        <div class="w-full h-[2px] bg-white/20 overflow-hidden">
            <div id="preloader-progress-bar" class="h-full bg-[#5B91A3] transition-all duration-75 ease-out" style="width: 0%;"></div>
        </div>

        <div class="flex items-center justify-between text-[11px] uppercase tracking-[0.2em] text-[#EAE8DF]/80">
            <span id="preloader-status-text">PREPARING ARCHIVE</span>
            <span class="hidden sm:inline-block opacity-65">CLICK OR PRESS ESC TO ENTER</span>
            <span id="preloader-counter" class="display-compressed text-2xl sm:text-3xl text-[#5B91A3] tabular-nums">0%</span>
        </div>
    </div>
</div>

<script>
    (function() {
        const preloader = document.getElementById('preloader');
        if (!preloader) return;

        const progressBar = document.getElementById('preloader-progress-bar');
        const counter = document.getElementById('preloader-counter');
        const statusText = document.getElementById('preloader-status-text');
        let dismissed = false;

        function dismissPreloader() {
            if (dismissed) return;
            dismissed = true;

            if (progressBar) progressBar.style.width = '100%';
            if (counter) counter.textContent = '100%';
            if (statusText) statusText.textContent = 'READY';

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

        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            dismissPreloader();
            return;
        }

        preloader.addEventListener('click', dismissPreloader);
        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') dismissPreloader();
        });

        const duration = 1700;
        const startTime = performance.now();

        function tick(now) {
            if (dismissed) return;
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const ease = 1 - Math.pow(1 - progress, 3);
            const currentPercent = Math.min(Math.round(ease * 100), 100);

            if (progressBar) progressBar.style.width = currentPercent + '%';
            if (counter) counter.textContent = currentPercent + '%';

            if (currentPercent > 35 && currentPercent < 75) {
                if (statusText) statusText.textContent = 'LOADING MONOGRAPH';
            } else if (currentPercent >= 75 && currentPercent < 100) {
                if (statusText) statusText.textContent = 'FINALIZING STAGE';
            }

            if (progress < 1) {
                requestAnimationFrame(tick);
            } else {
                if (statusText) statusText.textContent = 'READY';
                setTimeout(dismissPreloader, 240);
            }
        }

        requestAnimationFrame(tick);
        setTimeout(dismissPreloader, 3600);
    })();
</script>
