@extends('layouts.app')

@section('title', 'CodeBrain — We Build Mobile Apps & Websites')

@section('content')
    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-orange-pale">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute top-0 right-0 w-[55%] h-full opacity-40"
                 style="background: radial-gradient(ellipse at 80% 40%, #0D948828 0%, transparent 65%);"></div>
            <div class="absolute bottom-0 right-[8%] w-72 h-72 rounded-full opacity-35"
                 style="background: radial-gradient(circle, #FACC1533 0%, transparent 70%);"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 lg:py-32">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div class="reveal">
                    <div class="inline-flex items-center gap-2 mb-6">
                        <span class="w-4 h-px bg-orange" aria-hidden="true"></span>
                        <span class="text-orange font-bold text-[11px] tracking-[0.2em] uppercase">
                            Innovate &middot; Build &middot; Grow &middot; CodeBrain
                        </span>
                    </div>
                    <h1 class="text-5xl sm:text-6xl lg:text-[3.75rem] xl:text-7xl font-black text-navy leading-[1.02] tracking-tight mb-5">
                        We Build <span class="text-orange">Mobile Apps</span><br />
                        <span class="text-orange">&amp; Websites</span>
                    </h1>
                    <p class="text-navy font-bold text-xl md:text-2xl mb-4 tracking-tight">
                        Modern. Fast. Scalable.
                    </p>
                    <p class="text-gray-body leading-relaxed mb-9 max-w-md text-[15px]">
                        CodeBrain is your digital engineering partner. We craft beautiful, high-performing mobile apps and custom web platforms that scale your business, optimise complex operations, and delight users globally.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" data-open-quotation
                                class="inline-flex items-center gap-2 bg-orange text-white px-7 py-3.5 rounded-full font-bold text-[13px] hover:bg-orange-hover transition-colors duration-150 cursor-pointer">
                            Request Quotation
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                        <a href="{{ route('portfolio') }}"
                           class="inline-flex items-center gap-2 border-2 border-navy text-navy px-7 py-3.5 rounded-full font-bold text-[13px] hover:bg-navy hover:text-white transition-colors duration-150">
                            View Our Work
                        </a>
                    </div>
                </div>

                <div class="reveal relative flex justify-center lg:justify-end">
                    <div class="relative w-full max-w-sm lg:max-w-none">
                        <div class="rounded-2xl overflow-hidden shadow-2xl bg-gray-100">
                            <img src="{{ asset('assets/hold-CIfVqc2C.png') }}" alt="Mobile and web development"
                                 class="w-full h-auto object-cover" width="720" height="520" />
                        </div>
                        <div class="absolute -bottom-6 -left-6 w-28 md:w-36 rounded-2xl overflow-hidden shadow-xl ring-4 ring-white bg-gray-100">
                            <img src="{{ asset('assets/vitala-DzskYRC4.png') }}" alt="Mobile app interface"
                                 class="w-full h-auto object-cover" width="200" height="360" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Services Section --}}
    <section id="services" class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal mb-12">
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-orange font-bold text-sm leading-none" aria-hidden="true">&rarr;</span>
                    <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">Our Services</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5">
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-black text-navy leading-tight max-w-md">
                        Complete Digital Solutions for Your Business
                    </h2>
                    <p class="text-gray-body text-[14px] leading-relaxed max-w-xs sm:text-right">
                        From concept to deployment &mdash; high-quality products tailored to drive growth, user satisfaction, and real business efficiency.
                    </p>
                </div>
            </div>

            @php
                $services = [
                    [
                        'title' => 'Mobile Apps',
                        'description' => 'Premium iOS and Android experiences native-engineered to delight your audience and scale smoothly under real-world conditions.',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />',
                    ],
                    [
                        'title' => 'Web Development',
                        'description' => 'Secure enterprise platforms and custom web applications built on modern stacks, optimised for speed and global traffic.',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253" />',
                    ],
                    [
                        'title' => 'UI/UX Design',
                        'description' => 'Stunning visuals paired with research-backed user flows that guide users naturally toward the actions that matter.',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42" />',
                    ],
                    [
                        'title' => 'Support',
                        'description' => '24/7 monitoring, security patches, performance tuning, and proactive updates to keep your systems healthy and current.',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($services as $service)
                    <article class="reveal bg-white border border-line rounded-2xl p-6 h-full flex flex-col gap-4 hover:shadow-md hover:border-orange transition-all duration-200">
                        <div class="w-12 h-12 bg-orange rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                {!! $service['icon'] !!}
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-black text-navy text-[15px] mb-2">{{ $service['title'] }}</h3>
                            <p class="text-gray-body text-sm leading-relaxed">{{ $service['description'] }}</p>
                        </div>
                        <button type="button" data-open-quotation
                                class="inline-flex items-center gap-1 text-orange text-sm font-bold mt-auto transition-all duration-150 hover:gap-2.5 cursor-pointer">
                            Learn More &rarr;
                        </button>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- About Preview Section --}}
    <section id="about" class="py-16 md:py-24 bg-gray-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                <div class="reveal">
                    <div class="flex items-center gap-2 mb-5">
                        <span class="text-orange font-bold text-sm leading-none" aria-hidden="true">&rarr;</span>
                        <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">About CodeBrain</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-black text-navy leading-tight mb-6">
                        Your Trusted Partner in Digital Innovation
                    </h2>
                    <p class="text-gray-body leading-relaxed mb-8 text-[15px]">
                        We are a team of passionate engineers, designers, and product thinkers dedicated to building premium digital products that solve real-world problems and drive robust business growth. Our focus is unmatched code quality, rapid execution, and complete client satisfaction.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
                        @foreach (['Reliable & Secure', 'Experienced Team', 'On-Time Delivery'] as $pill)
                            <div class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-orange flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="text-navy font-semibold text-[13px]">{{ $pill }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('about') }}"
                           class="inline-flex items-center gap-2 bg-orange text-white px-7 py-3.5 rounded-full font-bold text-sm hover:bg-orange-hover transition-colors duration-150">
                            Learn More &rarr;
                        </a>
                    </div>
                </div>

                <div class="reveal relative">
                    <div class="rounded-2xl overflow-hidden shadow-xl bg-gray-100">
                        <img src="{{ asset('assets/mockups-qVhWNgGD.png') }}" alt="CodeBrain product mockups"
                             class="w-full h-auto object-cover" loading="lazy" width="700" height="520" />
                    </div>
                    <div class="absolute -bottom-4 -left-4 sm:-left-8 bg-white rounded-2xl shadow-lg p-4 flex items-center gap-3 max-w-[210px] border border-line">
                        <div class="w-9 h-9 bg-navy rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" style="color: var(--brand-accent);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-black text-navy text-[11px] leading-tight">Turning Ideas</p>
                            <p class="text-orange text-[10px] font-semibold leading-tight">Into Digital Reality</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats Bar --}}
    <section class="py-14 md:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 md:gap-10">
                @foreach ($stats as $stat)
                    <div class="reveal text-center">
                        <p class="font-black text-4xl md:text-5xl lg:text-6xl leading-none mb-2 text-navy">{{ $stat['value'] }}</p>
                        <p class="text-sm font-medium text-gray-body">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured Projects --}}
    <section class="py-16 md:py-24 bg-gray-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-12">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-orange font-bold text-sm leading-none" aria-hidden="true">&rarr;</span>
                        <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">Our Work</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-black text-navy">Featured Projects</h2>
                    <p class="text-gray-body mt-2 max-w-sm text-[14px]">
                        A glimpse of the industry-defining products we've built.
                    </p>
                </div>
                <a href="{{ route('portfolio') }}"
                   class="flex-shrink-0 inline-flex items-center gap-1.5 border border-navy text-navy px-5 py-2.5 rounded-full font-bold text-sm hover:bg-navy hover:text-white transition-colors duration-150 self-start sm:self-center">
                    View All &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($featuredProjects as $project)
                    @include('partials.project-card', ['project' => $project])
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    @include('partials.testimonials', ['testimonials' => $testimonials])

    {{-- CTA Banner --}}
    @include('partials.cta-banner', [
        'label' => 'Get Started',
        'title' => "Let's Build Something Amazing Together",
        'description' => "We're ready to design and engineer a premium product that propels your business ahead of the competition.",
        'buttonText' => 'Request Quotation',
    ])
@endsection

