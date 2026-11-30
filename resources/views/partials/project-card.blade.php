<article class="reveal project-card group bg-white rounded-2xl overflow-hidden border border-line hover:shadow-lg transition-all duration-300 hover:-translate-y-1 flex flex-col h-full"
         data-category="{{ $project['categorySlug'] }}">
    <div class="relative overflow-hidden bg-gray-100 aspect-[4/3] flex-shrink-0">
        <img src="{{ asset(ltrim($project['image'], '/')) }}" alt="{{ $project['title'] }}"
             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" />

        @if ($project['availableOnRequest'])
            <div class="absolute top-3 right-3 bg-navy/90 backdrop-blur-md text-white text-[11px] font-bold px-3 py-1.5 rounded-full flex items-center gap-1.5 shadow-md border border-white/15">
                <span class="w-1.5 h-1.5 rounded-full" style="background: var(--brand-accent);"></span>
                <span>Available on Request</span>
            </div>
        @elseif ($project['projectType'] === 'mobile')
            <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-md text-navy text-[11px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1.5 shadow-sm border border-line">
                <span class="w-1.5 h-1.5 rounded-full bg-orange"></span>
                <span>Mobile App</span>
            </div>
        @else
            <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-md text-navy text-[11px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1.5 shadow-sm border border-line">
                <span class="w-1.5 h-1.5 rounded-full" style="background: var(--brand-accent-dark);"></span>
                <span>Web Platform</span>
            </div>
        @endif
    </div>

    <div class="p-5 flex flex-col flex-1">
        <div class="flex items-center justify-between gap-2 mb-2">
            <span class="text-orange text-[10px] font-bold uppercase tracking-[0.18em]">{{ $project['category'] }}</span>
        </div>
        <h3 class="font-black text-navy text-[17px] leading-snug mb-2">{{ $project['title'] }}</h3>
        <p class="text-gray-body text-sm leading-relaxed flex-1 mb-4">{{ $project['description'] }}</p>

        <div class="flex flex-wrap gap-1.5 mb-4">
            @foreach ($project['tags'] as $tag)
                <span class="text-[11px] font-medium bg-gray-100 text-navy/80 px-2.5 py-0.5 rounded-md">{{ $tag }}</span>
            @endforeach
        </div>

        <div class="pt-3 border-t border-line flex items-center justify-between gap-2">
            @if ($project['availableOnRequest'])
                <a href="{{ route('case-study', $project['id']) }}"
                   class="inline-flex items-center gap-1.5 text-orange text-xs font-bold hover:gap-2.5 transition-all duration-150">
                    View Case Study &rarr;
                </a>
                <span class="text-[11px] font-semibold text-gray-body bg-gray-100 px-2.5 py-1 rounded-lg">Private Access</span>
            @elseif ($project['projectType'] === 'mobile' && $project['downloadUrl'])
                <a href="{{ $project['downloadUrl'] }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 bg-navy text-white text-xs font-bold px-3.5 py-2 rounded-xl hover:bg-orange transition-colors duration-150">
                    Download App
                </a>
                <a href="{{ route('case-study', $project['id']) }}"
                   class="inline-flex items-center gap-1 text-orange text-xs font-bold hover:gap-2 transition-all duration-150">
                    Case Study &rarr;
                </a>
            @elseif ($project['visitUrl'])
                <a href="{{ $project['visitUrl'] }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 bg-navy text-white text-xs font-bold px-3.5 py-2 rounded-xl hover:bg-orange transition-colors duration-150">
                    Visit URL
                </a>
                <a href="{{ route('case-study', $project['id']) }}"
                   class="inline-flex items-center gap-1 text-orange text-xs font-bold hover:gap-2 transition-all duration-150">
                    Case Study &rarr;
                </a>
            @else
                <a href="{{ route('case-study', $project['id']) }}"
                   class="inline-flex items-center gap-1.5 text-orange text-sm font-bold hover:gap-3 transition-all duration-150">
                    View Case Study &rarr;
                </a>
            @endif
        </div>
    </div>
</article>

