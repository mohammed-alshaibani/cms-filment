@props(['title' => 'لنصمّم معاً خارطة طريق أعمالك للعام القادم'])

<section id="contact" class="relative overflow-hidden py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- Main Wrapper with Gold Background -->
        <div class="relative overflow-hidden rounded-[3rem] bg-[var(--brand-gold)] p-8 md:p-16 lg:p-20 shadow-2xl">
            <!-- Abstract background shapes -->
            <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/3 w-[500px] h-[500px] bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/3 w-[400px] h-[400px] bg-black/5 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 text-center mb-16">
                <h2 class="font-display text-4xl font-black text-white md:text-5xl lg:text-6xl leading-[1.1]">
                    {{ $title }}
                </h2>
                <p class="mx-auto mt-6 max-w-2xl text-lg md:text-xl font-medium text-white/80">
                    اختر المسار الذي يناسبك اليوم وابدأ رحلة التحول مع خبراء إتحاد الريادة
                </p>
            </div>

            <div class="relative z-10 grid grid-cols-1 gap-8 md:grid-cols-2">
                <!-- Card 1: Request Quote -->
                <div class="group flex flex-col rounded-[2rem] bg-[#172946] p-10 shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-[var(--brand-gold)]/20">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--brand-gold)]/10 text-[var(--brand-gold)] mb-8 group-hover:bg-[var(--brand-gold)] group-hover:text-[var(--brand-navy)] transition-colors duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                    </div>
                    <h3 class="font-display text-2xl font-black text-white mb-6">طلب عرض سعر</h3>
                    <ul class="flex flex-col gap-4 mb-10">
                        @foreach([
                            "عرض مفصل بدون تعقيد",
                            "خيار لتنفيذ المشروع ضمن الميزانية",
                            "تحديد نطاق العمل بدقة والتكلفة المبدئية"
                        ] as $item)
                        <li class="flex items-center gap-3 text-[#b7b7b8]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[var(--brand-gold)] shrink-0 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                            <span class="font-medium text-base">{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('contact') }}" class="mt-auto flex h-14 items-center justify-center gap-2 bg-[var(--brand-gold)] text-[var(--brand-navy)] font-black text-lg rounded-2xl hover:bg-white transition-all duration-300 w-full px-8">
                        اطلب عرض السعر
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                    </a>
                </div>
                
                <!-- Card 2: Free Inspection -->
                <div class="group flex flex-col rounded-[2rem] bg-[var(--brand-navy)] p-10 shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-white/5">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--brand-gold)]/10 text-[var(--brand-gold)] mb-8 group-hover:bg-[var(--brand-gold)] group-hover:text-[var(--brand-navy)] transition-colors duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>
                    </div>
                    <h3 class="font-display text-2xl font-black text-white mb-6">استشارة وحجز معاينة مجانية</h3>
                    <ul class="flex flex-col gap-4 mb-10">
                        @foreach([
                            "تتم خلال 24 - 48 ساعة",
                            "بدون التزام - فقط لفهم احتياجك بشكل صحيح",
                            "زيارة من فريق العمل لفهم وتحديد المشاكل",
                            "اقتراح الحلول والخطط المالية المتوقعة"
                        ] as $item)
                        <li class="flex items-center gap-3 text-[#b7b7b8]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[var(--brand-gold)] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                            <span class="font-medium text-base">{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('contact') }}" class="mt-auto flex h-14 items-center justify-center gap-2 bg-[var(--brand-gold)] text-[var(--brand-navy)] font-black text-lg rounded-2xl hover:bg-white transition-all duration-300 w-full px-8">
                        احجز استشارتك المجانية
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
