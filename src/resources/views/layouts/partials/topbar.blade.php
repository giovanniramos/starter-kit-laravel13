<header class="sticky top-0 z-30 rn-glass-bar border-b">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 h-18 flex items-center justify-between gap-3">
        <!-- App Brand / Status Pill -->
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-white shadow-md"
                 style="background: var(--accent-gradient);">
                <span class="material-symbols-outlined text-[22px]">hub</span>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-base sm:text-lg font-bold tracking-tight text-[var(--text-primary)]">
                        {{ config('app.name', 'Integrador App') }}
                    </h1>
                    <span class="hidden md:inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider rn-btn-soft">
                        <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
                        REST v1
                    </span>
                </div>
                <p class="text-xs text-[var(--text-secondary)]">React Native Cold UI • Multi-Theme</p>
            </div>
        </div>

        <!-- Theme Switcher & Quick Action -->
        <div class="flex items-center gap-2.5">
            @include('layouts.partials.theme-switcher')

            @yield('topbar_actions')
        </div>
    </div>
</header>
