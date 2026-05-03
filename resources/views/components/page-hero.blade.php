@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'breadcrumbs' => [],
    'variant' => 'navy',
    'class' => ''
])

@php
    $isNavy = $variant === 'navy';
@endphp

<section
    class="relative overflow-hidden {{ $isNavy ? 'bg-background text-foreground' : 'bg-muted text-foreground' }} {{ $class }}"
>
    @if($isNavy)
        <div
            aria-hidden="true"
            class="absolute inset-0 opacity-[0.05]"
            style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 56px 56px;"
        ></div>
        <div
            aria-hidden="true"
            class="absolute -left-24 top-0 h-80 w-80 rounded-full bg-primary/10 blur-3xl"
        ></div>
    @endif

    <div class="relative mx-auto max-w-7xl container-px py-16 md:py-24">
        @if(count($breadcrumbs) > 0)
            <nav aria-label="مسار التنقل" class="mb-6">
                <ol class="flex flex-wrap items-center gap-1.5 text-xs">
                    @foreach($breadcrumbs as $idx => $crumb)
                        @php
                            $isLast = $idx === count($breadcrumbs) - 1;
                        @endphp
                        <li class="flex items-center gap-1.5">
                            @if(isset($crumb['href']) && !$isLast)
                                <a
                                    href="{{ $crumb['href'] }}"
                                    class="font-medium {{ $isNavy ? 'text-foreground/60 hover:text-foreground' : 'text-muted-foreground hover:text-foreground' }}"
                                >
                                    {{ $crumb['label'] }}
                                </a>
                            @else
                                <span class="font-semibold text-primary">
                                    {{ $crumb['label'] }}
                                </span>
                            @endif

                            @if(!$isLast)
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5 {{ $isNavy ? 'text-foreground/30' : 'text-foreground' }}"><path d="m15 18-6-6 6-6"/></svg>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif

        @if($eyebrow)
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">
                {{ $eyebrow }}
            </p>
        @endif

        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-3xl">
                <h1
                    class="mt-3 font-display text-4xl font-extrabold leading-tight text-balance md:text-5xl text-foreground"
                >
                    {{ $title }}
                </h1>
                @if($description)
                    <p
                        class="mt-4 max-w-2xl text-base md:text-base {{ $isNavy ? 'text-foreground/75' : 'text-muted-foreground' }}"
                    >
                        {{ $description }}
                    </p>
                @endif
            </div>
            
            @if(isset($actions))
                <div class="flex flex-wrap gap-2">
                    {{ $actions }}
                </div>
            @endif
        </div>
    </div>
</section>
