@extends('layouts.app')

@section('title', 'Portfolio — CodeBrain')

@section('content')
    {{-- Portfolio Hero --}}
    <section class="relative overflow-hidden bg-orange-pale">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-20 -right-20 w-[400px] h-[400px] rounded-full opacity-30"
                 style="background: radial-gradient(circle, #0D9488 0%, transparent 70%);"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="reveal">
                    <div class="flex items-center gap-2 mb-5">
                        <span class="text-orange font-bold text-sm leading-none">&rarr;</span>
                        <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">Our Work</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-navy leading-[1.04] tracking-tight mb-5">
                        Projects We're <span class="text-orange">Proud Of</span>
                    </h1>
                    <p class="text-gray-body leading-relaxed mb-8 max-w-md text-[15px]">
                        Explore our portfolio of high-performing mobile apps and custom enterprise websites built for clients across Africa and beyond.
                    </p>
                    <div class="flex flex-wrap gap-x-6 gap-y-3 mb-8">
                        @foreach (['Innovative Solutions', 'Clean & Modern Designs', 'Scalable Architecture', 'Client Satisfaction'] as $highlight)
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-orange"></span>
                                <span class="text-navy font-semibold text-sm">{{ $highlight }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" data-open-quotation
                                class="inline-flex items-center gap-2 bg-orange text-white px-7 py-3.5 rounded-full font-bold text-[13px] hover:bg-orange-hover transition-colors cursor-pointer">
                            Request Quotation &rarr;
                        </button>
                        <a href="#projects-grid"
                           class="inline-flex items-center gap-2 border-2 border-navy text-navy px-7 py-3.5 rounded-full font-bold text-[13px] hover:bg-navy hover:text-white transition-colors">
                            View Case Studies
                        </a>
                    </div>
                </div>

                <div class="reveal hidden lg:block">
                    <div class="relative">
                        <div class="rounded-2xl overflow-hidden shadow-2xl bg-gray-100">
                            <img src="{{ asset('assets/pc-SaQJF0av.png') }}" alt="Portfolio of mobile and web projects"
                                 class="w-full h-auto object-cover" width="700" height="500" />
                        </div>
                        <div class="absolute -bottom-4 -right-4 w-28 rounded-2xl overflow-hidden shadow-xl ring-4 ring-white bg-gray-100">
                            <img src="{{ asset('assets/phonmock-up4Wzh1b.png') }}" alt="Mobile app mockup"
                                 class="w-full h-auto object-cover" width="200" height="300" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Filterable Projects Grid --}}
    <section id="projects-grid" class="py-12 md:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex gap-2 overflow-x-auto pb-1 mb-10" role="tablist" aria-label="Filter projects by category">
                @foreach ($categories as $idx => $cat)
                    <button type="button"
                            data-filter="{{ $cat['slug'] }}"
                            class="filter-tab flex-shrink-0 px-5 py-2.5 rounded-full text-[13px] font-semibold transition-all duration-150 whitespace-nowrap cursor-pointer {{ $idx === 0 ? 'bg-orange text-white' : 'bg-white border border-line text-navy hover:border-orange/50 hover:text-orange' }}">
                        {{ $cat['label'] }}
                    </button>
                @endforeach
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($projects as $project)
                    @include('partials.project-card', ['project' => $project])
                @endforeach
            </div>
        </div>
    </section>

    {{-- Dark Impact Band --}}
    <section class="bg-navy py-14 md:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-start lg:items-center gap-10 lg:gap-20">
                <div class="reveal flex-shrink-0">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="font-bold text-sm" style="color: var(--brand-accent);">&rarr;</span>
                        <span class="font-semibold text-[11px] tracking-[0.18em] uppercase" style="color: var(--brand-accent);">Our Impact</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-black text-white leading-tight max-w-xs">
                        Numbers That Speak for Themselves
                    </h2>
                </div>
                <div class="flex-1 grid grid-cols-2 lg:grid-cols-4 gap-8 w-full">
                    @foreach ($stats as $stat)
                        <div class="reveal text-center">
                            <p class="font-black text-4xl md:text-5xl text-white leading-none mb-1.5">{{ $stat['value'] }}</p>
                            <p class="text-white/50 text-xs font-medium">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @include('partials.testimonials', ['testimonials' => $testimonials])

    @include('partials.cta-banner', [
        'label' => "Let's Work Together",
        'title' => 'Have a Project in Mind?',
        'description' => 'We are ready to design and engineer a premium product that propels your business ahead of the competition.',
        'buttonText' => 'Request Quotation',
    ])
@endsection

@push('scripts')
<script>
    (function () {
        const tabs = document.querySelectorAll('.filter-tab');
        const cards = document.querySelectorAll('.project-card');
        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const filter = tab.dataset.filter;
                tabs.forEach((t) => {
                    const active = t === tab;
                    t.className = active
                        ? 'filter-tab flex-shrink-0 px-5 py-2.5 rounded-full text-[13px] font-semibold transition-all duration-150 whitespace-nowrap cursor-pointer bg-orange text-white'
                        : 'filter-tab flex-shrink-0 px-5 py-2.5 rounded-full text-[13px] font-semibold transition-all duration-150 whitespace-nowrap cursor-pointer bg-white border border-line text-navy hover:border-orange/50 hover:text-orange';
                });
                cards.forEach((card) => {
                    const show = filter === 'all' || card.dataset.category === filter;
                    card.classList.toggle('hidden', !show);
                });
            });
        });
    })();
</script>
@endpush

