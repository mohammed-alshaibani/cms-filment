@php
    $settings = app(\App\Settings\SiteSettings::class);
@endphp
<footer class="border-t border-border bg-[var(--brand-navy-900)] text-white pt-16 pb-8">
    <div class="mx-auto max-w-7xl container-px">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-4">
            <!-- Brand -->
            <div class="lg:col-span-1 space-y-4">
                <a href="/" class="inline-block mb-4">
                    @if($settings->logo)
                        <img src="{{ Storage::url($settings->logo) }}" alt="{{ $settings->site_name ?? 'Etihad AlRaeda' }}" class="h-16 w-auto brightness-0 invert" />
                    @else
                        <img src="/Etihadlogo.png" alt="Etihad AlRaeda" class="h-16 w-auto brightness-0 invert" />
                    @endif
                </a>
                <p class="text-sm text-white/70 leading-relaxed">
                    {{ __('شريك الأعمال الموثوق لتقديم الخدمات الاستشارية، التوريد المؤسسي، وإدارة المشاريع للشركات في المنطقة.') }}
                </p>
            </div>

            <!-- Links -->
            <div class="lg:col-span-1 space-y-4">
                <h4 class="font-bold text-[var(--brand-gold)]">{{ __('روابط سريعة') }}</h4>
                <ul class="space-y-2 text-sm text-white/70">
                    <li><a href="/about" class="hover:text-white transition">{{ __('عن أتحاد الرائدة') }}</a></li>
                    <li><a href="{{ route('services.index') }}" class="hover:text-white transition">{{ __('الخدمات') }}</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-white transition">{{ __('المتجر') }}</a></li>
                    <li><a href="{{ route('portfolio.index') }}" class="hover:text-white transition">{{ __('المشاريع') }}</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-white transition">{{ __('المدونة') }}</a></li>
                    <li><a href="/contact" class="hover:text-white transition">{{ __('اتصل بنا') }}</a></li>
                </ul>
            </div>

            <div class="lg:col-span-1 space-y-4">
                <h4 class="font-bold text-[var(--brand-gold)]">{{ __('السياسات') }}</h4>
                <ul class="space-y-2 text-sm text-white/70">
                    <li><a href="/privacy" class="hover:text-white transition">{{ __('سياسة الخصوصية') }}</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="lg:col-span-1 space-y-4">
                <h4 class="font-bold text-[var(--brand-gold)]">{{ __('تواصل معنا') }}</h4>
                <ul class="space-y-2 text-sm text-[#b7b7b8]">
                    <li>{{ $settings->site_address ?? __('الرياض – المملكة العربية السعودية.') }}</li>
                    <li dir="ltr" class="text-right">{{ $settings->site_email ?? 'info@etihad.sa' }}</li>
                    <li dir="ltr" class="text-right">{{ $settings->site_phone ?? '+966559659133' }}</li>
                    <li dir="ltr" class="text-right">www.etihad.sa</li>
                </ul>
                <div class="pt-4 flex gap-4">
                    <!-- Social Media Links (LinkedIn, Instagram, X, TikTok, Facebook) -->
                    <a href="#" class="text-[#b7b7b8] hover:text-[var(--brand-gold)]">LinkedIn</a>
                    <a href="#" class="text-[#b7b7b8] hover:text-[var(--brand-gold)]">X</a>
                    <a href="#" class="text-[#b7b7b8] hover:text-[var(--brand-gold)]">Instagram</a>
                </div>
            </div>
        </div>

        <div class="mt-16 border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-white/50">
            <p>&copy; {{ date('Y') }} {{ __('أتحاد الرائدة للأعمال. جميع الحقوق محفوظة.') }}</p>
            <p>{{ __('تطوير بواسطة الاتحاد الرائدة') }}</p>
        </div>
    </div>
</footer>
