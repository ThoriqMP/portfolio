<!-- Daddy Yankee Editorial 5-Slot Fixed Transparent Header + Full-Screen Vermilion Menu Overlay -->
<header id="main-header" data-contrast="light" class="fixed top-0 inset-x-0 z-[9992] px-5 sm:px-8 lg:px-12 py-5 sm:py-6 pointer-events-none">
    <div class="max-w-[1600px] mx-auto grid grid-cols-3 md:grid-cols-5 items-center text-[11px] sm:text-xs font-semibold uppercase tracking-[0.18em] pointer-events-auto">
        <!-- Slot 1 (Far Left): WORKS -->
        <div class="flex justify-start">
            <a href="{{ Route::is('home') ? '#projects' : route('home') . '#projects' }}" class="hover:opacity-65 transition-opacity">
                WORKS
            </a>
        </div>

        <!-- Slot 2 (Mid-Left): FOUNDATIONS (Desktop) -->
        <div class="hidden md:flex justify-center">
            <a href="{{ Route::is('home') ? '#about' : route('home') . '#about' }}" class="hover:opacity-65 transition-opacity">
                FOUNDATIONS
            </a>
        </div>

        <!-- Slot 3 (Dead Center): Sharp Geometric Monogram Emblem -->
        <div class="flex justify-center">
            <a href="{{ Route::is('home') ? '#hero' : route('home') }}" data-magnetic data-magnetic-strength="0.22" class="group inline-flex items-center justify-center w-9 h-9 border border-current/40 hover:border-current transition-colors" aria-label="THORIQ">
                <svg class="w-4.5 h-4.5 transition-transform duration-300 group-hover:scale-110" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M 4 6 L 28 6 L 26.5 11.5 L 18.5 11.5 L 18.5 27 L 13.5 27 L 13.5 11.5 L 5.5 11.5 Z" fill="currentColor"/>
                </svg>
            </a>
        </div>

        <!-- Slot 4 (Mid-Right): CHRONICLE (Desktop) -->
        <div class="hidden md:flex justify-center">
            <a href="{{ Route::is('home') ? '#experience' : route('home') . '#experience' }}" class="hover:opacity-65 transition-opacity">
                CHRONICLE
            </a>
        </div>

        <!-- Slot 5 (Far Right): MENU / CLOSE Toggle -->
        <div class="flex justify-end">
            <button id="editorial-menu-toggle" type="button" data-magnetic data-magnetic-strength="0.25" class="inline-flex items-center gap-2 uppercase tracking-[0.18em] font-semibold hover:opacity-65 transition-opacity cursor-pointer" aria-expanded="false" aria-controls="editorial-menu-overlay">
                <span id="editorial-menu-label">MENU</span>
            </button>
        </div>
    </div>
</header>

<!-- Full-Screen Vermilion Red (#607938) Editorial Menu Takeover -->
<div id="editorial-menu-overlay" aria-hidden="true">
    <div class="h-full w-full max-w-[1600px] mx-auto px-6 sm:px-10 lg:px-16 pt-28 pb-12 flex flex-col justify-between overflow-y-auto">
        <!-- Asymmetric 3-Column Layout (Exact Yes Chef / Daddy Yankee Proportion) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-start my-auto">
            <!-- Left Column: Subtle Chapter Label -->
            <div class="lg:col-span-2 pt-2">
                <span class="editorial-serif text-xl sm:text-2xl text-[#EAE8DF]/80 block">
                    Chapters
                </span>
            </div>

            <!-- Center-Left Dominant Column: Monumental Stacked Compressed Chapters -->
            <nav class="lg:col-span-7 flex flex-col space-y-2 sm:space-y-3" aria-label="Editorial Chapters">
                <a href="{{ Route::is('home') ? '#about' : route('home') . '#about' }}" class="editorial-menu-link group inline-flex items-baseline gap-3 sm:gap-5 hover:text-[#5B91A3] transition-colors">
                    <span class="editorial-serif text-xl sm:text-3xl text-[#EAE8DF]/75 group-hover:text-[#5B91A3]">1.</span>
                    <span class="display-compressed text-6xl sm:text-8xl lg:text-[7.5rem] text-[#EAE8DF] group-hover:text-[#5B91A3] transition-colors">FOUNDATIONS</span>
                </a>

                <a href="{{ Route::is('home') ? '#experience' : route('home') . '#experience' }}" class="editorial-menu-link group inline-flex items-baseline gap-3 sm:gap-5 hover:text-[#5B91A3] transition-colors">
                    <span class="editorial-serif text-xl sm:text-3xl text-[#EAE8DF]/75 group-hover:text-[#5B91A3]">2.</span>
                    <span class="display-compressed text-6xl sm:text-8xl lg:text-[7.5rem] text-[#EAE8DF] group-hover:text-[#5B91A3] transition-colors">CHRONICLE</span>
                </a>

                <a href="{{ Route::is('home') ? '#projects' : route('home') . '#projects' }}" class="editorial-menu-link group inline-flex items-baseline gap-3 sm:gap-5 hover:text-[#5B91A3] transition-colors">
                    <span class="editorial-serif text-xl sm:text-3xl text-[#EAE8DF]/75 group-hover:text-[#5B91A3]">3.</span>
                    <span class="display-compressed text-6xl sm:text-8xl lg:text-[7.5rem] text-[#EAE8DF] group-hover:text-[#5B91A3] transition-colors">SELECTED WORK</span>
                </a>

                <a href="{{ Route::is('home') ? '#testimonials' : route('home') . '#testimonials' }}" class="editorial-menu-link group inline-flex items-baseline gap-3 sm:gap-5 hover:text-[#5B91A3] transition-colors">
                    <span class="editorial-serif text-xl sm:text-3xl text-[#EAE8DF]/75 group-hover:text-[#5B91A3]">4.</span>
                    <span class="display-compressed text-6xl sm:text-8xl lg:text-[7.5rem] text-[#EAE8DF] group-hover:text-[#5B91A3] transition-colors">VOICES</span>
                </a>
            </nav>

            <!-- Right Column: Secondary Stacked Compressed Links + Monochrome Icon Grid -->
            <div class="lg:col-span-3 flex flex-col justify-between space-y-10 lg:border-l lg:border-[#EAE8DF]/25 lg:pl-8 pt-2">
                <div class="flex flex-col space-y-2.5">
                    <a href="{{ Route::is('home') ? '#hero' : route('home') }}" class="editorial-menu-link display-compressed text-3xl sm:text-4xl text-[#EAE8DF] hover:text-[#5B91A3] transition-colors">HOME</a>
                    <a href="{{ Route::is('home') ? '#skills-marquee' : route('home') . '#skills-marquee' }}" class="editorial-menu-link display-compressed text-3xl sm:text-4xl text-[#EAE8DF] hover:text-[#5B91A3] transition-colors">TECH STACK</a>
                    <a href="{{ Route::is('home') ? '#activity' : route('home') . '#activity' }}" class="editorial-menu-link display-compressed text-3xl sm:text-4xl text-[#EAE8DF] hover:text-[#5B91A3] transition-colors">GITHUB ACTIVITY</a>
                    <a href="{{ Route::is('home') ? '#contact' : route('home') . '#contact' }}" class="editorial-menu-link display-compressed text-3xl sm:text-4xl text-[#5B91A3] hover:text-white transition-colors">LET'S TALK</a>
                </div>

                <!-- 2-Column Monochrome Social Icon Grid -->
                <div class="grid grid-cols-4 lg:grid-cols-2 gap-3 max-w-[140px] pt-4 border-t border-[#EAE8DF]/25">
                    @if (isset($user) && $user->socialLinks && $user->socialLinks->count() > 0)
                        @foreach ($user->socialLinks->take(4) as $social)
                            <a href="{{ $social->link }}" target="_blank" rel="noopener noreferrer" title="{{ $social->name }}" class="w-10 h-10 border border-[#EAE8DF]/40 text-[#EAE8DF] hover:bg-[#5B91A3] hover:text-[#607938] hover:border-[#5B91A3] flex items-center justify-center transition-colors">
                                @include('partials.social-icon', ['social' => $social])
                            </a>
                        @endforeach
                    @else
                        <a href="{{ $user->github_link ?? 'https://github.com' }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 border border-[#EAE8DF]/40 text-[#EAE8DF] hover:bg-[#5B91A3] hover:text-[#607938] flex items-center justify-center transition-colors" title="GitHub">
                            @include('partials.social-icon', ['type' => 'github'])
                        </a>
                        <a href="{{ $user->linkedin_link ?? 'https://linkedin.com' }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 border border-[#EAE8DF]/40 text-[#EAE8DF] hover:bg-[#5B91A3] hover:text-[#607938] flex items-center justify-center transition-colors" title="LinkedIn">
                            @include('partials.social-icon', ['type' => 'linkedin'])
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Bottom Overlay Metadata -->
        <div class="pt-8 border-t border-[#EAE8DF]/25 flex items-center justify-between text-xs uppercase tracking-[0.18em] text-[#EAE8DF]/80">
            <span class="editorial-serif text-base normal-case tracking-normal">{{ $user->name ?? 'Thoriq Muhammad Pasya' }}</span>
            <span>{{ date('Y') }} EDITION</span>
        </div>
    </div>
</div>
