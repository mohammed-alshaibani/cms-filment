<section id="insights" class="bg-background py-24 md:py-32 lg:py-40">
    <div class="mx-auto max-w-7xl container-px">
        <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--brand-gold)]">
                    المعرفة والرؤى
                </p>
                <h2 class="mt-3 font-display text-3xl font-extrabold text-[var(--brand-navy)] dark:text-white md:text-4xl text-balance">
                    محتوى يثري قرارات أعمالك
                </h2>
            </div>
            <a href="{{ route('blog.index') }}" class="inline-flex h-12 items-center justify-center rounded-md bg-[var(--brand-gold)] px-6 text-base font-semibold text-white hover:bg-[#a88648] transition-all">
                تصفح كل المقالات
                <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </a>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-8 md:grid-cols-3">
            @php
                $locale = app()->getLocale();
                $displayPosts = isset($posts) && $posts->count() ? $posts : collect([]);
            @endphp

            @foreach($displayPosts as $idx => $post)
                <a href="{{ route('blog.index') }}" class="group flex flex-col rounded-3xl border border-[#e3e3e0] dark:border-[var(--brand-navy-700)] bg-white dark:bg-[var(--brand-navy-900)] overflow-hidden hover:shadow-premium transition-all duration-300 hover:-translate-y-1">
                    <div class="aspect-[4/3] bg-[#dbdbd7] dark:bg-[#20345a] relative overflow-hidden">
                        <img src="{{ $post->image ? asset('storage/'.$post->image) : 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&q=80' }}" alt="{{ $post->getTranslation('title', $locale) }}" class="object-cover w-full h-full opacity-80 group-hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="p-8">
                        <div class="flex items-center gap-3 text-sm text-[var(--brand-gold)] font-semibold mb-4">
                            <span>{{ $post->category ?? 'مقالات' }}</span>
                            <span class="w-1 h-1 rounded-full bg-[var(--brand-gold)]"></span>
                            <span>{{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}</span>
                        </div>
                        <h3 class="font-display text-xl font-bold text-[var(--brand-navy)] dark:text-white mb-4 line-clamp-2 group-hover:text-[var(--brand-gold)] transition-colors">
                            {{ $post->getTranslation('title', $locale) }}
                        </h3>
                        <span class="inline-flex items-center text-sm font-bold text-[var(--brand-navy)] dark:text-white group-hover:text-[var(--brand-gold)] transition-colors">
                            اقرأ المقال
                            <svg class="mr-2 h-4 w-4 transition-transform group-hover:-translate-x-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
