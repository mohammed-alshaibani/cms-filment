<section id="portfolio" class="bg-[#FDFDFC] dark:bg-[var(--brand-navy-900)] py-24 md:py-32 lg:py-40">
    <div class="mx-auto max-w-7xl container-px">
        <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--brand-gold)]">
                    أعمالنا ومشاريعنا
                </p>
                <h2 class="mt-2 font-display text-3xl font-bold text-balance text-[var(--brand-navy)] dark:text-white md:text-4xl">
                    نتائج حقيقية لشركات قياسية
                </h2>
            </div>
            <a href="{{ route('portfolio.index') }}" class="inline-flex h-12 items-center justify-center rounded-md bg-[var(--brand-gold)] px-6 text-base font-semibold text-white hover:bg-[#a88648] transition-all">
                استعرض كل المشاريع
                <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </a>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-8 md:grid-cols-2 lg:gap-16 xl:gap-24">
            @php
                $locale = app()->getLocale();
                $displayProjects = isset($projects) && $projects->count() ? $projects : collect([]);
            @endphp

            @foreach($displayProjects as $project)
                <div class="h-full {{ $loop->first ? 'md:col-span-2' : '' }}">
                    <a href="{{ route('portfolio.index') }}" class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white dark:bg-[var(--brand-navy)] shadow-premium transition duration-500 hover:-translate-y-2 hover:shadow-premium-xl border border-[#e3e3e0] dark:border-[var(--brand-navy-700)]">
                        <div class="relative {{ $loop->first ? 'aspect-[16/9] md:aspect-[21/9]' : 'aspect-[4/3]' }} overflow-hidden">
                            <img src="{{ $project->featured_image ? asset('storage/'.$project->featured_image) : 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&q=80' }}" alt="{{ $project->getTranslation('title', $locale) }}" class="object-cover w-full h-full transition duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[var(--brand-navy)] via-[var(--brand-navy)]/30 to-transparent"></div>
                        </div>
                        <div class="absolute inset-x-0 bottom-0 p-8 md:p-10 text-white">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--brand-gold)]">
                                {{ $project->getTranslation('sector', $locale) }}
                            </p>
                            <h3 class="mt-3 font-display text-2xl font-bold md:text-3xl">
                                {{ $project->getTranslation('title', $locale) }}
                            </h3>
                            <p class="mt-2 text-base text-white/70">
                                {{ $project->getTranslation('client_name', $locale) }}
                            </p>
                            <div class="mt-6 flex items-center justify-between border-t border-white/10 pt-5">
                                <span class="text-sm font-semibold text-[var(--brand-gold)]">
                                    {{ $project->getTranslation('result_summary', $locale) }}
                                </span>
                                <span class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/20 transition duration-300 group-hover:border-[var(--brand-gold)] group-hover:bg-[var(--brand-gold)] text-white">
                                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
