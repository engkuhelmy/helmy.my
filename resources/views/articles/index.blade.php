<!DOCTYPE html>
<html lang="ms" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel &amp; Panduan AI Malaysia — Engku Helmy (Pak Engku AI)</title>
    <meta name="description" content="Koleksi panduan praktikal AI Malaysia, Vibe Coding, AI Agent, latihan korporat HRDC, dan kajian kes produk digital oleh Engku Helmy (Pak Engku AI).">
    <meta name="author" content="Engku Helmy (Pak Engku AI)">
    <link rel="canonical" href="https://helmy.my/articles" />

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Engku Helmy — Pak Engku AI">
    <meta property="og:url" content="https://helmy.my/articles">
    <meta property="og:title" content="Artikel &amp; Panduan AI Malaysia — Engku Helmy (Pak Engku AI)">
    <meta property="og:description" content="Panduan praktikal AI Malaysia, Vibe Coding, AI Agent &amp; latihan korporat oleh Engku Helmy.">
    <meta property="og:image" content="https://helmy.my/images/portrait-helmy.jpg">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' fill='%230A0A0A'/%3E%3Crect x='4' y='4' width='56' height='56' fill='none' stroke='%23C0C0C0' stroke-width='2'/%3E%3Ctext x='50%25' y='54%25' text-anchor='middle' dominant-baseline='middle' fill='%23FFFFFF' font-family='sans-serif' font-weight='800' font-size='26'%3EEH%3C/text%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="bg-white text-[#0A0A0A] antialiased">

    {{-- Top Dark Header --}}
    <header class="bg-[#060608] text-white border-b border-white/10">
        <div class="max-w-[1180px] mx-auto px-5 sm:px-10 lg:px-12 py-6 flex items-center justify-between">
            <a href="/" class="inline-flex items-center gap-3 group">
                <span class="w-10 h-10 border border-[#C0C0C0]/60 flex items-center justify-center font-extrabold text-sm tracking-[0.14em] text-white group-hover:border-white transition">
                    {{ $settings['monogram'] ?? 'EH' }}
                </span>
                <span class="font-mono text-[11px] uppercase tracking-[0.22em] text-white/75 group-hover:text-white transition">
                    Engku Helmy
                </span>
            </a>
            <nav class="flex items-center gap-6 text-xs font-semibold">
                <a href="/" class="text-white/75 hover:text-white transition">&larr; Profil Utama</a>
                <a href="/#hubungi" class="px-4 py-2 border border-white/35 hover:bg-white hover:text-black transition uppercase tracking-wider text-[11px]">
                    Hubungi Saya
                </a>
            </nav>
        </div>

        <div class="max-w-[1180px] mx-auto px-5 sm:px-10 lg:px-12 py-14 sm:py-20">
            <div class="inline-flex items-center gap-3 font-mono text-[11px] uppercase tracking-[0.22em] text-[#C0C0C0] mb-4">
                <span class="w-6 h-[1px] bg-[#C0C0C0]"></span>
                <span>Hab Pengetahuan · GEO Content Hub</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-[-0.03em] leading-[1.1] max-w-3xl">
                Artikel &amp; Panduan Praktikal AI Malaysia
            </h1>
            <p class="text-sm sm:text-base text-[#A1A1AA] mt-4 max-w-2xl leading-relaxed">
                Panduan berstruktur tentang latihan AI korporat, Vibe Coding untuk non-coder, pembangunan AI Agent, dan kajian kes produk digital tempatan oleh <strong class="text-white">Engku Helmy (Pak Engku AI)</strong>.
            </p>
        </div>
    </header>

    {{-- Published Full Pillar Articles --}}
    <main class="max-w-[1180px] mx-auto px-5 sm:px-10 lg:px-12 py-16 sm:py-20">
        <div class="flex items-center justify-between border-b border-[#E5E5EA] pb-4 mb-8">
            <h2 class="font-mono text-xs font-bold uppercase tracking-[0.2em] text-[#0A0A0A]">
                Panduan Terbitan Penuh ({{ count($articles) }})
            </h2>
            <span class="font-mono text-[11px] text-[#8E8E93]">Dikemas kini 2026</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-20">
            @foreach($articles as $article)
                <article class="border border-[#E5E5EA] bg-white hover:border-[#0A0A0A] hover:shadow-[0_14px_40px_rgba(0,0,0,0.06)] transition p-7 flex flex-col justify-between group">
                    <div>
                        <div class="flex items-center justify-between gap-2 font-mono text-[10px] uppercase tracking-[0.18em] text-[#6E6E73] mb-4">
                            <span class="px-2.5 py-1 bg-[#F5F5F7] border border-[#E5E5EA] text-[#0A0A0A]">{{ $article['category'] }}</span>
                            <span>{{ $article['reading_time'] }}</span>
                        </div>
                        <h3 class="text-xl font-extrabold tracking-tight leading-snug text-[#0A0A0A] group-hover:underline">
                            <a href="/articles/{{ $article['slug'] }}">{{ $article['title'] }}</a>
                        </h3>
                        <p class="text-sm text-[#52525B] mt-3 leading-relaxed">
                            {{ $article['tldr'] }}
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-[#F4F4F5] flex items-center justify-between">
                        <span class="font-mono text-[11px] text-[#8E8E93]">{{ $article['published_at'] }}</span>
                        <a href="/articles/{{ $article['slug'] }}"
                           class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#0A0A0A]">
                            <span>Baca Panduan</span>
                            <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Upcoming Pillar Content Blueprints (Not indexed as thin pages) --}}
        <section aria-labelledby="roadmap-heading" class="bg-[#FAFAFB] border border-[#E5E5EA] p-7 sm:p-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#E5E5EA] pb-5 mb-6">
                <div>
                    <div class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#6E6E73] mb-2">Pelan Kandungan Pillar</div>
                    <h2 id="roadmap-heading" class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#0A0A0A]">
                        Topik Panduan Akan Datang ({{ count($roadmap) }})
                    </h2>
                </div>
                <span class="font-mono text-[11px] text-[#8E8E93]">Siri Penerbitan 2026/2027</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                @foreach($roadmap as $idx => $item)
                    <div class="bg-white border border-[#E5E5EA] p-4 sm:p-5 flex items-start gap-4">
                        <span class="font-mono text-xs font-bold text-[#8E8E93] pt-0.5">
                            {{ str_pad($idx + 3, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div class="flex-1">
                            <div class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#8E8E93] mb-1">
                                {{ $item['category'] }} · Draf
                            </div>
                            <div class="text-sm font-bold text-[#0A0A0A] leading-snug">
                                {{ $item['title'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>

    {{-- Minimal Footer --}}
    <footer class="bg-[#060608] text-white border-t border-white/10 py-10">
        <div class="max-w-[1180px] mx-auto px-5 sm:px-10 lg:px-12 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-mono text-[#71717A]">
            <span>{{ $settings['footer_copyright'] ?? '© Engku Helmy. All rights reserved.' }}</span>
            <div class="flex items-center gap-5">
                <a href="/" class="hover:text-white transition">Profil Utama</a>
                <a href="/llms.txt" class="hover:text-white transition">llms.txt</a>
                <a href="/sitemap.xml" class="hover:text-white transition">sitemap.xml</a>
            </div>
        </div>
    </footer>

    <script>
        if (window.lucide) lucide.createIcons();
    </script>
</body>
</html>
