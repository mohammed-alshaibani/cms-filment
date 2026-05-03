<section id="faq" class="bg-background py-20 md:py-28">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-12 container-px lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-5">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--brand-gold)]">
                الأسئلة الشائعة
            </p>
            <h2 class="mt-2 font-display text-3xl font-bold leading-tight text-balance text-[var(--brand-navy)] dark:text-white md:text-4xl">
                إجابات واضحة لأهم ما يخطر ببال فرق أعمالك
            </h2>
            <p class="mt-4 text-base text-[#706f6c] dark:text-[#A1A09A] md:text-base">
                إن لم تجد إجابتك هنا، فريق العناية بالعملاء جاهز للرد على أي استفسار خلال ساعات العمل.
            </p>

            <div class="mt-8 flex flex-col gap-3">
                <a href="/faq" class="inline-flex h-12 items-center justify-center rounded-md bg-[var(--brand-navy-700)] text-white hover:bg-[var(--brand-navy-900)] transition-all font-semibold px-6">
                    جميع الأسئلة الشائعة
                    <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </a>
                <a href="/contact" class="inline-flex h-12 items-center justify-center rounded-md bg-[var(--brand-gold)] text-white hover:bg-[#a88648] transition-all font-semibold px-6">
                    <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                    اسأل فريق الدعم
                </a>
            </div>
        </div>

        <div class="lg:col-span-7" x-data="{ activeAccordion: 0 }">
            <div class="space-y-3">
                @php
                    $faqs = [
                        ['q' => 'كيف أبدأ بشراكة مع أتحاد الرائدة؟', 'a' => 'ابدأ بتعبئة نموذج طلب عرض السعر في دقيقتين، وسيتواصل معك مدير حساب خلال 24 ساعة لجدولة جلسة استكشافية مجانية.'],
                        ['q' => 'ما هي القطاعات التي تغطّيها خبرتكم؟', 'a' => 'نخدم 14 قطاعاً رئيسياً تشمل: المالية، الطاقة، العقارات، اللوجستيات، التقنية، الرعاية الصحية.'],
                        ['q' => 'هل تعملون مع شركات خارج المملكة العربية السعودية؟', 'a' => 'نعم. لدينا مكاتب في الرياض، جدة، ودبي، ونخدم عملاء في 9 دول بالمنطقة.'],
                        ['q' => 'ما هي نماذج التسعير المتاحة؟', 'a' => 'نقدّم ثلاثة نماذج: مشروع ثابت السعر، احتجاز شهري (Retainer)، ونموذج مبني على النتائج.'],
                    ];
                @endphp

                @foreach($faqs as $idx => $faq)
                    <div class="rounded-2xl border border-[#e3e3e0] dark:border-[var(--brand-navy-700)] bg-white dark:bg-[var(--brand-navy-900)] px-5 transition-colors"
                         :class="activeAccordion === {{ $idx }} ? 'border-[var(--brand-gold)]/40 bg-[#fdfdfc] dark:bg-[var(--brand-navy-900)]' : ''">
                        <button @click="activeAccordion = activeAccordion === {{ $idx }} ? null : {{ $idx }}" 
                                class="flex w-full items-center justify-between py-5 text-right font-display text-base font-semibold text-[var(--brand-navy)] dark:text-white">
                            {{ $faq['q'] }}
                            <svg class="h-4 w-4 shrink-0 transition-transform duration-200" 
                                 :class="activeAccordion === {{ $idx }} ? 'rotate-180' : ''" 
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="activeAccordion === {{ $idx }}" x-collapse x-cloak>
                            <div class="pb-5 text-sm leading-relaxed text-[#706f6c] dark:text-[#A1A09A]">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
