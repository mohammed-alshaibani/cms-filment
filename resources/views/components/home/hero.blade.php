@php
    $settings = app(\App\Settings\SiteSettings::class);
    $locale = app()->getLocale();
@endphp
<section id="home" class="relative w-full h-[90vh] min-h-[600px] overflow-hidden grid items-center">
    <!-- Background Video -->
    <div class="absolute inset-0 z-0">
        @if($settings->hero_bg_image)
            <img src="{{ Storage::url($settings->hero_bg_image) }}" alt="Hero Background" class="object-cover w-full h-full">
        @else
            <video autoPlay loop muted playsInline class="object-cover w-full h-full">
                <source src="/videos/hero-background.mp4" type="video/mp4" />
                <img src="/images/hero-boardroom.jpg" alt="Hero Background" class="object-cover w-full h-full" onerror="this.src='https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80'">
            </video>
        @endif
    </div>

    <!-- Dark Overlay for Readability -->
    <div class="absolute inset-0 z-10 bg-[var(--brand-navy-900)]/60"></div>
    
    <!-- Grid Pattern Overlay -->
    <div class="absolute inset-0 z-[11] pointer-events-none opacity-30"
         style="background-image: linear-gradient(to right, rgba(255, 255, 255, 0.1) 1px, transparent 1px), linear-gradient(to bottom, rgba(255, 255, 255, 0.1) 1px, transparent 1px); background-size: 60px 60px;">
    </div>

    <!-- Hero Content -->
    <div class="relative z-20 w-full max-w-7xl mx-auto container-px grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <!-- Text Content Column -->
        <div class="lg:col-span-8 flex flex-col items-start text-right">
            <span class="mb-6 inline-block rounded-full bg-[var(--brand-gold)]/20 px-5 py-2 text-sm font-bold text-[var(--brand-gold)] border border-[var(--brand-gold)]/30 backdrop-blur-md">
                إدارة المرافق المتكاملة
            </span>
            <h1 class="font-display text-4xl font-extrabold leading-[1.3] text-white md:text-5xl lg:text-6xl drop-shadow-lg max-w-4xl mx-auto">
                {{ $settings->hero_title[$locale] ?? ($settings->hero_title['ar'] ?? 'نحن شريكك المسؤول عن تشغيل منشأتك بالكامل…') }}
            </h1>
            <p class="mt-6 text-lg leading-relaxed text-[{{ $settings->primary_font_color ?? '#b7b7b8' }}] md:text-xl lg:text-2xl drop-shadow-md max-w-2xl">
                {{ $settings->hero_subtitle[$locale] ?? ($settings->hero_subtitle['ar'] ?? 'إدارة المرافق بالكامل من جهة واحدة = كفاءة أعلى + تكلفة أقل + راحة بال') }}
            </p>

            <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 gap-4 w-full sm:w-auto">
                <a href="#contact" class="flex h-14 items-center justify-center rounded-md bg-[var(--brand-gold)] px-8 text-base font-bold text-white shadow-premium-lg hover:bg-[#a88648] transition-all">
                    طلب عرض سعر
                    <svg class="mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </a>
                <a href="#about" class="flex h-14 items-center justify-center rounded-md border border-white/20 bg-white/10 backdrop-blur-md hover:bg-white/20 px-8 text-base font-bold text-white transition-all">
                    اكتشف المزيد
                </a>
            </div>
        </div>
        
        <!-- Optional Right Column (Could be used for badges, stats, or left empty for breathing room) -->
        <div class="hidden lg:flex lg:col-span-4 justify-end">
             <!-- Empty space allows video to be seen clearly on the left (since RTL) -->
        </div>
    </div>
</section>
