@extends('layouts.app')

@section('title', 'About Us — CodeBrain')

@section('content')
    {{-- About Hero --}}
    <section class="relative overflow-hidden bg-orange-pale">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-20 -right-20 w-[420px] h-[420px] rounded-full opacity-30"
                 style="background: radial-gradient(circle, #0D9488 0%, transparent 70%);"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
            <div class="reveal">
                <div class="flex items-center gap-2 mb-5">
                    <span class="text-orange font-bold text-sm">&rarr;</span>
                    <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">About CodeBrain</span>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-navy leading-[1.05] tracking-tight mb-5 max-w-3xl">
                    We Are Engineers,<br />Designers &amp; Problem Solvers.
                </h1>
                <p class="text-gray-body leading-relaxed max-w-xl mb-10">
                    CodeBrain is a premier digital engineering studio partnering with ambitious companies across Africa and beyond to build mobile apps, web platforms, and digital experiences that drive real business outcomes.
                </p>
                <div class="flex flex-wrap gap-3">
                    <button type="button" data-open-quotation
                            class="inline-flex items-center gap-2 bg-orange text-white px-7 py-3.5 rounded-full font-bold text-sm hover:bg-orange-hover transition-colors cursor-pointer">
                        Request Quotation &rarr;
                    </button>
                    <a href="{{ route('portfolio') }}"
                       class="inline-flex items-center gap-2 border-2 border-navy text-navy px-7 py-3.5 rounded-full font-bold text-sm hover:bg-navy hover:text-white transition-colors">
                        View Our Work
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Our Story --}}
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                <div class="reveal relative">
                    <div class="rounded-2xl overflow-hidden shadow-xl bg-gray-100 aspect-[4/3]">
                        <img src="{{ asset('assets/unsplash-team-800x600.jpg') }}" alt="CodeBrain team collaborating"
                             class="w-full h-full object-cover" loading="lazy" />
                    </div>
                    <div class="absolute -bottom-5 -right-3 sm:-right-6 bg-white rounded-2xl shadow-lg px-5 py-4 border border-line">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-body">Founded</p>
                        <p class="font-black text-navy text-2xl">2019</p>
                        <p class="text-orange text-xs font-semibold">Abuja, Kubwa, Nigeria</p>
                    </div>
                </div>

                <div class="reveal">
                    <div class="flex items-center gap-2 mb-5">
                        <span class="text-orange font-bold text-sm">&rarr;</span>
                        <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">Our Story</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-black text-navy mb-5 leading-tight">
                        Built with Rigour,<br />Trusted Globally
                    </h2>
                    <div class="space-y-4 text-gray-body leading-relaxed">
                        <p>CodeBrain was founded by a dedicated team of software engineers who set out to bridge the gap between deep technical quality and bold, modern design ambition.</p>
                        <p>Today, we have delivered hundreds of projects across mobile apps, enterprise web platforms, and custom API integrations for startups and established brands worldwide.</p>
                        <p>Our studio operates at the intersection of engineering rigour and design craft. Every product we ship is fast, secure, maintainable, and genuinely beautiful.</p>
                    </div>
                    <div class="grid grid-cols-3 gap-4 mt-8 pt-8 border-t border-line">
                        <div>
                            <p class="font-black text-navy text-3xl">5+</p>
                            <p class="text-gray-body text-xs font-medium mt-0.5">Years of Excellence</p>
                        </div>
                        <div>
                            <p class="font-black text-navy text-3xl">350+</p>
                            <p class="text-gray-body text-xs font-medium mt-0.5">Projects Delivered</p>
                        </div>
                        <div>
                            <p class="font-black text-navy text-3xl">20+</p>
                            <p class="text-gray-body text-xs font-medium mt-0.5">Team Members</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Four Principles --}}
    <section class="py-16 md:py-24 bg-gray-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal max-w-2xl mb-14">
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-orange font-bold text-sm">&rarr;</span>
                    <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">What Drives Us</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-black text-navy leading-tight">
                    Four Principles We Never<br />Compromise On
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['title' => 'Excellence', 'desc' => 'We set the bar high in everything we build — clean code, polished interfaces, and products that hold up under real-world pressure.'],
                    ['title' => 'Innovation', 'desc' => 'We stay ahead of the curve by continuously adopting modern frameworks, architectures, and design patterns that give our clients an edge.'],
                    ['title' => 'Integrity', 'desc' => 'Transparent pricing, honest timelines, and no surprises. We operate with full accountability at every stage of your project.'],
                    ['title' => 'Impact', 'desc' => 'Every product we build is engineered to move your business forward — measurable outcomes, not just deliverables.'],
                ] as $val)
                    <article class="reveal bg-white rounded-2xl p-6 h-full border border-line hover:shadow-md transition-shadow">
                        <div class="w-11 h-11 bg-orange/10 text-orange rounded-xl flex items-center justify-center mb-5 font-black">
                            &diams;
                        </div>
                        <h3 class="font-black text-navy text-base mb-2">{{ $val['title'] }}</h3>
                        <p class="text-gray-body text-sm leading-relaxed">{{ $val['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- The Team --}}
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal max-w-2xl mb-14">
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-orange font-bold text-sm">&rarr;</span>
                    <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">The Team</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-black text-navy leading-tight">
                    The People Behind<br />the Products
                </h2>
                <p class="text-gray-body mt-3 leading-relaxed max-w-lg">
                    A tight-knit crew of senior engineers, product designers, and delivery specialists &mdash; each one hired for both technical depth and collaborative spirit.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($team as $member)
                    <article class="reveal group bg-white border border-line rounded-2xl overflow-hidden hover:shadow-md transition-shadow">
                        <div class="aspect-[4/3] overflow-hidden bg-gray-100">
                            <img src="{{ asset(ltrim($member['photo'], '/')) }}" alt="{{ $member['name'] }}"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                 style="object-position: {{ $member['photoPosition'] ?? 'center top' }};" loading="lazy" />
                        </div>
                        <div class="p-5">
                            <h3 class="font-black text-navy text-base leading-tight">{{ $member['name'] }}</h3>
                            <p class="text-orange text-xs font-bold uppercase tracking-wider mt-0.5 mb-2">{{ $member['role'] }}</p>
                            <p class="text-gray-body text-sm leading-relaxed">{{ $member['bio'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6-Step Delivery Process --}}
    <section class="py-16 md:py-24 bg-navy overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal max-w-2xl mb-14">
                <div class="flex items-center gap-2 mb-4">
                    <span class="font-bold text-sm" style="color: var(--brand-accent);">&rarr;</span>
                    <span class="font-semibold text-[11px] tracking-[0.18em] uppercase" style="color: var(--brand-accent);">How We Work</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-black text-white leading-tight">
                    Our Proven 6-Step<br />Delivery Process
                </h2>
                <p class="text-white/55 mt-3 leading-relaxed">
                    Every engagement follows the same rigorous, transparent framework &mdash; so you always know where your project stands.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-px bg-white/10 rounded-3xl overflow-hidden">
                @foreach ($steps as $s)
                    <div class="reveal bg-navy p-7 h-full">
                        <div class="flex items-start gap-4 mb-4">
                            <span class="font-black text-5xl leading-none select-none" style="color: rgba(250,204,21,0.32);">{{ $s['step'] }}</span>
                            <div class="w-10 h-10 bg-orange/10 rounded-xl flex items-center justify-center flex-shrink-0 mt-1" style="color: var(--brand-accent);">
                                &rarr;
                            </div>
                        </div>
                        <h3 class="font-black text-white text-base mb-2">{{ $s['title'] }}</h3>
                        <p class="text-white/55 text-sm leading-relaxed">{{ $s['description'] }}</p>
                    </div>
                @endforeach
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

    {{-- Why Choose CodeBrain --}}
    <section class="py-16 md:py-24 bg-gray-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                <div class="reveal">
                    <div class="flex items-center gap-2 mb-5">
                        <span class="text-orange font-bold text-sm">&rarr;</span>
                        <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">Why Choose CodeBrain</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-black text-navy mb-6 leading-tight">
                        Engineering Depth.<br />Design Ambition.<br />Real Accountability.
                    </h2>
                    <div class="space-y-4">
                        @foreach ([
                            'Senior-level engineers on every project — no juniors unsupervised',
                            'Dedicated project manager providing weekly progress reports',
                            'Source code ownership transferred to you at project completion',
                            'Post-launch support included in every engagement package',
                            'NDA-ready and GDPR-compliant development practices',
                            'Agile sprints with client-facing demos every two weeks',
                        ] as $reason)
                            <div class="flex items-start gap-3">
                                <span class="text-orange font-bold mt-0.5">&check;</span>
                                <span class="text-gray-body text-sm leading-relaxed">{{ $reason }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="reveal relative">
                    <div class="rounded-2xl overflow-hidden shadow-xl bg-gray-100">
                        <img src="{{ asset('assets/unsplash-code-700x520.jpg') }}" alt="Developer coding on a laptop"
                             class="w-full h-auto object-cover" loading="lazy" width="700" height="520" />
                    </div>
                    <div class="absolute top-4 -left-4 sm:-left-8 bg-white rounded-2xl shadow-lg px-5 py-4 border border-line">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-body mb-1">Client Satisfaction</p>
                        <div class="flex items-baseline gap-1">
                            <span class="font-black text-navy text-3xl">5.0</span>
                            <span class="text-orange text-sm font-bold">/5.0</span>
                        </div>
                        <div class="flex gap-0.5 mt-1">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="w-3.5 h-3.5" style="color: var(--brand-accent); fill: var(--brand-accent);" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.cta-banner', [
        'label' => 'Start a Conversation',
        'title' => 'Ready to Build Something Remarkable?',
        'description' => 'Request a no-obligation quotation and our engineering team will reach out within 24 hours.',
        'buttonText' => 'Request Quotation',
    ])
@endsection

