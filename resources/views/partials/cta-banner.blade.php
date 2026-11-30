<section class="py-8 md:py-12 px-4 sm:px-6 lg:px-8">
    <div class="reveal relative max-w-7xl mx-auto bg-orange rounded-2xl overflow-hidden"
         style="background-image: radial-gradient(ellipse at 85% 50%, rgba(250,204,21,0.22) 0%, transparent 55%), radial-gradient(ellipse at 15% 80%, rgba(10,10,10,0.22) 0%, transparent 50%);">
        <div class="absolute -top-12 -right-12 w-52 h-52 rounded-full bg-white/5 pointer-events-none" aria-hidden="true"></div>
        <div class="relative px-7 sm:px-10 py-10 md:py-14 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-8">
            <div class="flex items-start gap-4 max-w-xl">
                <div class="mt-1 w-11 h-11 rounded-full bg-navy/25 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" style="color: var(--brand-accent);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    @if (!empty($label))
                        <p class="text-white/75 text-[10px] font-bold uppercase tracking-[0.22em] mb-2">{{ $label }}</p>
                    @endif
                    <h2 class="text-white font-black text-2xl sm:text-3xl lg:text-[2rem] leading-tight">{{ $title }}</h2>
                    @if (!empty($description))
                        <p class="text-white/80 text-sm mt-2 leading-relaxed">{{ $description }}</p>
                    @endif
                </div>
            </div>
            <button type="button" data-open-quotation
                    class="flex-shrink-0 inline-flex items-center gap-2 bg-navy text-white px-7 py-3.5 rounded-full font-bold text-sm hover:opacity-90 transition-opacity whitespace-nowrap cursor-pointer">
                <span style="color: var(--brand-accent);">{{ $buttonText ?? 'Request Quotation' }}</span>
                <svg class="w-4 h-4" style="color: var(--brand-accent);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </button>
        </div>
    </div>
</section>

