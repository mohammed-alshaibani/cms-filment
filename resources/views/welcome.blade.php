<x-layouts.app>
    <x-slot:title>أتحاد الرائدة | الرئيسية</x-slot>

    <!-- Global Loading Screen (Equivalent to loading.tsx) -->
    <div x-data="{ loading: true }" 
         x-init="setTimeout(() => loading = false, 800)" 
         x-show="loading" 
         x-transition.opacity.duration.500ms
         class="fixed inset-0 z-[9999] flex items-center justify-center bg-[var(--brand-navy)]">
        
        <div class="flex flex-col items-center gap-6 animate-[fade-in_0.5s_ease-out]">
            <!-- Logo -->
            <img src="/Etihadlogo.png" alt="Etihad AlRaeda" class="w-64 md:w-80 animate-pulse brightness-0 invert" />
            
            <!-- Bouncing dots -->
            <div class="flex items-center gap-2">
                <div class="h-1.5 w-1.5 animate-bounce rounded-full bg-[var(--brand-gold)]" style="animation-delay: -0.3s"></div>
                <div class="h-1.5 w-1.5 animate-bounce rounded-full bg-[var(--brand-gold)]" style="animation-delay: -0.15s"></div>
                <div class="h-1.5 w-1.5 animate-bounce rounded-full bg-[var(--brand-gold)]"></div>
            </div>
        </div>
    </div>

    <x-home.hero />
    <x-home.about />
    <x-home.partners :partners="$partners" />
    <x-home.services :services="$services" />
    <x-home.process :steps="$steps" />
    <x-home.testimonials :testimonials="$testimonials" />
    <x-home.portfolio :projects="$projects" />
    <x-home.blogs :posts="$posts" />
    <x-home.faq />
    <x-home.final-cta />

</x-layouts.app>
