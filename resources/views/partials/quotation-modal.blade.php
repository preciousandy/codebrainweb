<div id="quotation-modal" class="fixed inset-0 z-[200] hidden flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="absolute inset-0 bg-navy/70 backdrop-blur-sm" data-close-quotation aria-hidden="true"></div>
    <div class="relative z-10 w-full max-w-2xl bg-white rounded-3xl shadow-2xl flex flex-col max-h-[92vh]" style="animation: modalIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) both;">
        <div class="flex items-start justify-between px-7 pt-7 pb-5 border-b border-line flex-shrink-0">
            <div>
                <div class="inline-flex items-center gap-2 mb-2">
                    <span class="w-7 h-7 rounded-lg bg-navy flex items-center justify-center text-xs font-black">
                        <span style="color: var(--brand-accent);">C</span><span class="text-orange">B</span>
                    </span>
                    <span class="font-black text-navy text-sm tracking-tight">Code<span class="text-orange">Brain</span></span>
                </div>
                <h2 id="modal-title" class="font-black text-navy text-2xl">Request a Quotation</h2>
                <p class="text-gray-body text-sm mt-0.5">Tell us about your project &mdash; we respond within 24 hours.</p>
            </div>
            <button type="button" data-close-quotation
                    class="p-2 hover:bg-gray-100 rounded-xl transition-colors text-gray-body hover:text-navy flex-shrink-0 ml-4"
                    aria-label="Close modal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="overflow-y-auto flex-1">
            <div id="quotation-form-wrap">
                <form id="quotation-form" action="{{ route('quotation.submit') }}" method="POST" class="px-7 py-7 space-y-5">
                    @csrf
                    <div id="quotation-error" class="hidden p-3.5 rounded-xl bg-red-50 border border-red-300 text-red-500 text-xs font-semibold"></div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="flex flex-col gap-1.5">
                            <label class="text-navy font-semibold text-[13px]">Full Name <span class="text-orange">*</span></label>
                            <input type="text" name="name" required placeholder="Chinedu Okafor"
                                   class="w-full px-4 py-3 rounded-xl border border-line text-sm text-navy bg-white placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-orange" />
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-navy font-semibold text-[13px]">Email Address <span class="text-orange">*</span></label>
                            <input type="email" name="email" required placeholder="chinedu@example.com"
                                   class="w-full px-4 py-3 rounded-xl border border-line text-sm text-navy bg-white placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-orange" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="flex flex-col gap-1.5">
                            <label class="text-navy font-semibold text-[13px]">Phone Number <span class="text-orange">*</span></label>
                            <input type="tel" name="phone" required placeholder="+234 811 234 5678"
                                   class="w-full px-4 py-3 rounded-xl border border-line text-sm text-navy bg-white placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-orange" />
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-navy font-semibold text-[13px]">Company Name</label>
                            <input type="text" name="company" placeholder="Glow Skincare Ltd."
                                   class="w-full px-4 py-3 rounded-xl border border-line text-sm text-navy bg-white placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-orange" />
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-navy font-semibold text-[13px]">Service Required <span class="text-orange">*</span></label>
                        <select name="service" required
                                class="w-full px-4 py-3 rounded-xl border border-line text-sm text-navy bg-white focus:outline-none focus:ring-2 focus:ring-orange">
                            <option value="">Select a service...</option>
                            <option>Mobile App Development</option>
                            <option>Web Development</option>
                            <option>UI/UX Design</option>
                            <option>E-Commerce Solutions</option>
                            <option>API Integration</option>
                            <option>Maintenance &amp; Support</option>
                            <option>Consulting</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="flex flex-col gap-1.5">
                            <label class="text-navy font-semibold text-[13px]">Project Budget</label>
                            <select name="budget"
                                    class="w-full px-4 py-3 rounded-xl border border-line text-sm text-navy bg-white focus:outline-none focus:ring-2 focus:ring-orange">
                                <option value="">Select budget range...</option>
                                <option>Under $2,000</option>
                                <option>$2,000 – $5,000</option>
                                <option>$5,000 – $10,000</option>
                                <option>$10,000 – $25,000</option>
                                <option>$25,000+</option>
                                <option>Let's Discuss</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-navy font-semibold text-[13px]">Preferred Timeline</label>
                            <select name="timeline"
                                    class="w-full px-4 py-3 rounded-xl border border-line text-sm text-navy bg-white focus:outline-none focus:ring-2 focus:ring-orange">
                                <option value="">Select timeline...</option>
                                <option>Less than 1 month</option>
                                <option>1 – 3 months</option>
                                <option>3 – 6 months</option>
                                <option>6+ months</option>
                                <option>Ongoing / Retainer</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-navy font-semibold text-[13px]">Project Description <span class="text-orange">*</span></label>
                        <textarea name="description" rows="4" required
                                  placeholder="Describe what you'd like to build, key features, target audience, and any specific technical requirements..."
                                  class="w-full px-4 py-3 rounded-xl border border-line text-sm text-navy bg-white placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-orange resize-none"></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-1 gap-4 flex-wrap">
                        <p class="text-xs text-gray-body">Your information is private and never shared with third parties.</p>
                        <button type="submit"
                                class="flex-shrink-0 bg-orange text-white px-8 py-3.5 rounded-full font-bold text-sm hover:bg-orange-hover transition-colors cursor-pointer">
                            Submit Request &rarr;
                        </button>
                    </div>
                </form>
            </div>

            <div id="quotation-success-wrap" class="hidden flex flex-col items-center justify-center text-center py-14 px-8">
                <div class="w-16 h-16 bg-orange-pale border border-orange/25 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-orange" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>
                <h3 class="font-black text-navy text-2xl mb-3">Quotation Sent!</h3>
                <p class="text-gray-body text-sm leading-relaxed mb-8 max-w-sm">
                    Thank you for reaching out to CodeBrain. An engineer will review your project details and respond within 24 business hours.
                </p>
                <button type="button" data-close-quotation
                        class="bg-orange text-white px-8 py-3.5 rounded-full font-bold text-sm hover:bg-orange-hover transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

