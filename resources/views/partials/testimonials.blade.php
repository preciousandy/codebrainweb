<section class="py-16 md:py-24 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="reveal mb-12">
            <div class="flex items-center gap-2 mb-4">
                <span class="text-orange font-bold text-sm leading-none" aria-hidden="true">&rarr;</span>
                <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">Testimonials</span>
            </div>
            <div class="flex items-end justify-between gap-6">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-black text-navy leading-tight max-w-sm">
                    What Our Clients Say
                </h2>
                <p class="hidden sm:block text-gray-body text-sm leading-relaxed max-w-xs text-right">
                    Testimonials from pioneering startups and established enterprises across Africa and beyond.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($testimonials as $t)
                <article class="reveal bg-white border border-line rounded-2xl p-7 flex flex-col gap-5 h-full hover:shadow-md transition-shadow">
                    <div class="flex gap-0.5" aria-label="{{ $t['rating'] }} out of 5 stars">
                        @for ($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 {{ $i < $t['rating'] ? 'fill-orange' : 'text-line fill-line' }}"
                                 style="{{ $i < $t['rating'] ? 'color: var(--brand-accent); fill: var(--brand-accent);' : '' }}"
                                 viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                        @endfor
                    </div>
                    <blockquote class="text-gray-body text-[15px] leading-relaxed flex-1">
                        "{{ $t['quote'] }}"
                    </blockquote>
                    <div class="flex items-center gap-3 pt-5 border-t border-line">
                        <img src="{{ asset(ltrim($t['avatar'], '/')) }}" alt="{{ $t['name'] }}"
                             class="w-10 h-10 rounded-full object-cover flex-shrink-0" loading="lazy" width="40" height="40" />
                        <div>
                            <p class="font-bold text-navy text-sm leading-tight">{{ $t['name'] }}</p>
                            <p class="text-gray-body text-xs mt-0.5">{{ $t['role'] }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

