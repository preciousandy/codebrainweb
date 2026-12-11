<?php

namespace App\Http\Controllers;

use App\Mail\QuotationRequestMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SiteController extends Controller
{
    public const QUOTATION_RECIPIENT = 'codezglobal@gmail.com';
    public static function projects(): array
    {
        return [
            [
                'id' => 'may22sim',
                'category' => 'Web Development',
                'categorySlug' => 'web-development',
                'title' => 'May22sim — Virtual SMS Platform',
                'description' => 'An instant virtual SMS verification and digital services platform featuring automated wallet funding, instant SMS number delivery, verified accounts, and secure checkout.',
                'image' => '/assets/may22sim.jpg',
                'tags' => ['Laravel', 'PHP', 'MySQL', 'Wallet API', 'Payment Gateway'],
                'projectType' => 'web',
                'downloadUrl' => null,
                'visitUrl' => 'https://may22sim.com/',
                'availableOnRequest' => false,
                'platform' => 'Web Platform',
                'industry' => 'Digital Services & Telecom',
                'duration' => '2 Months',
            ],
            [
                'id' => 'acctloaded',
                'category' => 'Web Development',
                'categorySlug' => 'web-development',
                'title' => 'Acctloaded — Digital Marketplace',
                'description' => 'A fast digital products and social accounts e-commerce marketplace with automated order fulfillment, instant wallet top-ups, and a streamlined customer dashboard.',
                'image' => '/assets/acctloaded.png',
                'tags' => ['Laravel', 'E-Commerce', 'MySQL', 'Automated Delivery', 'Tailwind CSS'],
                'projectType' => 'web',
                'downloadUrl' => null,
                'visitUrl' => 'https://acctloaded.com/',
                'availableOnRequest' => false,
                'platform' => 'Web Platform',
                'industry' => 'E-Commerce',
                'duration' => '2 Months',
            ],
            [
                'id' => 'robust-digital-agency',
                'category' => 'Web Development',
                'categorySlug' => 'web-development',
                'title' => 'ROBUST — Digital Marketing Agency',
                'description' => 'A premier digital marketing agency platform in Abuja, Nigeria offering CAC business registration, custom websites, social media management, dropshipping, and affiliate marketing.',
                'image' => '/assets/robust.jpg',
                'tags' => ['Web Platform', 'Agency Website', 'SEO', 'Responsive UI', 'Lead Generation'],
                'projectType' => 'web',
                'downloadUrl' => null,
                'visitUrl' => 'https://robust.com.ng/',
                'availableOnRequest' => false,
                'platform' => 'Web Platform',
                'industry' => 'Digital Marketing',
                'duration' => '1 Month',
            ],
            [
                'id' => 'trade-with-the-gs',
                'category' => 'AI & Automation',
                'categorySlug' => 'other',
                'title' => "Trade with The G's — AI Forex Bot",
                'description' => 'An AI-powered Forex trading automation platform where traders customize bots to their own strategy and risk limits, connect MT4/MT5 accounts, test live in demo mode, and control execution with one-tap emergency stop.',
                'image' => '/assets/g-trade.jpg',
                'tags' => ['Next.js', 'AI Trading Bot', 'MT4 / MT5', 'Real-Time Analytics', 'Tailwind CSS'],
                'projectType' => 'web',
                'downloadUrl' => null,
                'visitUrl' => 'https://g-trade-mwhk.vercel.app/',
                'availableOnRequest' => false,
                'platform' => 'Web SaaS',
                'industry' => 'Fintech & Trading',
                'duration' => '3 Months',
            ],
            [
                'id' => 'empowered-services',
                'category' => 'Web Development',
                'categorySlug' => 'web-development',
                'title' => 'Empowered Services — Care & Support Portal',
                'description' => 'A warm, accessible WordPress platform built for a Canadian client, featuring streamlined 1-minute customer intake, caregiver matching, bilingual English/Spanish support, and responsive service directories.',
                'image' => '/assets/empowered-services.png',
                'tags' => ['WordPress', 'Canadian Client', 'Custom UI/UX', 'Bilingual', 'Intake Forms'],
                'projectType' => 'web',
                'downloadUrl' => null,
                'visitUrl' => 'https://empowered-services.org/',
                'availableOnRequest' => false,
                'platform' => 'WordPress Website',
                'industry' => 'Healthcare & Support Services',
                'duration' => '1 Month',
            ],
            [
                'id' => 'nikimac',
                'category' => 'Web Development',
                'categorySlug' => 'web-development',
                'title' => 'Nikimac — Enterprise Transformation & Consulting',
                'description' => 'An executive consulting and corporate leadership WordPress website built for a Canadian client, designed to showcase enterprise strategy, executive coaching, speaking engagements, and consultation booking.',
                'image' => '/assets/nikimac.png',
                'tags' => ['WordPress', 'Canadian Client', 'Executive Brand', 'Consultation Booking', 'SEO'],
                'projectType' => 'web',
                'downloadUrl' => null,
                'visitUrl' => 'https://nikimac.com/',
                'availableOnRequest' => false,
                'platform' => 'WordPress Website',
                'industry' => 'Corporate Consulting & Coaching',
                'duration' => '1 Month',
            ],
            [
                'id' => 'chayah-club',
                'category' => 'Web Development',
                'categorySlug' => 'web-development',
                'title' => 'Chayah! Club — Community & Learning Platform',
                'description' => 'A modern WordPress community and guided learning platform built for a Canadian client, supporting live daily gatherings, member clubs, mastermind groups, VIP access, and user sign-in.',
                'image' => '/assets/chayah-club.png',
                'tags' => ['WordPress', 'Canadian Client', 'Membership', 'Community Platform', 'Responsive UI'],
                'projectType' => 'web',
                'downloadUrl' => null,
                'visitUrl' => 'https://chayah.club/',
                'availableOnRequest' => false,
                'platform' => 'WordPress Website',
                'industry' => 'Community & Education',
                'duration' => '2 Months',
            ],
            [
                'id' => 'funmimo-ai-powered',
                'category' => 'Mobile App',
                'categorySlug' => 'mobile-apps',
                'title' => 'Funmimo: AI Powered App',
                'description' => 'An AI-powered mobile application that revolutionizes the way users interact with digital services through conversational AI, automated task assistants, and smart workflows.',
                'image' => '/assets/funmimo-WU4rIGX_.png',
                'tags' => ['React Native', 'AI Model', 'Node.js', 'Redis', 'BullMQ', 'Supabase'],
                'projectType' => 'mobile',
                'downloadUrl' => 'https://funmimo.com',
                'visitUrl' => null,
                'availableOnRequest' => false,
                'platform' => 'iOS & Android',
                'industry' => 'AI & Productivity',
                'duration' => '4 Months',
            ],
            [
                'id' => 'kruviq-storefront',
                'category' => 'Web Development',
                'categorySlug' => 'web-development',
                'title' => 'Kruviq Online Storefront',
                'description' => 'Build your storefront, upload products, and receive customer orders directly. Manage everything from a comprehensive dashboard that feels as polished as the store you are building.',
                'image' => '/assets/kruviq-xXXXLtYP.png',
                'tags' => ['React', 'Next.js', 'MongoDB', 'Paystack', 'Tailwind CSS'],
                'projectType' => 'web',
                'downloadUrl' => null,
                'visitUrl' => 'https://kruviq.vercel.app',
                'availableOnRequest' => false,
                'platform' => 'Web Application',
                'industry' => 'E-Commerce',
                'duration' => '3 Months',
            ],
            [
                'id' => 'sodate-dating-app',
                'category' => 'Mobile App',
                'categorySlug' => 'mobile-apps',
                'title' => 'Sodate Dating App',
                'description' => 'A next-generation mobile dating and social connection platform with geolocation matching, encrypted instant messaging, and intelligent profile matchmaking algorithms.',
                'image' => '/assets/date-DfM4kO3x.png',
                'tags' => ['React Native', 'WebSockets', 'Node.js', 'PostgreSQL', 'Redis'],
                'projectType' => 'mobile',
                'downloadUrl' => null,
                'visitUrl' => null,
                'availableOnRequest' => true,
                'platform' => 'iOS & Android',
                'industry' => 'Social & Lifestyle',
                'duration' => '4 Months',
            ],
            [
                'id' => 'zuri-professionals',
                'category' => 'Mobile App',
                'categorySlug' => 'mobile-apps',
                'title' => 'Zuri Professionals App',
                'description' => 'A verified professional networking and on-demand services marketplace app connecting clients with vetted industry experts and consultants in real time.',
                'image' => '/assets/zuri-CB8hwm14.png',
                'tags' => ['Flutter', 'Firebase', 'Node.js', 'PostgreSQL', 'AWS'],
                'projectType' => 'mobile',
                'downloadUrl' => null,
                'visitUrl' => null,
                'availableOnRequest' => true,
                'platform' => 'iOS & Android',
                'industry' => 'Professional Services',
                'duration' => '3 Months',
            ],
            [
                'id' => 'kruviq-creator',
                'category' => 'Web Development',
                'categorySlug' => 'web-development',
                'title' => 'Kruviq Creator - Formerly Socialsky',
                'description' => 'An all-in-one creator economy platform empowering content creators with digital storefronts, audience engagement tools, subscription passes, and monetization channels.',
                'image' => '/assets/socialsky-UORPBpFp.png',
                'tags' => ['Next.js', 'TypeScript', 'Paystack', 'Stripe', 'Tailwind CSS'],
                'projectType' => 'web',
                'downloadUrl' => null,
                'visitUrl' => null,
                'availableOnRequest' => true,
                'platform' => 'Web Platform',
                'industry' => 'Creator Economy',
                'duration' => '3 Months',
            ],
            [
                'id' => 'storewa-whatsapp',
                'category' => 'Web Development',
                'categorySlug' => 'web-development',
                'title' => 'Storewa - Online Store to WhatsApp',
                'description' => 'A high-conversion online store builder that automatically converts online product orders into WhatsApp chats, simplifying checkout and sales for merchants.',
                'image' => '/assets/store-knhhgNjA.png',
                'tags' => ['React', 'WhatsApp Cloud API', 'Node.js', 'MongoDB', 'Paystack'],
                'projectType' => 'web',
                'downloadUrl' => null,
                'visitUrl' => 'https://storewa.vercel.app',
                'availableOnRequest' => false,
                'platform' => 'Web Platform',
                'industry' => 'Social Commerce',
                'duration' => '2 Months',
            ],
            [
                'id' => 'swiftpay-mfb',
                'category' => 'Mobile App',
                'categorySlug' => 'mobile-apps',
                'title' => 'Swiftpay MFB',
                'description' => 'A secure, licensed microfinance banking mobile app offering lightning-fast money transfers, high-yield savings plans, utility payments, and biometric authentication security.',
                'image' => '/assets/swift-BEW5jnXX.png',
                'tags' => ['React Native', 'Fintech API', 'Node.js', 'PostgreSQL', 'Biometrics'],
                'projectType' => 'mobile',
                'downloadUrl' => 'https://swiftpaymfb.com',
                'visitUrl' => null,
                'availableOnRequest' => false,
                'platform' => 'iOS & Android',
                'industry' => 'Fintech & Banking',
                'duration' => '5 Months',
            ],
            [
                'id' => 'androma-autonomous-agent',
                'category' => 'AI & Automation',
                'categorySlug' => 'other',
                'title' => 'Androma Autonomous Agent',
                'description' => 'An enterprise-grade autonomous AI agent system designed to plan, orchestrate, and execute complex multi-step workflows, research pipelines, and business automations.',
                'image' => '/assets/androma-BWW3HKJ_.png',
                'tags' => ['Python', 'FastAPI', 'LLM Orchestration', 'Vector DB', 'Docker'],
                'projectType' => 'web',
                'downloadUrl' => null,
                'visitUrl' => null,
                'availableOnRequest' => true,
                'platform' => 'Cloud Platform',
                'industry' => 'AI & Automation',
                'duration' => '4 Months',
            ],
            [
                'id' => 'proposal-ai-generator',
                'category' => 'Web Development',
                'categorySlug' => 'web-development',
                'title' => 'Proposal AI Generator',
                'description' => 'An intelligent SaaS platform that generates customized, persuasive business proposals, RFP responses, and pitch presentations in seconds using advanced AI models.',
                'image' => '/assets/proposal-CdfajcVm.png',
                'tags' => ['Next.js', 'OpenAI API', 'TypeScript', 'Tailwind CSS', 'PDF Generation'],
                'projectType' => 'web',
                'downloadUrl' => null,
                'visitUrl' => 'https://proposal-pro-ashen.vercel.app',
                'availableOnRequest' => false,
                'platform' => 'Web SaaS',
                'industry' => 'Business Productivity',
                'duration' => '2 Months',
            ],
        ];
    }

    public static function testimonials(): array
    {
        return [
            [
                'quote' => 'CodeBrain built our complete logistics and mobile ordering system on schedule. Their technical competence, proactive security practices, and deep engineering capabilities are truly world-class.',
                'name' => 'Oluwapelumi Adekunle',
                'role' => 'CTO, The Hair Muse',
                'avatar' => '/assets/muse-CgOU7QJj.jpeg',
                'rating' => 5,
            ],
            [
                'quote' => 'Our custom e-commerce platform built by CodeBrain has transformed how we sell. Fast checkout flows, gorgeous visuals, and zero downtime since launching last year.',
                'name' => 'Segun Melody',
                'role' => 'Founder, Sammy Foods',
                'avatar' => '/assets/sam-BMy6bLSN.jpeg',
                'rating' => 5,
            ],
            [
                'quote' => 'When you build financial tech products, stability is key. CodeBrain delivered a secure, lightning-fast cross-border payments app that scaled effortlessly to thousands of active users.',
                'name' => 'Adeagbo Josiah',
                'role' => 'CEO, Kruviq for Creators',
                'avatar' => '/assets/kruviq-CV27NJbF.jpeg',
                'rating' => 5,
            ],
        ];
    }

    public static function stats(): array
    {
        return [
            ['value' => '100+', 'label' => 'Happy Clients'],
            ['value' => '150+', 'label' => 'Mobile Apps Delivered'],
            ['value' => '200+', 'label' => 'Websites Launched'],
            ['value' => '5.0', 'label' => 'Client Satisfaction'],
        ];
    }

    public function home()
    {
        return view('pages.home', [
            'featuredProjects' => array_slice(self::projects(), 0, 4),
            'testimonials' => self::testimonials(),
            'stats' => self::stats(),
        ]);
    }

    public function portfolio()
    {
        return view('pages.portfolio', [
            'projects' => self::projects(),
            'categories' => [
                ['label' => 'All Projects', 'slug' => 'all'],
                ['label' => 'Mobile Apps', 'slug' => 'mobile-apps'],
                ['label' => 'Web Development', 'slug' => 'web-development'],
                ['label' => 'AI & Automation', 'slug' => 'other'],
            ],
            'testimonials' => self::testimonials(),
            'stats' => self::stats(),
        ]);
    }

    public function caseStudy(string $slug)
    {
        $projects = self::projects();
        $project = collect($projects)->firstWhere('id', $slug) ?? $projects[0];

        $gallery = [
            ['src' => '/assets/unsplash-food-360x760.jpg', 'caption' => 'Splash & Onboarding'],
            ['src' => '/assets/unsplash-restaurant-360x760.jpg', 'caption' => 'Home Feed Catalog'],
            ['src' => '/assets/unsplash-dining-360x760.jpg', 'caption' => 'Product & Service Details'],
            ['src' => '/assets/unsplash-payment-360x760.jpg', 'caption' => 'Checkout & Payments'],
            ['src' => '/assets/unsplash-mobile-360x760.jpg', 'caption' => 'Live Tracking Dashboard'],
            ['src' => '/assets/unsplash-portrait-360x760.jpg', 'caption' => 'User Profile & Activity'],
        ];

        return view('pages.case-study', [
            'project' => $project,
            'gallery' => $gallery,
        ]);
    }

    public function about()
    {
        $team = [
            [
                'name' => 'Precious Light Nzekwe',
                'role' => 'Founder & CEO',
                'bio' => 'Visionary product leader with 10+ years in enterprise software and digital transformation.',
                'photo' => '/assets/precious-light-nzekwe.jpg',
                'photoPosition' => 'center 75%',
            ],
            [
                'name' => 'Ifeanyi Nzelu',
                'role' => 'Mobile App Developer',
                'bio' => 'React Native specialist with a passion for buttery-smooth animations and performance.',
                'photo' => '/assets/ifeanyi-nzelu.jpg',
                'photoPosition' => 'center 15%',
            ],
            [
                'name' => 'Victor',
                'role' => 'Backend Engineer',
                'bio' => 'Backend engineer with a focus on scalable Laravel & Node.js platforms and cross-platform APIs.',
                'photo' => '/assets/victor.jpg',
                'photoPosition' => 'center 42%',
            ],
            [
                'name' => 'Fatima Stephen',
                'role' => 'Frontend Web Developer',
                'bio' => 'Frontend web developer focused on crafting responsive, accessible, pixel-perfect web interfaces that delight users.',
                'photo' => '/assets/fatima-stephen.jpg',
            ],
        ];

        $steps = [
            ['step' => '01', 'title' => 'Discovery & Strategy', 'description' => 'We deep-dive into your goals, users, and constraints to define a clear product vision and technical roadmap.'],
            ['step' => '02', 'title' => 'Design & Prototyping', 'description' => 'Our designers craft high-fidelity wireframes and interactive prototypes to validate every user flow before a single line of code is written.'],
            ['step' => '03', 'title' => 'Engineering & Build', 'description' => 'Senior engineers implement your product using modern, tested frameworks — with weekly demos and full transparency throughout.'],
            ['step' => '04', 'title' => 'QA & Testing', 'description' => 'Rigorous manual and automated testing across devices and edge cases ensures nothing ships with defects.'],
            ['step' => '05', 'title' => 'Launch & Deployment', 'description' => 'We handle deployment pipelines, app store submissions, and go-live support — so launch day is smooth, not stressful.'],
            ['step' => '06', 'title' => 'Maintenance & Growth', 'description' => 'Post-launch retainer packages keep your product secure, fast, and evolving in line with your users\' needs.'],
        ];

        return view('pages.about', [
            'team' => $team,
            'steps' => $steps,
            'stats' => self::stats(),
        ]);
    }

    public function contact()
    {
        $faqs = [
            [
                'q' => 'What services does CodeBrain offer?',
                'a' => 'CodeBrain provides end-to-end software engineering including cross-platform iOS and Android mobile app development, high-traffic enterprise web platforms, custom UI/UX design backed by research, and 24/7 post-launch maintenance & support.',
            ],
            [
                'q' => 'How long does a typical project take?',
                'a' => 'Timelines vary based on complexity. A typical mobile app takes 8–16 weeks, while web projects range from 4–12 weeks. During our initial consultation we give you a detailed timeline tailored to your requirements.',
            ],
            [
                'q' => 'What is your pricing model?',
                'a' => 'We offer fixed-price engagements for well-defined projects and time-and-materials arrangements for evolving scopes. After a free discovery call we provide a transparent proposal with no hidden fees.',
            ],
            [
                'q' => 'Do you offer post-launch support?',
                'a' => 'Yes. We provide 24/7 monitoring, security patches, performance optimisation, and feature updates through flexible monthly retainer packages after launch.',
            ],
            [
                'q' => 'How do I get started?',
                'a' => 'Fill out the form on this page or click Request Quotation. We will schedule a free 30-minute discovery call to understand your goals, then prepare a detailed proposal within 48 hours.',
            ],
        ];

        return view('pages.contact', [
            'faqs' => $faqs,
        ]);
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'phone' => 'required|string|max:40',
            'company' => 'nullable|string|max:120',
            'service' => 'required|string|max:120',
            'budget' => 'nullable|string|max:80',
            'details' => 'required|string|max:3000',
        ]);

        try {
            Mail::to(self::QUOTATION_RECIPIENT)->send(
                new QuotationRequestMail($validated, 'Contact Message')
            );
        } catch (\Throwable $e) {
            Log::error('Failed to send contact email: ' . $e->getMessage(), $validated);
            return back()
                ->withInput()
                ->withErrors(['mail' => 'Unable to send email right now. Please check your SMTP settings in .env or reach us on WhatsApp.']);
        }

        return redirect()->route('contact')->with('contact_success', true);
    }

    public function submitQuotation(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'phone' => 'required|string|max:40',
            'company' => 'nullable|string|max:120',
            'service' => 'required|string|max:120',
            'budget' => 'nullable|string|max:80',
            'timeline' => 'nullable|string|max:80',
            'description' => 'required|string|max:3000',
        ]);

        try {
            Mail::to(self::QUOTATION_RECIPIENT)->send(
                new QuotationRequestMail($validated, 'Quotation Request')
            );
        } catch (\Throwable $e) {
            Log::error('Failed to send quotation email: ' . $e->getMessage(), $validated);
            return response()->json([
                'status' => 'error',
                'message' => 'Could not deliver email right now. Please configure SMTP in .env.',
            ], 500);
        }

        return response()->json([
            'status' => 'ok',
            'message' => 'Quotation request sent to ' . self::QUOTATION_RECIPIENT . '.',
            'data' => $validated,
        ]);
    }
}

