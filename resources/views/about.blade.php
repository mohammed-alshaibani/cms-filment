<x-layouts.app>
    <x-slot:title>من نحن | أتحاد الرائدة</x-slot>

    <x-page-hero 
        eyebrow="من نحن"
        title="17 عاماً من الشراكة الموثوقة مع رواد الأعمال"
        description="نبني جسوراً بين الطموح والتنفيذ، ونحوّل تعقيدات السوق إلى قرارات استراتيجية واضحة."
        :breadcrumbs="[
            ['label' => 'الرئيسية', 'href' => '/'],
            ['label' => 'من نحن']
        ]"
    />

    <!-- Vision & Mission -->
    <section class="bg-white py-16 md:py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 container-px lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <div class="relative aspect-[4/3] overflow-hidden rounded-2xl shadow-premium-lg bg-gray-200">
                    <img src="/images/team-collaboration.jpg" alt="فريق أتحاد الرائدة في جلسة عمل" class="object-cover w-full h-full" />
                </div>
            </div>
            <div class="lg:col-span-6">
                <p class="text-[12px] font-semibold uppercase tracking-[0.2em] text-[var(--brand-gold)]">
                    من نحن
                </p>
                <h2 class="mt-2 font-display text-3xl font-bold text-balance text-[var(--brand-navy)] md:text-4xl">
                    شركة اتحاد الرائدة لإدارة المرافق
                </h2>

                <div class="mt-8 space-y-6">
                    <p class="text-[16px] leading-relaxed text-gray-600">
                        شركة متخصصة في تقديم حلول متكاملة لإدارة وتشغيل وصيانة المرافق، تساعد الشركات والمؤسسات على تحقيق أعلى كفاءة تشغيلية مع تقليل التكاليف وضمان استمرارية العمل.
                    </p>
                    <p class="text-[16px] leading-relaxed text-gray-600">
                        تعمل الشركة كنقطة اتصال واحدة تدير جميع احتياجات المرافق، بدءًا من التشغيل والصيانة، مرورًا بالبنية التحتية التقنية، وصولًا إلى أنظمة الأمن والحلول الذكية، من خلال فريق متخصص ومعايير عالية من الجودة والسلامة.
                    </p>

                    <div class="rounded-2xl border border-[var(--brand-gold)]/20 bg-[var(--brand-gold)]/5 p-6 mt-8">
                        <div class="flex items-center gap-3 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[var(--brand-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            <h3 class="font-display text-lg font-bold text-[var(--brand-navy)]">
                                الفكرة الأساسية
                            </h3>
                        </div>
                        <p class="text-lg font-bold text-[var(--brand-gold)] leading-relaxed">
                            "إدارة المرافق بالكامل من جهة واحدة = كفاءة أعلى + تكلفة أقل + راحة بال"
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="bg-[var(--brand-navy)] py-14 text-white md:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-2 items-center gap-8 container-px md:grid-cols-4">
            <div class="text-center md:text-right">
                <p class="mt-3 font-display text-4xl font-extrabold text-white md:text-5xl">+350</p>
                <p class="mt-1 text-[13px] text-white/60">عميل مؤسسي</p>
            </div>
            <div class="text-center md:text-right">
                <p class="mt-3 font-display text-4xl font-extrabold text-white md:text-5xl">+1,200</p>
                <p class="mt-1 text-[13px] text-white/60">مشروع منجز</p>
            </div>
            <div class="text-center md:text-right">
                <p class="mt-3 font-display text-4xl font-extrabold text-white md:text-5xl">120</p>
                <p class="mt-1 text-[13px] text-white/60">خبير متخصّص</p>
            </div>
            <div class="text-center md:text-right">
                <p class="mt-3 font-display text-4xl font-extrabold text-white md:text-5xl">14</p>
                <p class="mt-1 text-[13px] text-white/60">قطاعاً نخدمه</p>
            </div>
        </div>
    </section>

</x-layouts.app>
