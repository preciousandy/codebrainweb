@extends('layouts.app')

@section('title', $project['title'] . ' — Case Study | CodeBrain')

@section('content')
    {{-- Case Study Hero --}}
    <section class="relative overflow-hidden bg-orange-pale">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-16 -right-16 w-[360px] h-[360px] rounded-full opacity-30"
                 style="background: radial-gradient(circle, #0D9488 0%, transparent 70%);"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 md:pb-24">
            <nav class="flex items-center gap-2 text-sm mb-10 flex-wrap" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="text-gray-body hover:text-orange transition-colors">Home</a>
                <span class="text-gray-body/40">&rsaquo;</span>
                <a href="{{ route('portfolio') }}" class="text-gray-body hover:text-orange transition-colors">Portfolio</a>
                <span class="text-gray-body/40">&rsaquo;</span>
                <span class="text-orange font-medium">{{ $project['title'] }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="reveal">
                    <div class="inline-flex items-center gap-2 bg-orange/10 text-orange px-3.5 py-1.5 rounded-full mb-5">
                        <span class="font-bold text-[10px] uppercase tracking-[0.18em]">{{ $project['category'] }}</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl font-black text-navy leading-tight mb-4">
                        {{ $project['title'] }}
                    </h1>
                    <p class="text-gray-body leading-relaxed mb-8 text-[15px] max-w-md">
                        {{ $project['description'] }}
                    </p>
                    <div class="flex flex-wrap gap-6">
                        @foreach ([
                            ['label' => 'Platform', 'value' => $project['platform']],
                            ['label' => 'Industry', 'value' => $project['industry']],
                            ['label' => 'Duration', 'value' => $project['duration']],
                        ] as $meta)
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 bg-orange/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <span class="w-2 h-2 rounded-full bg-orange"></span>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-gray-body">{{ $meta['label'] }}</p>
                                    <p class="font-bold text-navy text-sm">{{ $meta['value'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="reveal rounded-2xl overflow-hidden shadow-2xl bg-gray-100">
                    <img src="{{ asset(ltrim($project['image'], '/')) }}" alt="{{ $project['title'] }}"
                         class="w-full h-auto object-cover" width="700" height="490" />
                </div>
            </div>
        </div>
    </section>

    {{-- Overview & Key Features --}}
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <div class="reveal">
                    <div class="flex items-center gap-2 mb-5">
                        <span class="text-orange font-bold text-sm">&rarr;</span>
                        <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">Project Overview</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-black text-navy mb-5 leading-tight">
                        Building a Seamless {{ $project['category'] }} Experience
                    </h2>
                    <p class="text-gray-body leading-relaxed mb-8 text-[15px]">
                        We engineered a performant digital platform that streamlines the complete user journey. From intuitive onboarding and responsive dashboards to real-time updates and secure integrations, every layer was crafted for speed and reliability.
                    </p>
                    <div class="bg-orange-pale border border-orange/15 rounded-2xl p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-8 h-8 bg-orange rounded-xl flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </div>
                            <h3 class="font-black text-navy text-base">Project Goals</h3>
                        </div>
                        <ul class="space-y-3.5 text-gray-body text-sm">
                            @foreach ([
                                'Deliver a seamless, intuitive experience across web and mobile devices',
                                'Enable real-time notifications, status tracking, and instant feedback',
                                'Support secure authentication and reliable payment workflows',
                                'Empower administrators with clean analytics and operational dashboards',
                            ] as $goal)
                                <li class="flex items-start gap-3">
                                    <span class="text-orange font-bold mt-0.5">&check;</span>
                                    <span>{{ $goal }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="reveal">
                    <h3 class="font-black text-navy text-xl mb-6">Key Features</h3>
                    <div class="space-y-5">
                        @foreach ([
                            ['title' => 'Intuitive User Flows', 'desc' => 'Clean navigation and rapid interactions engineered for zero friction from first tap to completion.'],
                            ['title' => 'Real-Time Updates', 'desc' => 'Live state synchronization and instant alerts keep users informed at every step.'],
                            ['title' => 'Enterprise Security', 'desc' => 'Encrypted sessions, role-based access control, and hardened API gateways protect user data.'],
                            ['title' => 'Management Dashboard', 'desc' => 'Dedicated admin portals provide actionable metrics, content control, and live reporting.'],
                            ['title' => 'Cloud-Ready Performance', 'desc' => 'Caching, optimized assets, and scalable infrastructure ensure consistently fast load times.'],
                        ] as $feature)
                            <div class="flex gap-4">
                                <div class="w-10 h-10 bg-orange/10 rounded-xl flex items-center justify-center flex-shrink-0 text-orange font-black text-sm">
                                    &rarr;
                                </div>
                                <div>
                                    <h4 class="font-bold text-navy text-[14px] mb-1">{{ $feature['title'] }}</h4>
                                    <p class="text-gray-body text-sm leading-relaxed">{{ $feature['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Technologies Used --}}
    <section class="py-16 md:py-24 bg-gray-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="reveal">
                    <div class="flex items-center gap-2 mb-5">
                        <span class="text-orange font-bold text-sm">&rarr;</span>
                        <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">Technologies Used</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-black text-navy mb-5 leading-tight">
                        Built with Modern Technologies
                    </h2>
                    <p class="text-gray-body leading-relaxed mb-8 text-[15px]">
                        We utilise production-proven frameworks and scalable database architectures to keep latency minimal and maintainability high.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($project['tags'] as $tech)
                            <div class="flex flex-col items-center justify-center gap-1.5 bg-white border border-line rounded-2xl px-4 py-4 min-w-[96px] text-center hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                                <span class="w-8 h-8 bg-orange/10 text-orange rounded-xl flex items-center justify-center font-black text-xs">
                                    {{ strtoupper(substr($tech, 0, 2)) }}
                                </span>
                                <span class="font-black text-navy text-xs">{{ $tech }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="reveal relative">
                    <div class="rounded-2xl overflow-hidden shadow-xl bg-gray-100">
                        <img src="{{ asset('assets/unsplash-code-700x480.jpg') }}" alt="Modern development environment"
                             loading="lazy" class="w-full h-auto object-cover" width="700" height="480" />
                    </div>
                    <div class="absolute top-4 right-4 bg-white rounded-xl shadow-md px-3.5 py-2.5 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-orange"></span>
                        <span class="font-bold text-navy text-xs">Fast Performance</span>
                    </div>
                    <div class="absolute bottom-4 left-4 bg-white rounded-xl shadow-md px-3.5 py-2.5 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full" style="background: var(--brand-accent-dark);"></span>
                        <span class="font-bold text-navy text-xs">Scalable Architecture</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Interactive App Screenshots Gallery --}}
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal flex items-center justify-between mb-10">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-orange font-bold text-sm">&rarr;</span>
                        <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">Project Gallery</span>
                    </div>
                    <h2 class="text-3xl font-black text-navy">App Screenshots</h2>
                    <p class="text-gray-body text-sm mt-1">Click any screen below to preview it in detail.</p>
                </div>
                <div class="flex gap-2 flex-shrink-0">
                    <button type="button" id="gallery-prev"
                            class="w-9 h-9 rounded-full border border-line flex items-center justify-center hover:border-orange hover:text-orange transition-colors cursor-pointer"
                            aria-label="Previous screenshot">&larr;</button>
                    <button type="button" id="gallery-next"
                            class="w-9 h-9 rounded-full bg-orange flex items-center justify-center text-white hover:bg-orange-hover transition-colors cursor-pointer"
                            aria-label="Next screenshot">&rarr;</button>
                </div>
            </div>

            <div class="overflow-x-auto pb-4">
                <div class="flex gap-3 md:gap-4 min-w-max sm:min-w-0">
                    @foreach ($gallery as $idx => $shot)
                        <button type="button"
                                class="gallery-thumb flex-shrink-0 flex flex-col gap-2 cursor-pointer transition-all duration-200 {{ $idx === 0 ? 'scale-105' : 'opacity-70 hover:opacity-100' }}"
                                data-index="{{ $idx }}"
                                data-src="{{ asset(ltrim($shot['src'], '/')) }}"
                                data-caption="{{ $shot['caption'] }}">
                            <div class="thumb-frame relative rounded-[20px] overflow-hidden bg-gray-900 shadow-md ring-2 {{ $idx === 0 ? 'ring-orange' : 'ring-transparent' }}"
                                 style="width: 120px; aspect-ratio: 9 / 19;">
                                <img src="{{ asset(ltrim($shot['src'], '/')) }}" alt="{{ $shot['caption'] }}"
                                     class="w-full h-full object-cover" loading="lazy" />
                            </div>
                            <span class="text-[10px] font-semibold text-gray-body text-center w-[120px] truncate">{{ $shot['caption'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="reveal mt-8">
                <div class="relative rounded-2xl overflow-hidden bg-gray-100 shadow-md">
                    <img id="gallery-main-img" src="{{ asset(ltrim($gallery[0]['src'], '/')) }}" alt="{{ $gallery[0]['caption'] }}"
                         class="w-full max-h-[440px] object-cover object-top" />
                    <div class="absolute bottom-0 inset-x-0 h-20 bg-gradient-to-t from-black/50 to-transparent" aria-hidden="true"></div>
                    <span id="gallery-main-caption" class="absolute bottom-4 left-4 text-white font-bold text-sm">{{ $gallery[0]['caption'] }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Results & Impact --}}
    <section class="py-14 md:py-20 bg-orange-pale">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="reveal">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="text-orange font-bold text-sm">&rarr;</span>
                    <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">Project Impact</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-black text-navy mb-12">Results &amp; Impact</h2>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ([
                    ['value' => '98%', 'label' => 'Client Satisfaction'],
                    ['value' => '2.4s', 'label' => 'Average Load Time'],
                    ['value' => '50k+', 'label' => 'Active Users'],
                    ['value' => '100%', 'label' => 'Delivered On Schedule'],
                ] as $res)
                    <div class="reveal bg-white rounded-2xl p-6 shadow-sm border border-line">
                        <p class="text-4xl md:text-5xl font-black text-orange mb-2">{{ $res['value'] }}</p>
                        <p class="text-gray-body text-sm font-medium">{{ $res['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.cta-banner', [
        'label' => 'Have a Project in Mind?',
        'title' => "Let's Build Something Amazing Together",
        'description' => 'Turn your ideas into a high-performance mobile app or web platform. Talk with our senior engineers today.',
        'buttonText' => 'Request Quotation',
    ])
@endsection

@push('scripts')
<script>
    (function () {
        const thumbs = Array.from(document.querySelectorAll('.gallery-thumb'));
        const mainImg = document.getElementById('gallery-main-img');
        const mainCaption = document.getElementById('gallery-main-caption');
        const prevBtn = document.getElementById('gallery-prev');
        const nextBtn = document.getElementById('gallery-next');
        let current = 0;

        function selectShot(index) {
            current = Math.max(0, Math.min(thumbs.length - 1, index));
            const active = thumbs[current];
            mainImg.src = active.dataset.src;
            mainImg.alt = active.dataset.caption;
            mainCaption.textContent = active.dataset.caption;
            thumbs.forEach((btn, i) => {
                btn.classList.toggle('scale-105', i === current);
                btn.classList.toggle('opacity-70', i !== current);
                const frame = btn.querySelector('.thumb-frame');
                frame.classList.toggle('ring-orange', i === current);
                frame.classList.toggle('ring-transparent', i !== current);
            });
        }

        thumbs.forEach((btn, i) => btn.addEventListener('click', () => selectShot(i)));
        if (prevBtn) prevBtn.addEventListener('click', () => selectShot(current - 1));
        if (nextBtn) nextBtn.addEventListener('click', () => selectShot(current + 1));
    })();
</script>
@endpush

