<section class="border-y border-white/10 bg-[var(--brand-navy-900)] py-8 overflow-hidden">
    <div class="mx-auto max-w-7xl container-px flex items-center justify-center overflow-hidden">
        <div class="flex space-x-12 animate-[marquee_40s_linear_infinite] whitespace-nowrap opacity-60">
            @php
                $displayPartners = isset($partners) && $partners->count() ? $partners : collect([]);
            @endphp
            @for ($i = 0; $i < 3; $i++)
                <div class="flex space-x-12 items-center mx-12">
                    @forelse($displayPartners as $partner)
                        @if($partner->logo)
                            <img src="{{ asset('storage/'.$partner->logo) }}" alt="{{ $partner->name }}" class="h-12 w-auto grayscale invert brightness-0">
                        @else
                            <span class="text-xl font-bold text-white uppercase tracking-widest px-8">{{ $partner->name }}</span>
                        @endif
                    @empty
                        <span class="text-xl font-bold text-white uppercase tracking-widest px-8">شركاء النجاح</span>
                    @endforelse
                </div>
            @endfor
        </div>
    </div>
</section>
