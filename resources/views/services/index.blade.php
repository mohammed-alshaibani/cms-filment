<x-layouts.app>
    <x-slot:title>الخدمات | أتحاد الرائدة</x-slot>

    <x-page-hero 
        eyebrow="الخدمات"
        title="خدمات استشارية تصنع الفارق"
        description="نقدم مجموعة متكاملة من الخدمات المخصصة لدعم أعمالك."
        :breadcrumbs="[
            ['label' => 'الرئيسية', 'href' => '/'],
            ['label' => 'الخدمات']
        ]"
    />

    <section class="bg-white py-16 md:py-20">
        <div class="mx-auto max-w-7xl container-px">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($services as $service)
                    <a href="{{ route('services.show', $service->slug) }}" class="group relative flex flex-col overflow-hidden rounded-xl border border-[var(--brand-navy-700)] bg-white transition hover:shadow-premium-lg">
                        <div class="p-6">
                            <h3 class="font-display text-xl font-bold text-[var(--brand-navy)] group-hover:text-[var(--brand-gold)] transition">
                                {{ $service->title }}
                            </h3>
                            <p class="mt-3 text-[var(--brand-gray)] line-clamp-3">
                                {{ $service->excerpt ?? 'اضغط لقراءة التفاصيل' }}
                            </p>
                            <span class="mt-4 inline-block font-semibold text-[var(--brand-gold)]">اقرأ المزيد &larr;</span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <h3 class="text-xl font-medium text-[var(--brand-navy)]">لا توجد خدمات حالياً</h3>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.app>
