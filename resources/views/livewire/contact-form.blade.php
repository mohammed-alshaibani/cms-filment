<div>
    @if ($success)
        <div class="rounded-2xl bg-green-50 p-8 text-center" data-aos="fade-up">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-green-600 mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </div>
            <h3 class="font-display text-2xl font-bold text-green-900 mb-2">شكرًا لك!</h3>
            <p class="text-green-700 text-lg">{{ session('message') }}</p>
            <button wire:click="$set('success', false)" class="mt-8 text-sm font-bold text-green-600 hover:underline">إرسال رسالة أخرى</button>
        </div>
    @else
        <form wire:submit.prevent="submit" class="space-y-6">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-bold text-[var(--brand-navy)] mb-2">الاسم الكامل *</label>
                    <input type="text" wire:model="name" class="w-full rounded-xl border-[#e3e3e0] bg-white p-4 text-[var(--brand-navy)] focus:border-[var(--brand-gold)] focus:ring-[var(--brand-gold)] transition-all" placeholder="أدخل اسمك الثلاثي" />
                    @error('name') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-[var(--brand-navy)] mb-2">رقم الجوال *</label>
                    <input type="tel" wire:model="phone" class="w-full rounded-xl border-[#e3e3e0] bg-white p-4 text-[var(--brand-navy)] focus:border-[var(--brand-gold)] focus:ring-[var(--brand-gold)] transition-all" placeholder="+966" dir="ltr" />
                    @error('phone') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-[var(--brand-navy)] mb-2">البريد الإلكتروني *</label>
                <input type="email" wire:model="email" class="w-full rounded-xl border-[#e3e3e0] bg-white p-4 text-[var(--brand-navy)] focus:border-[var(--brand-gold)] focus:ring-[var(--brand-gold)] transition-all" placeholder="example@etihad.sa" />
                @error('email') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-[var(--brand-navy)] mb-2">الخدمة المطلوبة (اختياري)</label>
                <select wire:model="service_requested" class="w-full rounded-xl border-[#e3e3e0] bg-white p-4 text-[var(--brand-navy)] focus:border-[var(--brand-gold)] focus:ring-[var(--brand-gold)] transition-all">
                    <option value="">اختر الخدمة</option>
                    <option value="إدارة مرافق">إدارة مرافق</option>
                    <option value="أنظمة أمنية">أنظمة أمنية</option>
                    <option value="بنية تحتية">بنية تحتية</option>
                    <option value="غير ذلك">غير ذلك</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-[var(--brand-navy)] mb-2">تفاصيل الرسالة *</label>
                <textarea wire:model="message" rows="5" class="w-full rounded-xl border-[#e3e3e0] bg-white p-4 text-[var(--brand-navy)] focus:border-[var(--brand-gold)] focus:ring-[var(--brand-gold)] transition-all" placeholder="كيف يمكننا مساعدتك؟"></textarea>
                @error('message') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="group relative flex w-full items-center justify-center gap-3 overflow-hidden rounded-xl bg-[var(--brand-navy)] py-5 text-lg font-bold text-white transition-all hover:bg-[var(--brand-navy-700)] shadow-xl" wire:loading.attr="disabled">
                <span wire:loading.remove>إرسال الطلب الآن</span>
                <span wire:loading class="flex items-center gap-2">
                    <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    جاري الإرسال...
                </span>
                <svg wire:loading.remove xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </button>
        </form>
    @endif
</div>
