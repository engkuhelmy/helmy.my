<!DOCTYPE html>
<html lang="ms" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO & Shareable Link Metadata --}}
    @php
        $seoTitle = $settings['seo_title'] ?? 'Engku Helmy (Pak Engku AI) — Pakar & Trainer AI Malaysia | AI Agent & Vibe Coding';
        $seoDesc = $settings['seo_description'] ?? 'Engku Helmy (Pak Engku AI) ialah Trainer AI Malaysia, pembangun sistem AI Agent & web app, serta pengasas ekosistem KelasAI.my, Karya Tech & EA Academy. Latihan AI korporat, HRDC & praktikal.';
        $canonicalUrl = 'https://helmy.my/';
        $ogImage = 'https://helmy.my' . ($settings['hero_portrait'] ?? '/images/portrait-helmy.jpg');

        $faqs = [
            [
                'q' => 'Siapakah Engku Helmy (Pak Engku AI)?',
                'a' => 'Engku Helmy (juga dikenali sebagai Pak Engku AI) ialah seorang Trainer AI, pereka kurikulum latihan, dan pembangun aplikasi web serta AI Agent di Malaysia. Beliau mengasaskan pelbagai platform teknologi tempatan termasuk KelasAI.my, KerjaAI.my, Filemai.my, EA Academy & Training, dan komuniti Karya Tech.',
            ],
            [
                'q' => 'Apakah jenis latihan AI yang ditawarkan oleh Engku Helmy di Malaysia?',
                'a' => 'Beliau mengendalikan bengkel dan latihan praktikal termasuk penggunaan AI untuk produktiviti korporat, Vibe Coding (bina web dan aplikasi tanpa asas coding), pembangunan AI Agent dan automasi kerja, serta produksi kandungan digital dan podcast.',
            ],
            [
                'q' => 'Adakah latihan AI ini sesuai untuk peserta tanpa latar belakang IT atau coding?',
                'a' => 'Ya. Modul latihan yang direka oleh Engku Helmy memfokuskan pendekatan praktikal langkah demi langkah supaya peserta non-coder, usahawan, staf korporat, dan pencipta kandungan dapat terus membina hasil sebenar semasa bengkel.',
            ],
            [
                'q' => 'Bagaimana cara menjemput Engku Helmy untuk latihan korporat, universiti, atau bengkel AI?',
                'a' => 'Organisasi, agensi, atau institusi pendidikan boleh menghubungi pasukan Engku Helmy melalui saluran rasmi yang tersenarai di laman web https://helmy.my/ untuk perbincangan modul dan jadual latihan.',
            ],
        ];

        $sameAs = array_values(array_filter([
            $settings['linkedin_url'] ?? null,
            $settings['tiktok_url'] ?? null,
            $settings['github_url'] ?? null,
        ]));

        $schemaGraph = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    '@id' => 'https://helmy.my/#website',
                    'url' => 'https://helmy.my/',
                    'name' => 'Engku Helmy — Pak Engku AI',
                    'description' => 'Laman rasmi Engku Helmy (Pak Engku AI), Pakar & Trainer AI Malaysia.',
                    'inLanguage' => ['ms-MY', 'en-MY'],
                ],
                [
                    '@type' => 'Person',
                    '@id' => 'https://helmy.my/#person',
                    'name' => $settings['display_name'] ?? 'Engku Helmy',
                    'alternateName' => ['Engku Anwar Hilmi', 'Pak Engku', 'Pak Engku AI'],
                    'url' => 'https://helmy.my/',
                    'image' => $ogImage,
                    'email' => !empty($settings['email']) ? 'mailto:' . $settings['email'] : null,
                    'jobTitle' => 'AI Trainer, Curriculum Designer & Tech Founder',
                    'description' => 'Pakar dan Trainer AI Malaysia yang memfokuskan latihan AI praktikal, Vibe Coding untuk non-coder, pembangunan AI Agent, dan ekosistem produk digital.',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Kuala Lumpur',
                        'addressCountry' => 'MY',
                    ],
                    'knowsAbout' => [
                        'Artificial Intelligence Training',
                        'Generative AI',
                        'AI Agents',
                        'Agentic AI',
                        'Vibe Coding',
                        'No-Code and Low-Code Web Development',
                        'Workflow Automation',
                        'Digital Content Creation',
                        'Podcast Production',
                    ],
                    'affiliation' => [
                        ['@type' => 'Organization', 'name' => 'EA Academy & Training'],
                        ['@type' => 'Organization', 'name' => 'EA Clouds Technology'],
                        ['@type' => 'Organization', 'name' => 'Karya Tech'],
                        ['@type' => 'Organization', 'name' => 'KelasAI.my', 'url' => 'https://kelasai.my'],
                        ['@type' => 'Organization', 'name' => 'KerjaAI.my', 'url' => 'https://kerjaai.my'],
                        ['@type' => 'Organization', 'name' => 'Filemai.my', 'url' => 'https://filemai.my'],
                        ['@type' => 'Organization', 'name' => 'Stark Industri'],
                        ['@type' => 'Organization', 'name' => 'Wayne Enterprise'],
                    ],
                    'sameAs' => $sameAs,
                ],
                [
                    '@type' => 'FAQPage',
                    '@id' => 'https://helmy.my/#faq',
                    'mainEntity' => array_map(fn ($item) => [
                        '@type' => 'Question',
                        'name' => $item['q'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $item['a'],
                        ],
                    ], $faqs),
                ],
            ],
        ];
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    <meta name="keywords" content="{{ $settings['seo_keywords'] ?? '' }}">
    <meta name="author" content="Engku Helmy (Pak Engku AI)">
    <link rel="canonical" href="{{ $canonicalUrl }}" />

    {{-- Open Graph / Social Share Preview --}}
    <meta property="og:type" content="profile">
    <meta property="og:site_name" content="Engku Helmy — Pak Engku AI">
    <meta property="og:locale" content="ms_MY">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    {{-- Inline SVG Favicon (Monogram EH) --}}
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' fill='%230A0A0A'/%3E%3Crect x='4' y='4' width='56' height='56' fill='none' stroke='%23C0C0C0' stroke-width='2'/%3E%3Ctext x='50%25' y='54%25' text-anchor='middle' dominant-baseline='middle' fill='%23FFFFFF' font-family='sans-serif' font-weight='800' font-size='26'%3EEH%3C/text%3E%3C/svg%3E">

    {{-- Schema.org @graph Structured Data (WebSite + Person + FAQPage) --}}
    <script type="application/ld+json">{!! json_encode($schemaGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=JetBrains+Mono:wght@400;500;600&family=Alex+Brush&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                        signature: ['"Alex Brush"', 'cursive'],
                    }
                }
            }
        }
    </script>

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    @php
        $theme = $settings['theme_preset'] ?? 'obsidian';
        $isGrayscale = ($settings['portrait_grayscale'] ?? '1') === '1';
    @endphp

    <style>
        /* Theme Tokens */
        :root {
            --hero-left: #1E1E22;
            --hero-right: #060608;
            --accent: #C0C0C0;
            --accent-solid: #111113;
            --accent-text: #FFFFFF;
            --accent-line: #8E8E93;
            --watermark: rgba(255, 255, 255, 0.16);
            --signature-color: #8E8E93;
        }
        [data-theme="crimson"] {
            --hero-left: #262629;
            --hero-right: #DC0000;
            --accent: #DC0000;
            --accent-solid: #DC0000;
            --accent-text: #FFFFFF;
            --accent-line: #DC0000;
            --watermark: rgba(255, 255, 255, 0.34);
            --signature-color: #DC0000;
        }
        [data-theme="graphite"] {
            --hero-left: #141518;
            --hero-right: #22242A;
            --accent: #D4D4D8;
            --accent-solid: #18181B;
            --accent-text: #FFFFFF;
            --accent-line: #A1A1AA;
            --watermark: rgba(255, 255, 255, 0.2);
            --signature-color: #52525B;
        }

        body {
            background-color: #FFFFFF;
            color: #0A0A0A;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Editorial + Plus Grid Pattern (from reference image) */
        .plus-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='26' height='26' viewBox='0 0 26 26' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M13 9v8M9 13h8' stroke='%23D4D4D8' stroke-width='1' fill='none'/%3E%3C/svg%3E");
            background-size: 26px 26px;
        }
        .plus-pattern-dark {
            background-image: url("data:image/svg+xml,%3Csvg width='28' height='28' viewBox='0 0 28 28' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M14 10v8M10 14h8' stroke='%232A2A30' stroke-width='1' fill='none'/%3E%3C/svg%3E");
            background-size: 28px 28px;
        }

        /* Vertical rotated rails (exact reference styling) */
        .vertical-rail {
            writing-mode: vertical-rl;
            text-orientation: mixed;
        }

        /* Editorial Monochrome Portrait Filter */
        .editorial-portrait {
            transition: filter 0.4s ease, transform 0.5s ease;
        }
        .editorial-portrait.is-mono {
            filter: grayscale(100%) contrast(1.12) brightness(1.02);
        }

        /* Hero Split Background */
        .hero-canvas {
            background: linear-gradient(90deg, var(--hero-left) 0%, var(--hero-left) 28%, var(--hero-right) 28%, var(--hero-right) 100%);
        }
        @media (max-width: 1023px) {
            .hero-canvas {
                background: linear-gradient(180deg, var(--hero-left) 0%, var(--hero-left) 42%, var(--hero-right) 42%, var(--hero-right) 100%);
            }
        }

        /* Soft fade on Hero Portrait bottom so studio image merges seamlessly */
        .hero-portrait-mask {
            -webkit-mask-image: linear-gradient(to bottom, black 78%, transparent 100%);
            mask-image: linear-gradient(to bottom, black 78%, transparent 100%);
        }

        /* Inline CMS Edit Styling */
        body.inline-edit-on [data-inline-key] {
            outline: 1.5px dashed #C0C0C0;
            outline-offset: 4px;
            border-radius: 4px;
            cursor: text;
        }
        body.inline-edit-on [data-inline-key]:focus {
            outline: 2px solid #FFFFFF;
            background: rgba(192, 192, 192, 0.14);
        }
        body.inline-edit-on [data-inline-photo] {
            outline: 2px dashed var(--accent-line);
            cursor: pointer;
        }
        body.inline-edit-on [data-inline-photo]:hover::after {
            content: 'Klik untuk tukar gambar';
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.65);
            color: #fff;
            font-size: 0.78rem;
            font-family: 'JetBrains Mono', monospace;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            z-index: 30;
        }

        /* Subtle Reveal Animation */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .reveal { animation: fadeSlideUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) both; }
        @media (prefers-reduced-motion: reduce) {
            .reveal { animation: none; }
        }
    </style>
</head>
<body data-theme="{{ $theme }}">

    {{-- =====================================================================
         1. HERO SECTION — SPLIT EDITORIAL MAGAZINE COVER
       ===================================================================== --}}
    <header id="home" class="hero-canvas relative min-h-[100svh] lg:h-[100vh] lg:min-h-[680px] lg:max-h-[940px] w-full text-white overflow-hidden flex flex-col justify-between">

        {{-- Top Editorial Navigation --}}
        <nav class="relative z-40 w-full max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-14 pt-5 sm:pt-7 flex items-center justify-between">
            {{-- Monogram EH --}}
            <a href="#home" class="inline-flex items-center gap-3 group">
                <span class="w-10 h-10 border border-[#C0C0C0]/60 bg-black/40 backdrop-blur-sm flex items-center justify-center font-extrabold text-sm tracking-[0.14em] text-white group-hover:border-white transition">
                    {{ $settings['monogram'] ?? 'EH' }}
                </span>
                <span class="hidden sm:inline-block font-mono text-[11px] uppercase tracking-[0.22em] text-white/75 group-hover:text-white transition">
                    {{ $settings['nickname'] ?? 'Pak Engku' }}
                </span>
            </a>

            {{-- Desktop Menu (Aligned Top-Right like reference image) --}}
            <ul class="hidden lg:flex items-center gap-8 text-[13px] font-medium tracking-wide text-white/80">
                <li><a href="#home" class="text-white border-b border-white pb-1">Home</a></li>
                <li><a href="#tentang" class="hover:text-white transition pb-1">Tentang</a></li>
                <li><a href="#kepakaran" class="hover:text-white transition pb-1">Kepakaran</a></li>
                <li><a href="#projek" class="hover:text-white transition pb-1">Ekosistem</a></li>
                <li><a href="#kolaborasi" class="hover:text-white transition pb-1">Kolaborasi</a></li>
                <li><a href="#faq" class="hover:text-white transition pb-1">FAQ</a></li>
                <li><a href="/articles" class="hover:text-white transition pb-1">Artikel</a></li>
                <li>
                    <a href="#hubungi" class="px-4 py-2 border border-white/40 hover:bg-white hover:text-black transition text-[12px] font-semibold tracking-wider uppercase">
                        {{ $settings['hero_cta_primary'] ?? 'Hubungi Saya' }}
                    </a>
                </li>
            </ul>

            {{-- Mobile Hamburger --}}
            <button id="mobile-menu-btn" type="button" aria-label="Buka Menu"
                class="lg:hidden w-10 h-10 border border-white/30 bg-black/30 backdrop-blur-sm flex items-center justify-center text-white">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
        </nav>

        {{-- Mobile Drawer Menu --}}
        <div id="mobile-menu" class="hidden lg:hidden fixed inset-0 z-50 bg-[#0A0A0A]/98 backdrop-blur-xl flex flex-col justify-between p-7">
            <div class="flex items-center justify-between">
                <span class="w-10 h-10 border border-[#C0C0C0]/60 flex items-center justify-center font-extrabold text-sm tracking-[0.14em] text-white">
                    {{ $settings['monogram'] ?? 'EH' }}
                </span>
                <button id="mobile-menu-close" type="button" aria-label="Tutup Menu"
                    class="w-10 h-10 border border-white/25 flex items-center justify-center text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="flex flex-col gap-5 text-2xl font-bold tracking-tight">
                <a href="#home" class="mobile-nav-link hover:text-[#C0C0C0]">Home</a>
                <a href="#tentang" class="mobile-nav-link hover:text-[#C0C0C0]">Tentang Saya</a>
                <a href="#kepakaran" class="mobile-nav-link hover:text-[#C0C0C0]">Kepakaran &amp; Peranan</a>
                <a href="#projek" class="mobile-nav-link hover:text-[#C0C0C0]">Ekosistem &amp; Projek</a>
                <a href="#kolaborasi" class="mobile-nav-link hover:text-[#C0C0C0]">Kolaborasi</a>
                <a href="#faq" class="mobile-nav-link hover:text-[#C0C0C0]">Soalan Lazim (FAQ)</a>
                <a href="/articles" class="mobile-nav-link hover:text-[#C0C0C0]">Artikel &amp; Panduan AI</a>
                <a href="#hubungi" class="mobile-nav-link text-[#C0C0C0]">Hubungi Saya</a>
            </div>
            <div class="border-t border-white/15 pt-5 flex items-center justify-between text-xs font-mono text-white/50">
                <span>{{ $settings['display_name'] ?? 'Engku Helmy' }}</span>
                <a href="{{ route('admin.dashboard') }}" class="underline text-white/70">CMS Admin</a>
            </div>
        </div>

        {{-- Far-Left Vertical Rail: Slide Index + Prev/Next (Signature Reference Detail) --}}
        <div class="hidden lg:flex flex-col items-center justify-between absolute left-6 top-28 bottom-12 z-30 select-none">
            <div class="vertical-rail font-mono text-[11px] tracking-[0.26em] text-white/80 flex items-center gap-3">
                <span id="slide-counter-current">01</span>
                <span class="inline-block w-[1px] h-10 bg-white/40 my-1"></span>
                <span id="slide-counter-total">{{ str_pad(max(1, $slides->count()), 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="vertical-rail font-mono text-[11px] tracking-[0.2em] text-white/60 flex items-center gap-3">
                <button type="button" id="hero-prev" class="hover:text-white transition cursor-pointer">Prev</button>
                <span class="text-white/30">/</span>
                <button type="button" id="hero-next" class="hover:text-white transition cursor-pointer">Next</button>
            </div>
        </div>

        {{-- Giant Background Watermark Typography spanning full hero width behind portrait --}}
        <div aria-hidden="true"
             class="pointer-events-none select-none absolute inset-x-0 top-[14%] sm:top-[16%] lg:top-[17%] z-10 flex justify-center lg:justify-start lg:pl-[7%] overflow-hidden">
            <span class="font-extrabold tracking-[-0.045em] leading-[0.88] whitespace-nowrap"
                  style="font-size: clamp(50px, 11.4vw, 166px); color: var(--watermark);">
                {{ $settings['display_name'] ?? 'Engku Helmy' }}
            </span>
        </div>

        {{-- Main Hero Foreground Content Grid --}}
        <div class="relative z-20 w-full max-w-[1380px] mx-auto px-5 sm:px-10 lg:pl-20 lg:pr-14 flex-1 grid grid-cols-1 lg:grid-cols-12 items-end gap-6 lg:gap-8 pt-6 pb-10 lg:pb-0">

            {{-- Left-Center: Editorial Subject Portrait overlapping split seam --}}
            <div class="lg:col-span-6 flex justify-center lg:justify-start items-end self-end order-1">
                <div class="relative w-[240px] sm:w-[320px] lg:w-[440px] xl:w-[480px] aspect-[3/4] lg:aspect-[4/4.6] overflow-hidden hero-portrait-mask"
                     data-inline-photo="hero_portrait">
                    <img id="img-hero_portrait"
                         src="{{ $settings['hero_portrait'] ?? '/images/portrait-helmy.jpg' }}"
                         alt="{{ $settings['display_name'] ?? 'Engku Helmy' }}"
                         class="w-full h-full object-cover object-top editorial-portrait {{ $isGrayscale ? 'is-mono' : '' }}">
                    {{-- Subtle studio dark-blend gradient at bottom --}}
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-black/70 via-black/25 to-transparent"></div>
                </div>
            </div>

            {{-- Right: Editorial Quote / Identity / CTA Block --}}
            <div class="lg:col-span-6 lg:pl-6 xl:pl-10 pb-4 lg:pb-16 xl:pb-20 order-2 reveal">
                <p class="font-mono text-[10px] sm:text-[11px] uppercase tracking-[0.22em] text-[#C0C0C0] mb-3"
                   data-inline-key="eyebrow">
                    {{ $settings['eyebrow'] ?? 'Kuala Lumpur, Malaysia · Pengasas EA Group Company' }}
                </p>

                <h1 class="text-2xl sm:text-3xl lg:text-[36px] font-extrabold leading-[1.15] tracking-[-0.03em] text-white mb-2">
                    <span data-inline-key="display_name">{{ $settings['display_name'] ?? 'Engku Helmy' }}</span>
                    <span class="text-[#C0C0C0]">(Pak Engku AI)</span>
                    <span class="block text-base sm:text-lg lg:text-xl font-semibold text-white/90 tracking-tight mt-1">
                        Pakar &amp; Trainer AI Praktikal Malaysia
                    </span>
                </h1>

                {{-- Direct-Answer GEO Hero Summary (Quotable by AI & Search Engines) --}}
                <div class="mt-4 lg:mt-5 pt-4 border-t border-white/15 max-w-lg">
                    <h2 id="hero-slide-quote" class="text-sm sm:text-base font-bold leading-snug text-[#C0C0C0] mb-2"
                        data-inline-key="tagline">
                        {{ $slides->first()->quote ?? ($settings['tagline'] ?? 'AI Trainer, Digital Marketing Mentor & Tech Builder') }}
                    </h2>
                    <p id="hero-slide-desc" class="text-xs sm:text-[13.5px] leading-relaxed text-white/80 mb-5"
                       data-inline-key="hero_summary">
                        {{ $settings['hero_summary'] ?? ($slides->first()->description ?? '') }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                        <a href="#hubungi"
                           class="inline-flex items-center gap-2 px-5 py-2.5 sm:px-6 sm:py-3 bg-white text-black font-bold text-xs sm:text-sm tracking-wide hover:bg-[#E5E5E7] transition">
                            <span data-inline-key="hero_cta_primary">{{ $settings['hero_cta_primary'] ?? 'Hubungi Saya' }}</span>
                            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                        </a>
                        <a id="hero-slide-link" href="#projek"
                           class="inline-flex items-center gap-2.5 px-5 py-2.5 sm:px-6 sm:py-3 border border-white/35 text-white font-semibold text-xs sm:text-sm tracking-wide hover:border-white hover:bg-white/10 transition">
                            <span data-inline-key="hero_cta_secondary">{{ $settings['hero_cta_secondary'] ?? 'Lihat Portfolio' }}</span>
                            <span class="inline-block w-5 h-[1px] bg-white/70"></span>
                        </a>
                        <button type="button" onclick="copyShareLink()"
                                class="inline-flex items-center gap-1.5 px-3 py-2.5 text-[11px] font-mono uppercase tracking-wider text-white/70 hover:text-white transition"
                                title="Salin pautan profil">
                            <i data-lucide="share-2" class="w-3.5 h-3.5"></i>
                            <span class="hidden sm:inline">Kongsi</span>
                        </button>
                    </div>

                    {{-- Mobile Slide Controls --}}
                    <div class="flex lg:hidden items-center justify-between mt-6 pt-4 border-t border-white/15 font-mono text-[11px] text-white/70">
                        <span id="mobile-slide-counter">01 / {{ str_pad(max(1, $slides->count()), 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="flex items-center gap-4">
                            <button type="button" id="hero-prev-m" class="uppercase tracking-widest hover:text-white">Prev</button>
                            <span class="text-white/30">/</span>
                            <button type="button" id="hero-next-m" class="uppercase tracking-widest hover:text-white">Next</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- =====================================================================
         2. ABOUT SECTION — OVERLAPPING PORTRAIT CARD + SOCIAL STRIP + SIGNATURE
       ===================================================================== --}}
    <section id="tentang" class="relative bg-white text-[#0A0A0A] pt-14 lg:pt-24 pb-20 lg:pb-28 overflow-visible">

        {{-- Subtle + Plus Pattern on Right Background Edge (exact reference detail) --}}
        <div aria-hidden="true" class="hidden md:block pointer-events-none absolute right-0 top-12 w-56 h-[420px] plus-pattern opacity-80"></div>

        {{-- Far-Left Vertical Label (exact reference detail) --}}
        <div aria-hidden="true" class="hidden xl:flex flex-col items-center gap-4 absolute left-7 top-24 select-none">
            <span class="w-[1px] h-10" style="background: var(--accent-line);"></span>
            <span class="vertical-rail font-mono text-[10px] font-semibold tracking-[0.28em] uppercase text-[#6E6E73]">
                {{ $settings['display_name'] ?? 'ENGKU HELMY' }}
            </span>
        </div>

        <div class="relative z-20 max-w-[1180px] mx-auto px-5 sm:px-10 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-start">

                {{-- Left Column: Editorial Biography --}}
                <div class="lg:col-span-6 lg:pr-10 pt-2 lg:pt-8 order-2 lg:order-1">
                    <h2 class="text-sm sm:text-base font-extrabold tracking-[0.22em] uppercase text-[#0A0A0A] mb-7"
                        data-inline-key="about_heading">
                        {{ $settings['about_heading'] ?? 'TENTANG ENGKU HELMY' }}
                    </h2>

                    <div class="space-y-5 text-[14.5px] sm:text-[15px] leading-[1.85] text-[#424245]">
                        <p data-inline-key="about_p1">{{ $settings['about_p1'] ?? '' }}</p>
                        <p data-inline-key="about_p2">{{ $settings['about_p2'] ?? '' }}</p>
                        <p class="text-[#0A0A0A] font-medium border-l-2 pl-4" style="border-color: var(--accent-line);"
                           data-inline-key="about_p3">
                            {{ $settings['about_p3'] ?? '' }}
                        </p>
                    </div>

                    {{-- Skills Pills --}}
                    @if(count($skills) > 0)
                        <div class="flex flex-wrap gap-2 mt-8">
                            @foreach($skills as $skill)
                                <span class="px-3 py-1.5 text-[11px] font-mono uppercase tracking-wider border border-[#D4D4D8] text-[#424245] bg-[#FAFAFB] hover:border-[#0A0A0A] hover:text-[#0A0A0A] transition">
                                    {{ $skill }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Right Column: Overlapping White Portrait Card + FOLLOW Bar + Signature (Iconic Reference Detail!) --}}
                <div class="lg:col-span-6 relative order-1 lg:order-2 flex justify-center lg:justify-end">
                    <div class="relative flex items-start lg:-mt-36 z-30">

                        {{-- Stacked Social Bar attached to top-left of overlapping portrait card --}}
                        <div class="hidden sm:flex flex-col items-end mr-0 mt-0 lg:mt-12 z-30">
                            <a href="#hubungi"
                               class="bg-[#0A0A0A] text-white px-4 py-3 font-mono text-[10px] font-semibold tracking-[0.2em] uppercase inline-flex items-center gap-2 hover:bg-[#27272A] transition whitespace-nowrap">
                                <i data-lucide="user-plus" class="w-3.5 h-3.5 text-[#C0C0C0]"></i>
                                <span>FOLLOW {{ strtoupper($settings['nickname'] ?? 'PAK ENGKU') }}</span>
                            </a>
                            <div class="flex flex-col">
                                @if(!empty($settings['github_url']))
                                    <a href="{{ $settings['github_url'] }}" target="_blank" rel="noopener" aria-label="GitHub"
                                       class="w-10 h-10 flex items-center justify-center text-white transition hover:opacity-85"
                                       style="background: var(--accent-solid);">
                                        <i data-lucide="github" class="w-4 h-4"></i>
                                    </a>
                                @endif
                                @if(!empty($settings['linkedin_url']))
                                    <a href="{{ $settings['linkedin_url'] }}" target="_blank" rel="noopener" aria-label="LinkedIn"
                                       class="w-10 h-10 flex items-center justify-center text-white border-t border-white/15 transition hover:opacity-85"
                                       style="background: var(--accent-solid);">
                                        <i data-lucide="linkedin" class="w-4 h-4"></i>
                                    </a>
                                @endif
                                @if(!empty($settings['tiktok_url']))
                                    <a href="{{ $settings['tiktok_url'] }}" target="_blank" rel="noopener" aria-label="TikTok"
                                       class="w-10 h-10 flex items-center justify-center text-white border-t border-white/15 transition hover:opacity-85"
                                       style="background: var(--accent-solid);">
                                        <i data-lucide="video" class="w-4 h-4"></i>
                                    </a>
                                @endif
                            </div>
                        </div>

                        {{-- Elevated White-Framed Portrait Card --}}
                        <div class="relative bg-white p-3 sm:p-4 shadow-[0_24px_64px_rgba(0,0,0,0.14)] border border-[#E5E5EA] w-[280px] sm:w-[320px] lg:w-[340px]">
                            <div class="relative aspect-[3/4] overflow-hidden bg-[#F5F5F7]" data-inline-photo="about_portrait">
                                <img id="img-about_portrait"
                                     src="{{ $settings['about_portrait'] ?? '/images/portrait-helmy.jpg' }}"
                                     alt="{{ $settings['display_name'] ?? 'Engku Helmy' }} Portrait"
                                     class="w-full h-full object-cover object-top editorial-portrait {{ $isGrayscale ? 'is-mono' : '' }}">
                            </div>

                            {{-- Overlapping Brush Calligraphy Signature (exact reference placement!) --}}
                            <div class="pointer-events-auto absolute -left-8 sm:-left-20 bottom-10 sm:bottom-14 z-40 select-none transform -rotate-6">
                                <span class="font-signature text-5xl sm:text-6xl drop-shadow-[0_2px_6px_rgba(255,255,255,0.9)]"
                                      style="color: var(--signature-color);"
                                      data-inline-key="signature_text">
                                    {{ $settings['signature_text'] ?? 'Engku Helmy' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- =====================================================================
         3. STATISTIK & PENCAPAIAN UTAMA (BENTO INFOGRAPHIC STRIP)
       ===================================================================== --}}
    <section class="bg-[#FAFAFB] border-y border-[#E5E5EA] py-14 lg:py-16">
        <div class="max-w-[1180px] mx-auto px-5 sm:px-10 lg:px-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5">
                @foreach($stats as $stat)
                    <div class="bg-white border border-[#E5E5EA] p-6 sm:p-7 hover:border-[#0A0A0A] transition group">
                        <div class="flex items-center justify-between mb-5">
                            <span class="w-9 h-9 border border-[#E5E5EA] bg-[#FAFAFB] flex items-center justify-center text-[#6E6E73] group-hover:bg-[#0A0A0A] group-hover:text-white group-hover:border-[#0A0A0A] transition">
                                <i data-lucide="{{ $stat->icon ?: 'award' }}" class="w-4 h-4"></i>
                            </span>
                            <span class="font-mono text-[10px] tracking-[0.2em] text-[#A1A1AA]">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>
                        <div class="text-2xl sm:text-[28px] font-extrabold tracking-[-0.03em] text-[#0A0A0A] leading-tight">
                            {{ $stat->value }}
                        </div>
                        <div class="text-xs font-bold uppercase tracking-[0.12em] text-[#424245] mt-2">
                            {{ $stat->label }}
                        </div>
                        @if($stat->detail)
                            <p class="text-xs leading-relaxed text-[#6E6E73] mt-2.5">
                                {{ $stat->detail }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         4. KEPAKARAN & PERANAN — ALTERNATING EDITORIAL SPREAD (REFERENCE BOTTOM)
       ===================================================================== --}}
    <section id="kepakaran" class="relative bg-white text-[#0A0A0A] py-20 lg:py-28 overflow-hidden">

        {{-- Subtle + Pattern on Left Edge & Right Edge (matching reference bottom section) --}}
        <div aria-hidden="true" class="hidden md:block pointer-events-none absolute left-0 top-16 w-40 h-72 plus-pattern opacity-80"></div>
        <div aria-hidden="true" class="hidden md:block pointer-events-none absolute right-0 top-12 w-36 h-60 plus-pattern opacity-70"></div>

        {{-- Far-Right Vertical Timeline (exact reference detail: 1981—2017 -> 2015—2026) --}}
        <div aria-hidden="true" class="hidden xl:flex flex-col items-center gap-4 absolute right-7 bottom-28 select-none">
            <span class="w-[1px] h-10" style="background: var(--accent-line);"></span>
            <span class="vertical-rail font-mono text-[10px] font-semibold tracking-[0.28em] uppercase text-[#6E6E73]"
                  data-inline-key="career_timeline">
                {{ $settings['career_timeline'] ?? '2015 — 2026' }}
            </span>
        </div>

        <div class="relative z-10 max-w-[1180px] mx-auto px-5 sm:px-10 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-start">

                {{-- Left Column: Large Clean Editorial Portrait on White (matching reference bottom-left) --}}
                <div class="lg:col-span-5 lg:sticky lg:top-24">
                    <div class="relative bg-[#F5F5F7] border border-[#E5E5EA] overflow-hidden aspect-[4/5]" data-inline-photo="career_portrait">
                        <img id="img-career_portrait"
                             src="{{ $settings['career_portrait'] ?? '/images/portrait-helmy.jpg' }}"
                             alt="{{ $settings['display_name'] ?? 'Engku Helmy' }} Career Portrait"
                             class="w-full h-full object-cover object-top editorial-portrait {{ $isGrayscale ? 'is-mono' : '' }}">
                        <div class="absolute bottom-4 left-4 right-4 bg-[#0A0A0A]/90 backdrop-blur-md text-white px-4 py-3 border border-white/15 flex items-center justify-between">
                            <div>
                                <div class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#C0C0C0]">Persona Kreatif</div>
                                <div class="text-xs font-bold mt-0.5">Pak Engku AI · Berita AI Hari Ini</div>
                            </div>
                            <i data-lucide="sparkles" class="w-4 h-4 text-[#C0C0C0]"></i>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Oversized Pull-Quote + Kepakaran & Peranan Semasa --}}
                <div class="lg:col-span-7">
                    {{-- Oversized Pull-Quote (exact reference aesthetic!) --}}
                    <div class="relative mb-12 pl-4 sm:pl-6">
                        <span aria-hidden="true"
                              class="absolute -left-2 -top-5 text-5xl sm:text-6xl font-extrabold leading-none select-none"
                              style="color: var(--accent-line); opacity: 0.45;">&ldquo;</span>
                        <blockquote class="text-2xl sm:text-3xl lg:text-[34px] font-extrabold uppercase leading-[1.18] tracking-[-0.025em] text-[#3F3F46]"
                                    data-inline-key="pull_quote">
                            {{ $settings['pull_quote'] ?? 'DATA, PATTERN & AI — BINA IMPAK & ROI PANTAS.' }}
                        </blockquote>
                    </div>

                    <div class="flex items-center gap-3 mb-7">
                        <span class="w-7 h-[1.5px]" style="background: var(--accent-line);"></span>
                        <h2 class="text-sm sm:text-base font-extrabold tracking-[0.22em] uppercase text-[#0A0A0A]"
                            data-inline-key="career_heading">
                            {{ $settings['career_heading'] ?? 'KEPAKARAN & PERANAN' }}
                        </h2>
                    </div>

                    {{-- 4 Services / Roles Editorial Cards --}}
                    <div class="space-y-4">
                        @foreach($services as $service)
                            <article class="border border-[#E5E5EA] bg-[#FAFAFB] hover:bg-white hover:border-[#0A0A0A] transition p-6">
                                <div class="flex items-start gap-4">
                                    <div class="w-10 h-10 shrink-0 bg-[#0A0A0A] text-white flex items-center justify-center mt-0.5">
                                        <i data-lucide="{{ $service->icon ?: 'cpu' }}" class="w-4 h-4 text-[#C0C0C0]"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-2">
                                            <h3 class="text-base font-bold text-[#0A0A0A]">{{ $service->title }}</h3>
                                            <span class="font-mono text-[10px] text-[#A1A1AA]">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <p class="text-[13.5px] leading-relaxed text-[#52525B] mt-2">
                                            {{ $service->description }}
                                        </p>
                                        @if(count($service->tag_list) > 0)
                                            <div class="flex flex-wrap gap-1.5 mt-3.5">
                                                @foreach($service->tag_list as $tag)
                                                    <span class="px-2.5 py-0.5 text-[10px] font-mono bg-white border border-[#E5E5EA] text-[#52525B]">
                                                        {{ $tag }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         5. EKOSISTEM & PROJEK UTAMA — HIGH-CONTRAST OBSIDIAN BENTO GRID
       ===================================================================== --}}
    <section id="projek" class="relative bg-[#070709] text-white py-20 lg:py-28 border-y border-white/10 overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 plus-pattern-dark opacity-50"></div>

        <div class="relative z-10 max-w-[1180px] mx-auto px-5 sm:px-10 lg:px-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div>
                    <div class="inline-flex items-center gap-3 font-mono text-[11px] uppercase tracking-[0.22em] text-[#C0C0C0] mb-3">
                        <span class="w-6 h-[1px] bg-[#C0C0C0]"></span>
                        <span>Ventures &amp; Digital Platforms</span>
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-[-0.03em] text-white"
                        data-inline-key="projects_heading">
                        {{ $settings['projects_heading'] ?? 'EKOSISTEM & PROJEK UTAMA' }}
                    </h2>
                </div>
                <p class="text-sm text-[#A1A1AA] max-w-md leading-relaxed"
                   data-inline-key="projects_subtitle">
                    {{ $settings['projects_subtitle'] ?? '' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($projects as $project)
                    <div class="bg-[#111114] border border-white/10 hover:border-[#C0C0C0]/60 transition p-6 sm:p-7 flex flex-col justify-between group">
                        <div>
                            <div class="flex items-center justify-between mb-6">
                                <span class="w-10 h-10 border border-white/15 bg-black flex items-center justify-center text-[#C0C0C0] group-hover:bg-white group-hover:text-black transition">
                                    <i data-lucide="{{ $project->icon ?: 'layers' }}" class="w-4 h-4"></i>
                                </span>
                                <span class="px-2.5 py-1 font-mono text-[10px] uppercase tracking-[0.14em] border border-white/15 text-[#C0C0C0] bg-white/[0.03]">
                                    {{ $project->status }}
                                </span>
                            </div>

                            <div class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#8E8E93] mb-1.5">
                                {{ $project->category }}
                            </div>
                            <h3 class="text-lg font-bold text-white tracking-tight mb-3">
                                {{ $project->name }}
                            </h3>
                            <p class="text-[13.5px] leading-relaxed text-[#A1A1AA]">
                                {{ $project->description }}
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between">
                            <span class="font-mono text-[10px] text-[#71717A]">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / EA GROUP
                            </span>
                            @if($project->url)
                                <a href="{{ $project->url }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-white hover:text-[#C0C0C0] transition">
                                    <span>Layari</span>
                                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                                </a>
                            @else
                                <span class="text-[11px] font-mono text-[#71717A]">Inisiatif Aktif</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         6. KOLABORASI JENAMA ANTARABANGSA & AGENSI KERAJAAN (LOGO GRID)
       ===================================================================== --}}
    <section id="kolaborasi" class="relative bg-white text-[#0A0A0A] py-20 lg:py-28">
        <div class="max-w-[1180px] mx-auto px-5 sm:px-10 lg:px-12">
            <div class="max-w-2xl mb-14">
                <div class="inline-flex items-center gap-3 font-mono text-[11px] uppercase tracking-[0.22em] text-[#6E6E73] mb-3">
                    <span class="w-6 h-[1px]" style="background: var(--accent-line);"></span>
                    <span>Rekod Kepercayaan</span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold tracking-[-0.03em] text-[#0A0A0A]"
                    data-inline-key="collab_heading">
                    {{ $settings['collab_heading'] ?? 'KOLABORASI JENAMA & AGENSI' }}
                </h2>
                <p class="text-sm text-[#52525B] mt-3 leading-relaxed"
                   data-inline-key="collab_subtitle">
                    {{ $settings['collab_subtitle'] ?? '' }}
                </p>
            </div>

            {{-- Jenama & Korporat --}}
            <div class="mb-12">
                <div class="flex items-center justify-between border-b border-[#E5E5EA] pb-3 mb-5">
                    <h3 class="font-mono text-xs font-bold uppercase tracking-[0.2em] text-[#0A0A0A]">
                        Jenama &amp; Korporat Antarabangsa
                    </h3>
                    <span class="font-mono text-[11px] text-[#8E8E93]">{{ $corporateCollabs->count() }} Organisasi</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                    @foreach($corporateCollabs as $corp)
                        <div class="border border-[#E5E5EA] bg-white hover:border-[#0A0A0A] hover:shadow-[0_10px_30px_rgba(0,0,0,0.06)] transition p-5 flex flex-col justify-between min-h-[126px] group">
                            @if($corp->logo_path)
                                <div class="h-11 flex items-center mb-4">
                                    <img src="{{ $corp->logo_path }}" alt="{{ $corp->name }}" loading="lazy"
                                         class="max-h-10 max-w-[140px] w-auto object-contain object-left transition group-hover:scale-[1.03]">
                                </div>
                            @else
                                <div class="h-11 flex items-center mb-4">
                                    <div class="w-7 h-[1.5px] bg-[#C0C0C0] group-hover:bg-[#0A0A0A] transition"></div>
                                </div>
                            @endif
                            <div>
                                <div class="text-xs sm:text-[13px] font-bold leading-snug tracking-tight text-[#0A0A0A]">
                                    {{ $corp->name }}
                                </div>
                                @if($corp->subtitle)
                                    <div class="font-mono text-[10px] text-[#8E8E93] mt-1">
                                        {{ $corp->subtitle }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Kementerian & Agensi Kerajaan --}}
            <div>
                <div class="flex items-center justify-between border-b border-[#E5E5EA] pb-3 mb-5">
                    <h3 class="font-mono text-xs font-bold uppercase tracking-[0.2em] text-[#0A0A0A]">
                        Kementerian &amp; Agensi Kerajaan
                    </h3>
                    <span class="font-mono text-[11px] text-[#8E8E93]">{{ $governmentCollabs->count() }} Agensi</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                    @foreach($governmentCollabs as $gov)
                        <div class="border border-[#E5E5EA] bg-white hover:border-[#0A0A0A] hover:shadow-[0_10px_30px_rgba(0,0,0,0.06)] transition p-5 flex flex-col justify-between min-h-[126px] group">
                            @if($gov->logo_path)
                                <div class="h-11 flex items-center mb-4">
                                    <img src="{{ $gov->logo_path }}" alt="{{ $gov->name }}" loading="lazy"
                                         class="max-h-10 max-w-[155px] w-auto object-contain object-left transition group-hover:scale-[1.03]">
                                </div>
                            @else
                                <div class="h-11 flex items-center mb-4">
                                    <div class="w-7 h-[1.5px] bg-[#C0C0C0] group-hover:bg-[#0A0A0A] transition"></div>
                                </div>
                            @endif
                            <div>
                                <div class="text-xs sm:text-[13px] font-bold leading-snug tracking-tight text-[#0A0A0A]">
                                    {{ $gov->name }}
                                </div>
                                @if($gov->subtitle)
                                    <div class="font-mono text-[10px] text-[#8E8E93] mt-1">
                                        {{ $gov->subtitle }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         6B. SOALAN LAZIM (FAQ) — GEO / FAQPage STRUCTURED SECTION
       ===================================================================== --}}
    <section id="faq" class="bg-[#FAFAFB] text-[#0A0A0A] border-t border-[#E5E5EA] py-20 lg:py-24">
        <div class="max-w-[1180px] mx-auto px-5 sm:px-10 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                <div class="lg:col-span-4">
                    <div class="inline-flex items-center gap-3 font-mono text-[11px] uppercase tracking-[0.22em] text-[#6E6E73] mb-3">
                        <span class="w-6 h-[1px]" style="background: var(--accent-line);"></span>
                        <span>Jawapan Pantas</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-[-0.03em] text-[#0A0A0A]">
                        Soalan Lazim (FAQ)
                    </h2>
                    <p class="text-sm text-[#52525B] mt-3 leading-relaxed">
                        Maklumat ringkas mengenai latar belakang Engku Helmy (Pak Engku AI), modul latihan AI praktikal, dan tempahan bengkel korporat di Malaysia.
                    </p>
                    <a href="/articles"
                       class="mt-6 inline-flex items-center gap-2 px-4 py-2.5 border border-[#0A0A0A] text-xs font-bold uppercase tracking-wider text-[#0A0A0A] hover:bg-[#0A0A0A] hover:text-white transition">
                        <span>Baca Panduan &amp; Artikel AI</span>
                        <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>

                <div class="lg:col-span-8 space-y-3">
                    @foreach($faqs as $idx => $faq)
                        <details class="group bg-white border border-[#E5E5EA] open:border-[#0A0A0A] transition" @if($idx === 0) open @endif>
                            <summary class="list-none cursor-pointer p-5 sm:p-6 flex items-center justify-between gap-4">
                                <span class="text-sm sm:text-[15px] font-bold text-[#0A0A0A] leading-snug">
                                    {{ $faq['q'] }}
                                </span>
                                <span class="w-7 h-7 shrink-0 border border-[#E5E5EA] flex items-center justify-center text-[#52525B] group-open:bg-[#0A0A0A] group-open:text-white group-open:border-[#0A0A0A] transition">
                                    <i data-lucide="plus" class="w-3.5 h-3.5 group-open:rotate-45 transition-transform"></i>
                                </span>
                            </summary>
                            <div class="px-5 sm:px-6 pb-6 pt-0 text-[13.5px] sm:text-sm leading-relaxed text-[#52525B] border-t border-[#F4F4F5]">
                                <p class="pt-4">{{ $faq['a'] }}</p>
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         7. CONTACT, SHAREABLE PROFILE & FOOTER
       ===================================================================== --}}
    <footer id="hubungi" class="bg-[#060608] text-white border-t border-white/10">
        <div class="max-w-[1180px] mx-auto px-5 sm:px-10 lg:px-12 py-20 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

                {{-- Left CTA Pitch --}}
                <div class="lg:col-span-6">
                    <div class="inline-flex items-center gap-3 mb-6">
                        <span class="w-11 h-11 border border-[#C0C0C0]/60 flex items-center justify-center font-extrabold text-sm tracking-[0.14em] text-white">
                            {{ $settings['monogram'] ?? 'EH' }}
                        </span>
                        <span class="font-mono text-[11px] uppercase tracking-[0.22em] text-[#C0C0C0]">
                            Official Shareable Profile
                        </span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-[-0.03em] leading-tight mb-4"
                        data-inline-key="contact_heading">
                        {{ $settings['contact_heading'] ?? 'JEMPUTAN & KOLABORASI' }}
                    </h2>
                    <p class="text-sm text-[#A1A1AA] leading-relaxed max-w-md mb-8"
                       data-inline-key="contact_subtitle">
                        {{ $settings['contact_subtitle'] ?? '' }}
                    </p>

                    <div class="flex flex-wrap gap-3">
                        <button type="button" onclick="copyShareLink()"
                                class="inline-flex items-center gap-2 px-5 py-3 bg-white text-black font-bold text-xs sm:text-sm tracking-wide hover:bg-[#E5E5E7] transition">
                            <i data-lucide="link-2" class="w-4 h-4"></i>
                            <span>Salin Pautan Profil</span>
                        </button>
                        @if(!empty($settings['cv_url']))
                            <a href="{{ $settings['cv_url'] }}" download
                               class="inline-flex items-center gap-2 px-5 py-3 border border-white/30 text-white font-semibold text-xs sm:text-sm tracking-wide hover:border-white hover:bg-white/10 transition">
                                <i data-lucide="download" class="w-4 h-4"></i>
                                <span>Muat Turun Profil (PDF)</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Right Social & Direct Contact Links --}}
                <div class="lg:col-span-6 space-y-2.5">
                    @php
                        $contactLinks = [
                            ['label' => 'GitHub', 'handle' => 'github.com/engkuhelmy', 'url' => $settings['github_url'] ?? 'https://github.com/engkuhelmy', 'icon' => 'github'],
                            ['label' => 'TikTok', 'handle' => 'Pak Engku AI · Live & Konten', 'url' => $settings['tiktok_url'] ?? '', 'icon' => 'video'],
                            ['label' => 'LinkedIn', 'handle' => 'Profil Korporat & Rangkaian', 'url' => $settings['linkedin_url'] ?? '', 'icon' => 'linkedin'],
                            ['label' => 'WhatsApp', 'handle' => 'Jemputan Bengkel & Konsultansi', 'url' => $settings['whatsapp_url'] ?? '', 'icon' => 'message-circle'],
                            ['label' => 'E-mel', 'handle' => $settings['email'] ?? 'hello@helmy.my', 'url' => !empty($settings['email']) ? 'mailto:' . $settings['email'] : '', 'icon' => 'mail'],
                        ];
                    @endphp

                    @foreach($contactLinks as $item)
                        @if(!empty($item['url']))
                            <a href="{{ $item['url'] }}"
                               @if(!str_starts_with($item['url'], 'mailto:')) target="_blank" rel="noopener" @endif
                               class="flex items-center justify-between p-4 border border-white/12 bg-white/[0.02] hover:bg-white/[0.08] hover:border-[#C0C0C0]/60 transition group">
                                <div class="flex items-center gap-4">
                                    <span class="w-9 h-9 border border-white/15 flex items-center justify-center text-[#C0C0C0] group-hover:text-white group-hover:border-white/40 transition">
                                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                                    </span>
                                    <div>
                                        <div class="text-sm font-bold text-white">{{ $item['label'] }}</div>
                                        <div class="font-mono text-[11px] text-[#8E8E93]">{{ $item['handle'] }}</div>
                                    </div>
                                </div>
                                <i data-lucide="arrow-up-right" class="w-4 h-4 text-[#8E8E93] group-hover:text-white group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition"></i>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Bottom Copyright Strip --}}
            <div class="mt-16 pt-7 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-mono text-[#71717A]">
                <span data-inline-key="footer_copyright">{{ $settings['footer_copyright'] ?? '© Engku Helmy. All rights reserved.' }}</span>
                <div class="flex items-center gap-5">
                    <span>Kuala Lumpur · Malaysia</span>
                    <a href="{{ route('admin.dashboard') }}" class="text-[#A1A1AA] hover:text-white transition inline-flex items-center gap-1.5">
                        <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                        <span>CMS Admin</span>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Toast Notification --}}
    <div id="toast-box"
         class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[120] hidden bg-[#0A0A0A] text-white border border-[#C0C0C0]/50 px-5 py-2.5 text-xs font-mono tracking-wide shadow-2xl">
        Disimpan!
    </div>

    {{-- Hidden Inline Photo Uploader (Admin Only) --}}
    @auth
        <input type="file" id="inline-photo-input" accept="image/png,image/jpeg,image/webp" class="hidden">

        {{-- Floating Admin CMS Bar (Visible Only When Logged In) --}}
        <div class="fixed bottom-5 right-5 z-[110] flex items-center gap-2 bg-[#0A0A0A]/95 backdrop-blur-md border border-[#C0C0C0]/40 p-2 shadow-2xl">
            <button type="button" id="toggle-inline-edit"
                    class="px-3.5 py-2 text-[11px] font-mono uppercase tracking-wider bg-white text-black font-bold hover:bg-[#E5E5E7] transition inline-flex items-center gap-1.5">
                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                <span id="inline-edit-label">Edit Terus</span>
            </button>
            <a href="{{ route('admin.dashboard') }}"
               class="px-3.5 py-2 text-[11px] font-mono uppercase tracking-wider border border-white/25 text-white hover:border-white transition inline-flex items-center gap-1.5">
                <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                <span>Panel CMS</span>
            </a>
        </div>
    @endauth

    {{-- Interactive Scripts --}}
    <script>
        // Render Lucide Icons
        if (window.lucide) {
            lucide.createIcons();
        }

        // Toast Helper
        let toastTimer = null;
        function showToast(msg) {
            const el = document.getElementById('toast-box');
            el.textContent = msg;
            el.classList.remove('hidden');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => el.classList.add('hidden'), 2600);
        }

        // Copy Shareable Profile Link
        function copyShareLink() {
            const url = window.location.origin + window.location.pathname;
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(() => showToast('Pautan profil disalin!'));
            } else {
                showToast(url);
            }
        }

        // Mobile Navigation Drawer
        const menuBtn = document.getElementById('mobile-menu-btn');
        const menuClose = document.getElementById('mobile-menu-close');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => mobileMenu.classList.remove('hidden'));
            menuClose?.addEventListener('click', () => mobileMenu.classList.add('hidden'));
            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
            });
        }

        // Hero Editorial Slide Switcher (01 — 05 Prev / Next)
        const heroSlides = @json($slides->values());
        let currentSlideIndex = 0;

        function renderSlide(idx) {
            if (!heroSlides.length) return;
            currentSlideIndex = (idx + heroSlides.length) % heroSlides.length;
            const slide = heroSlides[currentSlideIndex];

            const quoteEl = document.getElementById('hero-slide-quote');
            const descEl = document.getElementById('hero-slide-desc');
            const linkEl = document.getElementById('hero-slide-link');
            const counterEl = document.getElementById('slide-counter-current');
            const mobileCounterEl = document.getElementById('mobile-slide-counter');

            if (quoteEl) quoteEl.textContent = slide.quote;
            if (descEl) descEl.textContent = slide.description;
            if (linkEl && slide.link_url) {
                linkEl.setAttribute('href', slide.link_url);
            }
            const padded = String(currentSlideIndex + 1).padStart(2, '0');
            const totalPadded = String(heroSlides.length).padStart(2, '0');
            if (counterEl) counterEl.textContent = padded;
            if (mobileCounterEl) mobileCounterEl.textContent = `${padded} / ${totalPadded}`;
        }

        document.getElementById('hero-prev')?.addEventListener('click', () => renderSlide(currentSlideIndex - 1));
        document.getElementById('hero-next')?.addEventListener('click', () => renderSlide(currentSlideIndex + 1));
        document.getElementById('hero-prev-m')?.addEventListener('click', () => renderSlide(currentSlideIndex - 1));
        document.getElementById('hero-next-m')?.addEventListener('click', () => renderSlide(currentSlideIndex + 1));

        // Keyboard shortcut Ctrl+Shift+E -> Open CMS Admin
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === 'e') {
                e.preventDefault();
                window.location.href = "{{ route('admin.dashboard') }}";
            }
        });

        @auth
        // Real-Time Inline Editing (Saves directly to Laravel SQLite via AJAX)
        let inlineEditActive = false;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const toggleBtn = document.getElementById('toggle-inline-edit');
        const toggleLabel = document.getElementById('inline-edit-label');
        const photoInput = document.getElementById('inline-photo-input');
        let activePhotoKey = null;

        toggleBtn?.addEventListener('click', () => {
            inlineEditActive = !inlineEditActive;
            document.body.classList.toggle('inline-edit-on', inlineEditActive);
            toggleLabel.textContent = inlineEditActive ? 'Tamat Edit' : 'Edit Terus';

            document.querySelectorAll('[data-inline-key]').forEach(el => {
                el.setAttribute('contenteditable', inlineEditActive ? 'true' : 'false');
            });

            showToast(inlineEditActive ? 'Mod Suntingan Terus aktif — klik teks atau foto untuk edit.' : 'Mod Suntingan ditutup.');
        });

        document.querySelectorAll('[data-inline-key]').forEach(el => {
            el.addEventListener('blur', async () => {
                if (!inlineEditActive) return;
                const key = el.getAttribute('data-inline-key');
                const value = el.innerText.trim();
                try {
                    const res = await fetch("{{ route('admin.inline.update') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ key, value })
                    });
                    if (res.ok) {
                        showToast('Perubahan disimpan ke pangkalan data!');
                    } else {
                        showToast('Gagal menyimpan perubahan.');
                    }
                } catch (err) {
                    showToast('Ralat sambungan pelayan.');
                }
            });
        });

        // Inline Photo Upload Click Handler
        document.querySelectorAll('[data-inline-photo]').forEach(wrap => {
            wrap.addEventListener('click', () => {
                if (!inlineEditActive) return;
                activePhotoKey = wrap.getAttribute('data-inline-photo');
                photoInput.value = '';
                photoInput.click();
            });
        });

        photoInput?.addEventListener('change', async (e) => {
            const file = e.target.files[0];
            if (!file || !activePhotoKey) return;

            const fd = new FormData();
            fd.append('key', activePhotoKey);
            fd.append('photo', file);

            showToast('Sedang memuat naik gambar...');
            try {
                const res = await fetch("{{ route('admin.inline.photo') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: fd
                });
                const data = await res.json();
                if (res.ok && data.url) {
                    const img = document.getElementById('img-' + activePhotoKey);
                    if (img) img.src = data.url + '?t=' + Date.now();
                    showToast('Foto berjaya dimuat naik & disimpan!');
                } else {
                    showToast('Gagal memuat naik gambar (maks 5MB, JPG/PNG/WebP).');
                }
            } catch (err) {
                showToast('Ralat muat naik gambar.');
            }
        });
        @endauth
    </script>
</body>
</html>
