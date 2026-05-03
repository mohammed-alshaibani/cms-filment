<header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-50 w-full flex flex-col">
    <!-- Top Bar (Pre-Header) -->
    <div class="bg-[var(--brand-navy-900)] border-b border-white/5 py-1.5 hidden md:block">
        <div class="mx-auto flex max-w-7xl items-center justify-end container-px gap-6 text-xs font-medium text-white/60">
            <a href="#about" class="hover:text-white transition">من نحن</a>
            <a href="#support" class="hover:text-white transition">الدعم</a>
            <a href="#careers" class="hover:text-white transition">الوظائف</a>
        </div>
    </div>

    <!-- Main Header -->
    <div class="w-full border-b border-white/10 bg-[var(--brand-navy)]/95 backdrop-blur supports-[backdrop-filter]:bg-[var(--brand-navy)]/80">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between container-px">
            @php
                $settings = app(\App\Settings\SiteSettings::class);
            @endphp
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                @if($settings->logo)
                    <img src="{{ asset('storage/'.$settings->logo) }}" alt="{{ $settings->site_name }}" class="h-14 w-auto brightness-0 invert" />
                @else
                    <span class="font-display text-2xl font-black text-white">{{ $settings->site_name }}</span>
                @endif
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex gap-8 items-center text-[15px] font-medium text-white/80">
                <a href="{{ route('home') }}" class="hover:text-white transition">{{ __('الرئيسية') }}</a>
                <a href="{{ route('home') }}#about" class="hover:text-white transition">{{ __('من نحن') }}</a>
                <a href="{{ route('home') }}#partners" class="hover:text-white transition">{{ __('شركائنا') }}</a>
                <a href="{{ route('home') }}#services" class="hover:text-white transition">{{ __('خدماتنا') }}</a>
                <a href="{{ route('portfolio.index') }}" class="hover:text-white transition">{{ __('مشاريعنا') }}</a>
                <a href="{{ route('contact') }}" class="hover:text-white transition">{{ __('تواصل بنا') }}</a>
            </nav>

            <!-- CTA & Cart (Desktop) -->
            <div class="hidden lg:flex items-center gap-4">
                @if(app()->getLocale() == 'ar')
                    <a href="/lang/en" class="text-sm font-semibold text-white hover:text-[var(--brand-gold)] transition">English</a>
                @else
                    <a href="/lang/ar" class="text-sm font-semibold text-white hover:text-[var(--brand-gold)] transition">العربية</a>
                @endif
                <a href="/shop" class="rounded-md bg-[var(--brand-gold)] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#a88648] shadow-premium">
                    {{ __('متجرنا') }}
                </a>
            </div>

            <!-- Mobile Menu Toggle -->
            <button 
                @click="mobileMenuOpen = !mobileMenuOpen" 
                class="lg:hidden text-white focus:outline-none"
            >
                <svg x-show="!mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                <svg x-show="mobileMenuOpen" x-cloak xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <!-- Mobile Navigation Menu -->
        <div 
            x-show="mobileMenuOpen" 
            x-collapse 
            x-cloak
            @click.away="mobileMenuOpen = false"
            class="lg:hidden border-t border-white/10 bg-[var(--brand-navy)]"
        >
            <div class="space-y-1 px-4 pb-4 pt-2">
                <a @click="mobileMenuOpen = false" href="{{ route('home') }}" class="block rounded-md px-3 py-2 text-base font-medium text-white/80 hover:bg-white/5 hover:text-white">الرئيسية</a>
                <a @click="mobileMenuOpen = false" href="{{ route('home') }}#about" class="block rounded-md px-3 py-2 text-base font-medium text-white/80 hover:bg-white/5 hover:text-white">من نحن</a>
                <a @click="mobileMenuOpen = false" href="{{ route('home') }}#partners" class="block rounded-md px-3 py-2 text-base font-medium text-white/80 hover:bg-white/5 hover:text-white">شركائنا</a>
                <a @click="mobileMenuOpen = false" href="{{ route('home') }}#services" class="block rounded-md px-3 py-2 text-base font-medium text-white/80 hover:bg-white/5 hover:text-white">خدماتنا</a>
                <a @click="mobileMenuOpen = false" href="{{ route('portfolio.index') }}" class="block rounded-md px-3 py-2 text-base font-medium text-white/80 hover:bg-white/5 hover:text-white">مشاريعنا</a>
                <a @click="mobileMenuOpen = false" href="{{ route('contact') }}" class="block rounded-md px-3 py-2 text-base font-medium text-white/80 hover:bg-white/5 hover:text-white">تواصل بنا</a>
                <div class="pt-4 pb-2 border-t border-white/10 mt-2">
                    <a href="/shop" class="block w-full text-center rounded-md bg-[var(--brand-gold)] px-3 py-3 text-base font-bold text-white hover:bg-[#a88648]">
                        متجرنا
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
