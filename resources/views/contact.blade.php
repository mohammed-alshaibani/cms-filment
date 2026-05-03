<x-layouts.app>
    <x-slot:title>اتصل بنا | أتحاد الرائدة</x-slot>

    <x-page-hero 
        eyebrow="تواصل معنا"
        title="نحن هنا لدعم نمو أعمالك"
        description="فريقنا مستعد للإجابة على استفساراتك وتقديم الاستشارات المناسبة لشركتك."
        :breadcrumbs="[
            ['label' => 'الرئيسية', 'href' => '/'],
            ['label' => 'اتصل بنا']
        ]"
    />

    <section class="bg-white py-16 md:py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-12 container-px lg:grid-cols-2">
    <section class="bg-white py-16 md:py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-12 container-px lg:grid-cols-2">
            @php
                $settings = app(\App\Settings\SiteSettings::class);
            @endphp
            <div>
                <h2 class="font-display text-3xl font-bold text-[var(--brand-navy)]">معلومات التواصل</h2>
                <div class="mt-8 space-y-6 text-[var(--brand-gray)]">
                    <p class="flex items-center gap-3">
                        <span class="font-bold text-[var(--brand-navy)]">البريد الإلكتروني:</span>
                        <a href="mailto:{{ $settings->site_email }}" class="hover:text-[var(--brand-gold)]">{{ $settings->site_email }}</a>
                    </p>
                    <p class="flex items-center gap-3">
                        <span class="font-bold text-[var(--brand-navy)]">الهاتف:</span>
                        <a href="tel:{{ $settings->site_phone }}" class="hover:text-[var(--brand-gold)]" dir="ltr">{{ $settings->site_phone }}</a>
                    </p>
                    <p class="flex items-center gap-3">
                        <span class="font-bold text-[var(--brand-navy)]">العنوان:</span>
                        <span>{{ $settings->site_address }}</span>
                    </p>
                </div>
            </div>
            <div class="rounded-3xl border border-[var(--brand-navy-700)] bg-[var(--brand-gray-soft)] p-8 md:p-12 shadow-2xl">
                <livewire:contact-form />
            </div>
        </div>
    </section>
</x-layouts.app>
