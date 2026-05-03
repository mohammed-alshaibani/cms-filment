<section class="relative overflow-hidden bg-white dark:bg-[var(--brand-navy-900)] py-24 text-foreground md:py-32" x-data="{ swiper: null }" x-init="
    swiper = new Swiper($refs.slider, {
        slidesPerView: 'auto',
        spaceBetween: 32,
        grabCursor: true,
        navigation: {
            nextEl: $refs.nextBtn,
            prevEl: $refs.prevBtn,
        }
    })
">
    <!-- Background Grids -->
    <div aria-hidden="true" class="absolute inset-0 opacity-[0.03]" style="background-image: linear-gradient(to right, #172946 1px, transparent 1px), linear-gradient(to bottom, #172946 1px, transparent 1px); background-size: 64px 64px;"></div>

    <div class="relative mx-auto max-w-7xl container-px mb-16">
        <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
            <div class="max-w-3xl" data-aos="fade-up">
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-[var(--brand-gold)]">منهجية العمل</p>
                <h2 class="mt-4 font-display text-4xl font-extrabold text-balance text-[var(--brand-navy)] dark:text-white md:text-5xl">
                    إطار عمل موثق في أربع مراحل
                </h2>
                <p class="mt-6 text-xl font-normal text-[#b7b7b8] leading-relaxed">
                    نعتمد منهجية مستوحاة من أفضل الممارسات الدولية، مصمّمة خصيصاً لضمان تسليم مشاريعك بأعلى جودة وأقل مخاطر ممكنة.
                </p>
            </div>

            <div class="flex items-center gap-4" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-center gap-2">
                    <button x-ref="nextBtn" class="flex h-12 w-12 items-center justify-center rounded-full border border-[#e3e3e0] dark:border-[var(--brand-navy-700)] bg-background text-[var(--brand-navy)] dark:text-white hover:bg-[var(--brand-gold)] hover:text-white hover:border-[var(--brand-gold)] transition-all duration-300">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                    </button>
                    <button x-ref="prevBtn" class="flex h-12 w-12 items-center justify-center rounded-full border border-[#e3e3e0] dark:border-[var(--brand-navy-700)] bg-background text-[var(--brand-navy)] dark:text-white hover:bg-[var(--brand-gold)] hover:text-white hover:border-[var(--brand-gold)] transition-all duration-300">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="relative px-4 md:px-8 swiper" x-ref="slider" dir="rtl" data-aos="fade-up" data-aos-delay="200">
        <div class="swiper-wrapper pb-12 pt-4">
            @php
                $locale = app()->getLocale();
                $displaySteps = isset($steps) && $steps->count() ? $steps : collect([]);
            @endphp

            @foreach($displaySteps as $step)
                <div class="swiper-slide w-[300px] md:w-[400px]">
                    <div class="group relative h-full rounded-3xl border border-[var(--brand-navy)]/10 dark:border-white/10 bg-gray-50 dark:bg-[var(--brand-navy)]/50 p-8 md:p-10 transition-all duration-500 hover:border-[var(--brand-gold)] hover:bg-gray-100 dark:hover:bg-white/[0.07] backdrop-blur-md">
                        <div class="absolute -inset-px rounded-3xl bg-gradient-to-br from-[var(--brand-gold)]/20 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between">
                                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--brand-gold)]/10 text-[var(--brand-gold)] transition-all duration-500 group-hover:scale-110 group-hover:bg-[var(--brand-gold)] group-hover:text-white shadow-lg">
                                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                </div>
                                <span class="font-display text-4xl font-black text-[var(--brand-navy)]/10 dark:text-white/10 transition-colors duration-500 group-hover:text-[var(--brand-gold)]/20">
                                    0{{ $step->step_number }}
                                </span>
                            </div>
                            <h3 class="mt-10 font-display text-2xl font-bold text-[var(--brand-navy)] dark:text-white">
                                {{ $step->getTranslation('title', $locale) }}
                            </h3>
                            <p class="mt-5 whitespace-normal text-base font-normal leading-relaxed text-[#b7b7b8] group-hover:text-[var(--brand-navy)] dark:group-hover:text-white/80 transition-colors duration-300">
                                {{ $step->getTranslation('description', $locale) }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
