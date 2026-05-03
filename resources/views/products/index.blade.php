<x-layouts.app>
    <x-slot:title>المتجر | أتحاد الرائدة</x-slot>

    <x-page-hero 
        eyebrow="المنتجات"
        title="المتجر"
        description="تصفح أحدث المنتجات والخدمات المقدمة من أتحاد الرائدة"
        :breadcrumbs="[
            ['label' => 'الرئيسية', 'href' => '/'],
            ['label' => 'المتجر']
        ]"
    />

    <section class="bg-white py-16 md:py-20">
        <div class="mx-auto max-w-7xl container-px">
            
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse($products as $product)
                    <a href="{{ route('products.show', $product->slug) }}" class="group relative flex flex-col overflow-hidden rounded-xl border border-[var(--brand-navy-700)] bg-white transition hover:shadow-premium-lg">
                        <div class="relative aspect-square w-full overflow-hidden bg-[var(--brand-gray-soft)]">
                            <!-- Placeholder for Image -->
                            <div class="absolute inset-0 flex items-center justify-center text-[var(--brand-gray)]">
                                صورة المنتج
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <h3 class="font-display text-lg font-bold text-[var(--brand-navy)] group-hover:text-[var(--brand-gold)] transition">
                                    {{ $product->name }}
                                </h3>
                                <p class="mt-2 text-sm text-[var(--brand-gray)] line-clamp-2">
                                    {{ $product->description ?? 'لا يوجد وصف متاح' }}
                                </p>
                            </div>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="font-semibold text-[var(--brand-navy-900)]">
                                    {{ number_format($product->price, 2) }} ر.س
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <h3 class="text-xl font-medium text-[var(--brand-navy)]">لا توجد منتجات حالياً</h3>
                        <p class="mt-2 text-[var(--brand-gray)]">نعمل على إضافة منتجات جديدة، عد قريباً!</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12 flex justify-center">
                {{ $products->links() }}
            </div>

        </div>
    </section>
</x-layouts.app>
