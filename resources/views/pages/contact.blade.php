@extends('layouts.app')

@section('title', 'Contact Us — CodeBrain')

@section('content')
    {{-- Contact Hero --}}
    <section class="relative overflow-hidden bg-orange-pale">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-16 -right-16 w-[360px] h-[360px] rounded-full opacity-30"
                 style="background: radial-gradient(circle, #0D9488 0%, transparent 70%);"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
            <div class="reveal">
                <div class="flex items-center gap-2 mb-5">
                    <span class="text-orange font-bold text-sm">&rarr;</span>
                    <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">Contact Us</span>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-navy leading-[1.04] tracking-tight mb-5 max-w-2xl">
                    Let's Build Something <span class="text-orange">Amazing Together</span>
                </h1>
                <p class="text-gray-body leading-relaxed max-w-lg text-[15px]">
                    Have a game-changing product in mind? Reach out to CodeBrain. Our engineers, designers, and consultants are ready to accelerate your tech roadmap.
                </p>
            </div>
        </div>
    </section>

    {{-- Contact Info & Form --}}
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16">
                <div class="reveal">
                    <div class="flex items-center gap-2 mb-5">
                        <span class="text-orange font-bold text-sm">&rarr;</span>
                        <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">Get In Touch</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-black text-navy mb-4 leading-tight">
                        We'd Love to Hear From You
                    </h2>
                    <p class="text-gray-body mb-10 leading-relaxed text-[15px]">
                        Whether you need full-lifecycle product development, staff augmentation, or dedicated technical maintenance, we provide seamless execution with full transparency.
                    </p>

                    <div class="space-y-5 mb-10">
                        @foreach ([
                            ['label' => 'Phone', 'value' => '08089989469', 'href' => 'tel:08089989469', 'external' => false],
                            ['label' => 'WhatsApp', 'value' => 'Chat on WhatsApp (08089989469)', 'href' => 'https://wa.me/2348089989469', 'external' => true],
                            ['label' => 'Email', 'value' => 'codezglobal@gmail.com', 'href' => 'mailto:codezglobal@gmail.com', 'external' => false],
                            ['label' => 'Headquarters', 'value' => 'Abuja, Kubwa, Nigeria', 'href' => null, 'external' => false],
                            ['label' => 'Business Hours', 'value' => 'Monday – Friday, 9:00 AM – 6:00 PM WAT', 'href' => null, 'external' => false],
                        ] as $info)
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 bg-orange/10 rounded-xl flex items-center justify-center text-orange flex-shrink-0 font-bold">
                                    @if ($info['label'] === 'WhatsApp')
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 448 512"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
                                    @else
                                        &bull;
                                    @endif
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-gray-body mb-0.5">{{ $info['label'] }}</p>
                                    @if ($info['href'])
                                        <a href="{{ $info['href'] }}" @if($info['external']) target="_blank" rel="noopener noreferrer" @endif class="text-navy font-semibold text-sm hover:text-orange transition-colors">{{ $info['value'] }}</a>
                                    @else
                                        <p class="text-navy font-semibold text-sm">{{ $info['value'] }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="reveal">
                    <div class="bg-white border border-line rounded-2xl p-6 sm:p-8 shadow-sm">
                        @if (session('contact_success'))
                            <div class="flex flex-col items-center justify-center text-center py-12 px-4">
                                <div class="w-16 h-16 bg-orange-pale border border-orange/25 rounded-2xl flex items-center justify-center mb-5">
                                    <svg class="w-8 h-8 text-orange" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                </div>
                                <h3 class="font-black text-navy text-2xl mb-3">Message Sent!</h3>
                                <p class="text-gray-body text-sm leading-relaxed mb-8 max-w-xs">
                                    Thank you for reaching out. An engineer from CodeBrain will get back to you within 24 hours.
                                </p>
                                <a href="{{ route('contact') }}"
                                   class="bg-orange text-white px-7 py-3 rounded-full font-bold text-sm hover:bg-orange-hover transition-colors">
                                    Send Another Message
                                </a>
                            </div>
                        @else
                            <h2 class="font-black text-navy text-xl mb-1.5">Send Us a Message</h2>
                            <p class="text-gray-body text-sm mb-7">One of our engineers will contact you within 24 hours.</p>

                            @if ($errors->any())
                                <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-300 text-red-500 text-xs font-semibold">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-navy font-semibold text-[13px]">Full Name <span class="text-orange">*</span></label>
                                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Chinedu Okafor"
                                               class="w-full px-4 py-3 rounded-xl border border-line text-[14px] text-navy bg-white placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-orange" />
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-navy font-semibold text-[13px]">Email Address <span class="text-orange">*</span></label>
                                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="chinedu@example.com"
                                               class="w-full px-4 py-3 rounded-xl border border-line text-[14px] text-navy bg-white placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-orange" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-navy font-semibold text-[13px]">Phone Number <span class="text-orange">*</span></label>
                                        <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="+234 811 234 5678"
                                               class="w-full px-4 py-3 rounded-xl border border-line text-[14px] text-navy bg-white placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-orange" />
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-navy font-semibold text-[13px]">Company Name</label>
                                        <input type="text" name="company" value="{{ old('company') }}" placeholder="Glow Skincare Ltd."
                                               class="w-full px-4 py-3 rounded-xl border border-line text-[14px] text-navy bg-white placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-orange" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-navy font-semibold text-[13px]">Service Required <span class="text-orange">*</span></label>
                                        <select name="service" required
                                                class="w-full px-4 py-3 rounded-xl border border-line text-[14px] text-navy bg-white focus:outline-none focus:ring-2 focus:ring-orange">
                                            <option value="">Select service...</option>
                                            @foreach (['Mobile App Development', 'Web Development', 'UI/UX Design', 'E-Commerce Solutions', 'Maintenance & Support', 'Consulting'] as $opt)
                                                <option value="{{ $opt }}" {{ old('service') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-navy font-semibold text-[13px]">Project Budget</label>
                                        <select name="budget"
                                                class="w-full px-4 py-3 rounded-xl border border-line text-[14px] text-navy bg-white focus:outline-none focus:ring-2 focus:ring-orange">
                                            <option value="">Select budget...</option>
                                            @foreach (['Under $2,000', '$2,000 – $5,000', '$5,000 – $10,000', '$10,000 – $25,000', '$25,000+', "Let's Discuss"] as $opt)
                                                <option value="{{ $opt }}" {{ old('budget') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-navy font-semibold text-[13px]">Project Details <span class="text-orange">*</span></label>
                                    <textarea name="details" rows="4" required
                                              placeholder="Describe what you'd like to build, key features, target audience..."
                                              class="w-full px-4 py-3 rounded-xl border border-line text-[14px] text-navy bg-white placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-orange resize-none">{{ old('details') }}</textarea>
                                </div>

                                <button type="submit"
                                        class="w-full bg-orange text-white py-4 rounded-full font-bold text-sm hover:bg-orange-hover transition-colors cursor-pointer">
                                    Send Message &rarr;
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Map Section --}}
    <section id="map" class="py-16 md:py-24 bg-orange-pale">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl overflow-hidden border border-line shadow-sm h-72 md:h-96 bg-gray-200">
                <iframe title="CodeBrain location - Kubwa, Abuja, Nigeria"
                        src="https://www.google.com/maps?q=Kubwa,+Abuja,+Nigeria&z=13&output=embed"
                        class="w-full h-full border-0" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
            <a href="https://www.google.com/maps/search/?api=1&query=Kubwa,+Abuja,+Nigeria" target="_blank" rel="noopener noreferrer"
               class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-navy hover:text-orange transition-colors">
                Open in Google Maps &rarr;
            </a>
        </div>
    </section>

    {{-- FAQ Accordion --}}
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal text-center mb-12">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="text-orange font-bold text-sm">&rarr;</span>
                    <span class="text-orange font-semibold text-[11px] tracking-[0.18em] uppercase">FAQ</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-black text-navy mb-4">Common Questions</h2>
                <p class="text-gray-body text-[15px]">Swift answers to the questions we hear most from clients.</p>
            </div>

            <div class="space-y-2.5">
                @foreach ($faqs as $idx => $faq)
                    <div class="faq-item border rounded-2xl overflow-hidden transition-colors duration-200 {{ $idx === 0 ? 'border-orange/25 bg-orange-pale' : 'border-line bg-white' }}">
                        <button type="button"
                                class="faq-toggle w-full flex items-center justify-between px-6 py-4 text-left gap-4 cursor-pointer"
                                aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                            <span class="font-bold text-navy text-[14px] md:text-[15px]">{{ $faq['q'] }}</span>
                            <span class="faq-icon text-orange font-bold text-lg leading-none">{{ $idx === 0 ? '−' : '+' }}</span>
                        </button>
                        <div class="faq-body px-6 pb-5 text-gray-body text-sm leading-relaxed {{ $idx === 0 ? '' : 'hidden' }}">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.cta-banner', [
        'label' => 'Ready to Start?',
        'title' => "Let's Turn Your Ideas into Reality",
        'description' => 'Request a quotation and our team will reach out within 24 hours.',
        'buttonText' => 'Request Quotation',
    ])
@endsection

@push('scripts')
<script>
    (function () {
        const items = document.querySelectorAll('.faq-item');
        items.forEach((item) => {
            const btn = item.querySelector('.faq-toggle');
            const body = item.querySelector('.faq-body');
            const icon = item.querySelector('.faq-icon');
            btn.addEventListener('click', () => {
                const isOpen = !body.classList.contains('hidden');
                items.forEach((other) => {
                    other.querySelector('.faq-body').classList.add('hidden');
                    other.querySelector('.faq-icon').textContent = '+';
                    other.querySelector('.faq-toggle').setAttribute('aria-expanded', 'false');
                    other.classList.remove('border-orange/25', 'bg-orange-pale');
                    other.classList.add('border-line', 'bg-white');
                });
                if (!isOpen) {
                    body.classList.remove('hidden');
                    icon.textContent = '−';
                    btn.setAttribute('aria-expanded', 'true');
                    item.classList.add('border-orange/25', 'bg-orange-pale');
                    item.classList.remove('border-line', 'bg-white');
                }
            });
        });
    })();
</script>
@endpush

