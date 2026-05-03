<section id="about" class="relative bg-background py-24 md:py-32">
    <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-16 container-px lg:grid-cols-2">
        <div class="relative hidden lg:block">
            <div class="relative aspect-[4/5] overflow-hidden rounded-2xl">
                <img src="/images/consulting-meeting.jpg" alt="فريق استشاري" class="object-cover w-full h-full" onerror="this.src='https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&q=80'">
            </div>
        </div>

        <div class="flex flex-col justify-center">
            @php
                $settings = app(\App\Settings\SiteSettings::class);
                $locale = app()->getLocale();
            @endphp
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-[var(--brand-gold)]">
                من نحن
            </p>
            <h2 class="mt-4 font-display text-3xl font-bold leading-tight text-[var(--brand-navy)] dark:text-white md:text-4xl">
                {{ $settings->about_title[$locale] ?? 'نُحوّل تعقيدات الأعمال إلى فرص نمو واضحة' }}
            </h2>

            <div class="mt-6 border-r-4 border-[var(--brand-gold)] bg-[var(--brand-gold)]/5 p-4 py-3 italic text-[var(--brand-navy-700)] dark:text-white/90">
                <p class="text-lg font-bold leading-relaxed text-[var(--brand-gold)]">
                    نحن لا نقدم استشارات فقط، نحن شركاء في تحقيق نتائج قابلة للقياس.
                </p>
            </div>

            <p class="mt-6 text-base leading-relaxed text-[var(--brand-gray-soft)] dark:text-[#A1A09A]">
                {{ $settings->about_description[$locale] ?? 'شركة اتحاد الرائدة لإدارة المرافق هي شركة متخصصة في تقديم حلول متكاملة لإدارة وتشغيل وصيانة المرافق، تساعد الشركات والمؤسسات على تحقيق أعلى كفاءة تشغيلية مع تقليل التكاليف وضمان استمرارية العمل.' }}
            </p>

            <div class="mt-10 flex flex-col gap-4">
                @php
                    $highlights = $settings->about_highlights[$locale] ?? ($settings->about_highlights['ar'] ?? []);
                @endphp
                
                @foreach($highlights as $highlight)
                    <div class="flex items-center gap-3">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[var(--brand-gold)]/10 text-[var(--brand-gold)]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        <p class="text-base font-medium text-[var(--brand-navy)] dark:text-white">
                            {{ $highlight }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 flex items-center gap-4">
                <a href="/about" class="inline-flex h-12 items-center justify-center rounded-md bg-[var(--brand-gold)] px-6 text-base font-semibold text-white transition-all hover:bg-[#a88648]">
                    تعرّف على قصّتنا
                    <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </a>
            </div>
        </div>
    </div>
</section>
