<section id="services" class="bg-white dark:bg-[var(--brand-navy-900)] py-24 md:py-32 lg:py-40 overflow-hidden" x-data="{ swiper: null }" x-init="
    swiper = new Swiper($refs.slider, {
        slidesPerView: 'auto',
        spaceBetween: 24,
        grabCursor: true,
        navigation: {
            nextEl: $refs.nextBtn,
            prevEl: $refs.prevBtn,
        }
    })
">
    <div class="mx-auto max-w-7xl container-px">
        <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
            <div class="max-w-2xl" data-aos="fade-up">
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-[var(--brand-gold)]">
                    خدماتنا
                </p>
                <h2 class="mt-3 font-display text-3xl font-extrabold text-balance text-[var(--brand-navy)] dark:text-white md:text-4xl">
                    منظومة حلول متكاملة لكل مرحلة في رحلة أعمالك
                </h2>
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

        <div class="mt-16 swiper" x-ref="slider" dir="rtl" data-aos="fade-up" data-aos-delay="200">
            <div class="swiper-wrapper pb-8">
                @php
                    $locale = app()->getLocale();
                    $displayServices = isset($services) && $services->count()
                        ? $services
                        : collect([]);
                @endphp

                @foreach($displayServices as $idx => $service)
                    <div class="swiper-slide w-[300px] md:w-[350px]">
                        <a href="{{ route('services.index') }}" class="group relative flex h-full flex-col rounded-3xl border border-[#e3e3e0] dark:border-[var(--brand-navy-700)] bg-gray-50 dark:bg-[var(--brand-navy)] p-8 transition-all duration-500 hover:-translate-y-2 hover:border-[var(--brand-gold)]/50 hover:shadow-premium-xl md:p-10">
                            <div class="absolute inset-x-10 top-0 h-[2px] origin-right scale-x-0 bg-[var(--brand-gold)] transition-transform duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:scale-x-100"></div>
                            <div class="flex items-center justify-between">
                                <span class="flex h-14 w-14 items-center justify-center rounded-xl bg-[var(--brand-gold)]/10 text-[var(--brand-gold)] transition-colors duration-500 group-hover:bg-[var(--brand-gold)] group-hover:text-white">
                                    <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                </span>
                                <span class="font-display text-base font-bold tracking-wider text-[var(--brand-gray)] transition-colors duration-500 group-hover:text-[var(--brand-gold)]">0{{ $loop->iteration }}</span>
                            </div>
                            <h3 class="mt-8 font-display text-2xl font-bold text-[var(--brand-navy)] dark:text-white">
                                {{ $service->getTranslation('title', $locale) }}
                            </h3>
                            @php $tags = $service->getTranslation('tags', $locale) ?? []; @endphp
                            <div class="mt-8">
                                <ul class="flex flex-col gap-3">
                                    @foreach((array)$tags as $tag)
                                        <li class="flex items-center gap-3 text-sm font-medium text-[var(--brand-navy)] dark:text-[#b7b7b8]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[var(--brand-gold)]"></span>
                                            {{ $tag }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <span class="mt-auto pt-10 inline-flex items-center gap-2 text-base font-semibold text-[var(--brand-navy)] dark:text-white transition-all duration-300 group-hover:text-[var(--brand-gold)]">
                                اقرأ التفاصيل
                                <svg class="h-5 w-5 transition-transform duration-300 group-hover:-translate-x-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-16 flex justify-center" data-aos="fade-up" data-aos-delay="300">
            <a href="{{ route('services.index') }}" class="inline-flex h-12 items-center justify-center rounded-md bg-[var(--brand-gold)] px-8 text-base font-bold text-white transition hover:bg-[#a88648]">
                عرض جميع الخدمات
                <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </a>
        </div>
    </div>
</section>
