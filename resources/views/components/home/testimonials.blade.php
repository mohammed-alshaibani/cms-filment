<section id="testimonials" class="relative overflow-hidden bg-gray-50 dark:bg-[var(--brand-navy)] py-24 md:py-32" x-data="{ swiper: null }" x-init="
    swiper = new Swiper($refs.slider, {
        slidesPerView: 'auto',
        spaceBetween: 24,
        grabCursor: true,
        loop: true,
        navigation: {
            nextEl: $refs.nextBtn,
            prevEl: $refs.prevBtn,
        }
    })
">
    <div class="mx-auto max-w-7xl container-px">
        <div class="grid grid-cols-1 gap-16 lg:grid-cols-12">
            <div class="lg:col-span-5 flex flex-col justify-center" data-aos="fade-left">
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-[var(--brand-gold)]">
                    آراء العملاء
                </p>
                <h2 class="mt-4 font-display text-4xl font-extrabold leading-tight text-[var(--brand-navy)] dark:text-white md:text-5xl">
                    ما يقوله شركاؤنا عن تعاملهم مع اتحاد الرائدة
                </h2>
                <p class="mt-6 text-lg text-[#b7b7b8] leading-relaxed">
                    نفخر بخدمة أكثر من 350 عميلاً في مختلف القطاعات. نجاحنا يُقاس برضاكم واستدامة مرافقكم.
                </p>

                <div class="mt-10 flex items-center gap-4">
                    <button x-ref="nextBtn" class="flex h-12 w-12 items-center justify-center rounded-full border border-[#e3e3e0] dark:border-[var(--brand-navy-700)] bg-white dark:bg-[var(--brand-navy-900)] text-[var(--brand-navy)] dark:text-white hover:bg-[var(--brand-gold)] hover:text-white hover:border-[var(--brand-gold)] transition-all duration-300">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                    </button>
                    <button x-ref="prevBtn" class="flex h-12 w-12 items-center justify-center rounded-full border border-[#e3e3e0] dark:border-[var(--brand-navy-700)] bg-white dark:bg-[var(--brand-navy-900)] text-[var(--brand-navy)] dark:text-white hover:bg-[var(--brand-gold)] hover:text-white hover:border-[var(--brand-gold)] transition-all duration-300">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                    </button>
                </div>
            </div>

            <div class="relative lg:col-span-7" data-aos="fade-right" data-aos-delay="100">
                <div class="swiper" x-ref="slider" dir="rtl">
                    <div class="swiper-wrapper pl-4 pb-8">
                        @php
                            $locale = app()->getLocale();
                            $displayTestimonials = isset($testimonials) && $testimonials->count() ? $testimonials : collect([]);
                        @endphp

                        @foreach($displayTestimonials as $item)
                            <div class="swiper-slide w-[320px] md:w-[450px]">
                                <div class="relative h-full rounded-3xl border border-[#e3e3e0] dark:border-[var(--brand-navy-700)] bg-white dark:bg-[var(--brand-navy-900)] p-10 md:p-14 shadow-premium transition-all duration-500">
                                    <svg class="absolute -top-6 left-12 h-16 w-16 text-[var(--brand-gold)]/10 fill-[var(--brand-gold)]/10" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                                    
                                    <div class="flex items-center gap-1.5 mb-8">
                                        @for($i=0; $i<$item->stars; $i++)
                                            <svg class="h-5 w-5 text-[var(--brand-gold)] fill-[var(--brand-gold)]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/></svg>
                                        @endfor
                                    </div>
                                    <p class="font-display text-2xl font-bold leading-relaxed text-[var(--brand-navy)] dark:text-white md:text-3xl md:leading-[1.4]">
                                        "{{ $item->getTranslation('quote', $locale) }}"
                                    </p>
                                    <div class="mt-12 flex items-center gap-5 border-t border-[#e3e3e0] dark:border-[var(--brand-navy-700)] pt-10">
                                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--brand-gold)] text-white font-display text-lg font-black shadow-lg">
                                            {{ $item->author_initials }}
                                        </div>
                                        <div>
                                            <p class="font-display text-xl font-black text-[var(--brand-navy)] dark:text-white">
                                                {{ $item->getTranslation('author_name', $locale) }}
                                            </p>
                                            <p class="text-base font-medium text-[var(--brand-gold)]">
                                                {{ $item->getTranslation('role', $locale) }} — {{ $item->getTranslation('company', $locale) }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Background Accent -->
                <div class="absolute -z-10 -bottom-6 -left-6 h-full w-full rounded-3xl border border-[var(--brand-gold)]/20 bg-[var(--brand-gold)]/5"></div>
            </div>
        </div>
    </div>
</section>
