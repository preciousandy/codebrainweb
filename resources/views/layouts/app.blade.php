<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'CodeBrain — Mobile Apps, Websites & Digital Engineering')</title>
    <meta name="description" content="@yield('meta_description', 'CodeBrain crafts modern, fast, scalable mobile apps, custom web platforms, and UI/UX experiences that help ambitious businesses grow.')" />
    <link rel="stylesheet" href="{{ asset('assets/index-C0Lj0Pnb.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/theme.css') }}" />
    <style>
        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94), transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .reveal.reveal-visible {
            opacity: 1;
            transform: none;
        }
        body.modal-open {
            overflow: hidden;
        }
        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.95) translateY(16px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
    </style>
</head>
<body class="bg-white text-navy antialiased">

    {{-- Top Announcement Bar --}}
    <div class="bg-navy/95 border-b border-white/5 hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between py-2">
            <span class="font-bold text-[11px] tracking-[0.2em] uppercase" style="color: var(--brand-accent);">
                Innovate &middot; Build &middot; Grow
            </span>
            <span class="text-white/50 text-[11px] tracking-wide">
                CodeBrain Digital Engineering Studio
                <span class="mx-2 text-white/20">&middot;</span>
                <span class="text-white/80 font-semibold">Web &middot; Mobile &middot; AI</span>
            </span>
        </div>
    </div>

    {{-- Sticky Navbar --}}
    <header id="site-header" class="sticky top-0 z-50 bg-white border-b border-line transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16 md:h-[72px]">
            {{-- Brand Wordmark --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 flex-shrink-0 min-w-0 group" aria-label="CodeBrain home">
                <span class="w-10 h-10 rounded-xl bg-navy flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform">
                    <span class="font-black text-lg tracking-tighter" style="color: var(--brand-accent);">C</span><span class="font-black text-lg tracking-tighter text-orange">B</span>
                </span>
                <div class="leading-none">
                    <span class="block font-black text-navy text-xl tracking-tight">Code<span class="text-orange">Brain</span></span>
                    <span class="block text-[9px] font-bold uppercase tracking-[0.22em] text-gray-body mt-0.5">Tech Studio</span>
                </div>
            </a>

            {{-- Desktop Nav --}}
            <nav class="hidden md:flex items-center gap-6 lg:gap-8" aria-label="Primary navigation">
                @php
                    $navItems = [
                        ['label' => 'Home', 'route' => 'home', 'url' => route('home')],
                        ['label' => 'Services', 'route' => null, 'url' => route('home') . '#services'],
                        ['label' => 'Portfolio', 'route' => 'portfolio', 'url' => route('portfolio')],
                        ['label' => 'About', 'route' => 'about', 'url' => route('about')],
                        ['label' => 'Contact', 'route' => 'contact', 'url' => route('contact')],
                    ];
                @endphp
                @foreach ($navItems as $item)
                    @php
                        $isActive = $item['route'] && (request()->routeIs($item['route']) || ($item['route'] === 'portfolio' && request()->routeIs('case-study')));
                    @endphp
                    <a href="{{ $item['url'] }}"
                       class="relative text-[13px] lg:text-sm font-semibold transition-colors duration-150 pb-0.5 {{ $isActive ? 'text-orange' : 'text-navy hover:text-orange' }}">
                        {{ $item['label'] }}
                        @if ($isActive)
                            <span class="absolute -bottom-1 left-0 right-0 h-[2px] bg-orange rounded-full"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            {{-- CTA & Mobile Toggle --}}
            <div class="flex items-center gap-3">
                <button type="button" data-open-quotation
                        class="hidden md:inline-flex items-center gap-1.5 bg-orange text-white px-5 py-2.5 rounded-full text-[13px] font-bold hover:bg-orange-hover transition-colors duration-150 whitespace-nowrap cursor-pointer">
                    Request Quotation
                </button>
                <button type="button" id="mobile-menu-toggle"
                        class="md:hidden p-2 -mr-1 text-navy rounded-xl hover:bg-gray-100 transition-colors"
                        aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
                    <svg id="icon-menu-open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="icon-menu-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Nav Drawer --}}
        <div id="mobile-menu" class="md:hidden hidden border-t border-line bg-white px-4 pb-6 pt-3">
            <nav aria-label="Mobile navigation">
                <div class="space-y-1 mb-4">
                    @foreach ($navItems as $item)
                        @php
                            $isActive = $item['route'] && request()->routeIs($item['route']);
                        @endphp
                        <a href="{{ $item['url'] }}"
                           class="block w-full text-left py-3 px-3 rounded-xl text-[15px] font-semibold transition-colors {{ $isActive ? 'text-orange bg-orange-pale' : 'text-navy hover:bg-gray-50' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>
                <button type="button" data-open-quotation
                        class="w-full bg-orange text-white py-3.5 rounded-full font-bold text-sm hover:bg-orange-hover transition-colors">
                    Request Quotation
                </button>
            </nav>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-navy text-white" aria-label="Site footer">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="sm:col-span-2 lg:col-span-1">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-5 group" aria-label="CodeBrain home">
                        <span class="w-10 h-10 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center">
                            <span class="font-black text-lg tracking-tighter" style="color: var(--brand-accent);">C</span><span class="font-black text-lg tracking-tighter text-orange">B</span>
                        </span>
                        <div class="leading-none">
                            <span class="block font-black text-white text-xl tracking-tight">Code<span style="color: var(--brand-accent);">Brain</span></span>
                            <span class="block text-[9px] font-bold uppercase tracking-[0.22em] text-white/45 mt-0.5">Tech Studio</span>
                        </div>
                    </a>
                    <p class="text-white/50 text-sm leading-relaxed max-w-xs">
                        Ideas &rsaquo; Apps &rsaquo; Websites &rsaquo; Impact. We bridge complex engineering with breathtaking UI design to help high-growth companies unlock real leverage.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold text-white/80 mb-5 text-[11px] uppercase tracking-[0.18em]">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-white/50 text-sm hover:text-orange transition-colors">Home</a></li>
                        <li><a href="{{ route('home') }}#services" class="text-white/50 text-sm hover:text-orange transition-colors">Services</a></li>
                        <li><a href="{{ route('portfolio') }}" class="text-white/50 text-sm hover:text-orange transition-colors">Portfolio</a></li>
                        <li><a href="{{ route('about') }}" class="text-white/50 text-sm hover:text-orange transition-colors">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="text-white/50 text-sm hover:text-orange transition-colors">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-bold text-white/80 mb-5 text-[11px] uppercase tracking-[0.18em]">Our Services</h3>
                    <ul class="space-y-3 text-white/50 text-sm">
                        <li>Mobile Apps</li>
                        <li>Web Development</li>
                        <li>UI/UX Design</li>
                        <li>Maintenance &amp; Support</li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-bold text-white/80 mb-5 text-[11px] uppercase tracking-[0.18em]">Stay Connected</h3>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <a href="https://wa.me/2348089989469" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="w-9 h-9 rounded-full bg-white/10 hover:bg-orange transition-colors flex items-center justify-center text-white/60 hover:text-white">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
                        </a>
                        <a href="https://www.tiktok.com/@codebrain" target="_blank" rel="noopener noreferrer" aria-label="TikTok" class="w-9 h-9 rounded-full bg-white/10 hover:bg-orange transition-colors flex items-center justify-center text-white/60 hover:text-white">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512"><path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z"/></svg>
                        </a>
                        <a href="#" aria-label="Facebook" class="w-9 h-9 rounded-full bg-white/10 hover:bg-orange transition-colors flex items-center justify-center text-white/60 hover:text-white">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
                        </a>
                        <a href="#" aria-label="LinkedIn" class="w-9 h-9 rounded-full bg-white/10 hover:bg-orange transition-colors flex items-center justify-center text-white/60 hover:text-white">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512"><path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"/></svg>
                        </a>
                        <a href="#" aria-label="YouTube" class="w-9 h-9 rounded-full bg-white/10 hover:bg-orange transition-colors flex items-center justify-center text-white/60 hover:text-white">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 576 512"><path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"/></svg>
                        </a>
                    </div>
                    <ul class="space-y-3 text-sm">
                        <li>
                            <a href="tel:08089989469" class="flex items-start gap-2.5 text-white/50 hover:text-orange transition-colors">
                                <svg class="w-4 h-4 text-orange flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                                08089989469
                            </a>
                        </li>
                        <li>
                            <a href="mailto:codezglobal@gmail.com" class="flex items-start gap-2.5 text-white/50 hover:text-orange transition-colors">
                                <svg class="w-4 h-4 text-orange flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                                codezglobal@gmail.com
                            </a>
                        </li>
                        <li class="flex items-start gap-2.5 text-white/50">
                            <svg class="w-4 h-4 text-orange flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            Abuja, Kubwa, Nigeria
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row justify-between items-center gap-3">
                <p class="text-white/40 text-[12px]">&copy; {{ date('Y') }} CodeBrain Tech Studio. All rights reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="text-white/40 text-[12px] hover:text-white/70 transition-colors">Privacy Policy</a>
                    <a href="#" class="text-white/40 text-[12px] hover:text-white/70 transition-colors">Terms &amp; Conditions</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Floating WhatsApp Button --}}
    <a href="https://wa.me/2348089989469" target="_blank" rel="noopener noreferrer"
       aria-label="Chat on WhatsApp"
       style="position:fixed;bottom:24px;right:24px;z-index:90;width:56px;height:56px;border-radius:9999px;background-color:#25D366;color:#ffffff;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 25px rgba(0,0,0,0.22);transition:transform 0.2s ease;"
       onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
        <svg width="28" height="28" fill="currentColor" viewBox="0 0 448 512" aria-hidden="true">
            <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
        </svg>
    </a>

    {{-- Quotation Modal --}}
    @include('partials.quotation-modal')

    <script>
        (function () {
            // Sticky header shadow
            const header = document.getElementById('site-header');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 24) {
                    header.classList.add('shadow-md');
                } else {
                    header.classList.remove('shadow-md');
                }
            }, { passive: true });

            // Mobile menu toggle
            const menuBtn = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('icon-menu-open');
            const iconClose = document.getElementById('icon-menu-close');
            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', () => {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    menuBtn.setAttribute('aria-expanded', String(!isHidden));
                    iconOpen.classList.toggle('hidden', !isHidden);
                    iconClose.classList.toggle('hidden', isHidden);
                });
            }

            // Scroll reveal animations
            const reveals = document.querySelectorAll('.reveal');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('reveal-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.08 });
                reveals.forEach((el) => observer.observe(el));
            } else {
                reveals.forEach((el) => el.classList.add('reveal-visible'));
            }

            // Quotation modal logic
            const modal = document.getElementById('quotation-modal');
            const formWrap = document.getElementById('quotation-form-wrap');
            const successWrap = document.getElementById('quotation-success-wrap');
            const form = document.getElementById('quotation-form');
            const errorBox = document.getElementById('quotation-error');

            function openModal() {
                if (!modal) return;
                modal.classList.remove('hidden');
                document.body.classList.add('modal-open');
                if (mobileMenu) mobileMenu.classList.add('hidden');
            }
            function closeModal() {
                if (!modal) return;
                modal.classList.add('hidden');
                document.body.classList.remove('modal-open');
                setTimeout(() => {
                    if (formWrap) formWrap.classList.remove('hidden');
                    if (successWrap) successWrap.classList.add('hidden');
                    if (form) form.reset();
                    if (errorBox) errorBox.classList.add('hidden');
                }, 200);
            }

            document.querySelectorAll('[data-open-quotation]').forEach((btn) => {
                btn.addEventListener('click', openModal);
            });
            document.querySelectorAll('[data-close-quotation]').forEach((btn) => {
                btn.addEventListener('click', closeModal);
            });
            window.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });

            if (form) {
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    errorBox.classList.add('hidden');
                    const formData = new FormData(form);
                    try {
                        const res = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: formData,
                        });
                        if (res.ok) {
                            formWrap.classList.add('hidden');
                            successWrap.classList.remove('hidden');
                        } else {
                            const data = await res.json();
                            const firstErr = data.errors ? Object.values(data.errors)[0][0] : 'Please complete all required fields.';
                            errorBox.textContent = firstErr;
                            errorBox.classList.remove('hidden');
                        }
                    } catch {
                        errorBox.textContent = 'Network error. Please try again.';
                        errorBox.classList.remove('hidden');
                    }
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>

