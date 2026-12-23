<!DOCTYPE html>
<html lang="ms" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $articleUrl = 'https://helmy.my/articles/' . $article['slug'];
        $articleGraph = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Article',
                    '@id' => $articleUrl . '#article',
                    'headline' => $article['title'],
                    'description' => $article['meta_description'],
                    'datePublished' => $article['published_at'],
                    'dateModified' => $article['updated_at'] ?? $article['published_at'],
                    'inLanguage' => 'ms-MY',
                    'mainEntityOfPage' => $articleUrl,
                    'image' => 'https://helmy.my/images/portrait-helmy.jpg',
                    'author' => [
                        '@type' => 'Person',
                        '@id' => 'https://helmy.my/#person',
                        'name' => 'Engku Helmy',
                        'alternateName' => 'Pak Engku AI',
                        'url' => 'https://helmy.my/',
                    ],
                    'publisher' => [
                        '@type' => 'Person',
                        'name' => 'Engku Helmy (Pak Engku AI)',
                        'url' => 'https://helmy.my/',
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    '@id' => $articleUrl . '#faq',
                    'mainEntity' => array_map(fn ($f) => [
                        '@type' => 'Question',
                        'name' => $f['q'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $f['a'],
                        ],
                    ], $article['faqs'] ?? []),
                ],
            ],
        ];
    @endphp
    <title>{{ $article['meta_title'] }}</title>
    <meta name="description" content="{{ $article['meta_description'] }}">
    <meta name="author" content="Engku Helmy (Pak Engku AI)">
    <link rel="canonical" href="{{ $articleUrl }}" />

    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Engku Helmy — Pak Engku AI">
    <meta property="og:url" content="{{ $articleUrl }}">
    <meta property="og:title" content="{{ $article['meta_title'] }}">
    <meta property="og:description" content="{{ $article['meta_description'] }}">
    <meta property="og:image" content="https://helmy.my/images/portrait-helmy.jpg">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' fill='%230A0A0A'/%3E%3Crect x='4' y='4' width='56' height='56' fill='none' stroke='%23C0C0C0' stroke-width='2'/%3E%3Ctext x='50%25' y='54%25' text-anchor='middle' dominant-baseline='middle' fill='%23FFFFFF' font-family='sans-serif' font-weight='800' font-size='26'%3EEH%3C/text%3E%3C/svg%3E">

    <script type="application/ld+json">{!! json_encode($articleGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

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

    {{-- Top Navigation --}}
    <header class="bg-[#060608] text-white border-b border-white/10">
        <div class="max-w-4xl mx-auto px-5 sm:px-8 py-5 flex items-center justify-between">
            <a href="/" class="inline-flex items-center gap-3">
                <span class="w-9 h-9 border border-[#C0C0C0]/60 flex items-center justify-center font-extrabold text-xs tracking-[0.14em] text-white">
                    {{ $settings['monogram'] ?? 'EH' }}
                </span>
                <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-white/80">Engku Helmy</span>
            </a>
            <div class="flex items-center gap-5 text-xs font-semibold">
                <a href="/articles" class="text-white/75 hover:text-white transition">&larr; Semua Artikel</a>
                <a href="/#hubungi" class="px-3.5 py-2 border border-white/30 hover:bg-white hover:text-black transition text-[11px] uppercase tracking-wider">Tempah Latihan</a>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-5 sm:px-8 py-12 sm:py-16">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="font-mono text-[11px] text-[#8E8E93] mb-6 flex flex-wrap items-center gap-2">
            <a href="/" class="hover:text-[#0A0A0A]">Home</a>
            <span>/</span>
            <a href="/articles" class="hover:text-[#0A0A0A]">Artikel</a>
            <span>/</span>
            <span class="text-[#0A0A0A]">{{ $article['category'] }}</span>
        </nav>

        {{-- Article Header --}}
        <article>
            <div class="flex flex-wrap items-center gap-3 font-mono text-[11px] uppercase tracking-[0.16em] text-[#6E6E73] mb-4">
                <span class="px-2.5 py-1 bg-[#F5F5F7] border border-[#E5E5EA] text-[#0A0A0A]">{{ $article['category'] }}</span>
                <span>{{ $article['reading_time'] }}</span>
                <span>·</span>
                <time datetime="{{ $article['published_at'] }}">{{ $article['published_at'] }}</time>
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold tracking-[-0.03em] leading-[1.15] text-[#0A0A0A] mb-8">
                {{ $article['title'] }}
            </h1>

            {{-- 1. TL;DR / Ringkasan Pantas Box (GEO Citation Box) --}}
            <div class="bg-[#0A0A0A] text-white p-6 sm:p-7 mb-10 border-l-4 border-[#C0C0C0]">
                <div class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#C0C0C0] mb-2">
                    TL;DR · Ringkasan Pantas
                </div>
                <p class="text-sm sm:text-[15px] leading-relaxed text-white/90">
                    {{ $article['tldr'] }}
                </p>
            </div>

            {{-- 2. Structured Body Sections --}}
            <div class="space-y-10">
                @foreach($article['sections'] as $section)
                    <section>
                        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#0A0A0A] mb-4">
                            {{ $section['heading'] }}
                        </h2>
                        <div class="space-y-4 text-[15px] leading-[1.85] text-[#424245]">
                            @foreach($section['paragraphs'] as $p)
                                <p>{{ $p }}</p>
                            @endforeach
                        </div>
                        @if(!empty($section['bullets']))
                            <ul class="mt-5 space-y-2.5">
                                @foreach($section['bullets'] as $b)
                                    <li class="flex items-start gap-3 text-[14.5px] leading-relaxed text-[#27272A]">
                                        <span class="w-1.5 h-1.5 bg-[#0A0A0A] mt-2.5 shrink-0"></span>
                                        <span>{{ $b }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @endforeach

                {{-- 3. Comparison Table --}}
                @if(!empty($article['table']))
                    <section>
                        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#0A0A0A] mb-4">
                            {{ $article['table']['caption'] }}
                        </h2>
                        <div class="overflow-x-auto border border-[#E5E5EA]">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead>
                                    <tr class="bg-[#0A0A0A] text-white">
                                        @foreach($article['table']['headers'] as $th)
                                            <th class="p-3.5 sm:p-4 font-mono text-[11px] uppercase tracking-wider font-semibold">{{ $th }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E5E5EA]">
                                    @foreach($article['table']['rows'] as $row)
                                        <tr class="odd:bg-white even:bg-[#FAFAFB]">
                                            @foreach($row as $cIdx => $cell)
                                                <td class="p-3.5 sm:p-4 align-top {{ $cIdx === 0 ? 'font-bold text-[#0A0A0A]' : 'text-[#424245]' }}">{{ $cell }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>
                @endif

                {{-- 4. Article FAQ Section --}}
                @if(!empty($article['faqs']))
                    <section class="pt-4">
                        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#0A0A0A] mb-5">
                            Soalan Lazim (FAQ)
                        </h2>
                        <div class="space-y-3">
                            @foreach($article['faqs'] as $idx => $faq)
                                <details class="group bg-[#FAFAFB] border border-[#E5E5EA] open:bg-white open:border-[#0A0A0A]" @if($idx === 0) open @endif>
                                    <summary class="list-none cursor-pointer p-5 flex items-center justify-between gap-4 font-bold text-sm sm:text-[15px] text-[#0A0A0A]">
                                        <span>{{ $faq['q'] }}</span>
                                        <i data-lucide="plus" class="w-4 h-4 shrink-0 text-[#52525B] group-open:rotate-45 transition-transform"></i>
                                    </summary>
                                    <div class="px-5 pb-5 text-sm leading-relaxed text-[#52525B]">
                                        {{ $faq['a'] }}
                                    </div>
                                </details>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            {{-- 5. Author Bio Box (Linking Back to /) --}}
            <aside class="mt-14 p-6 sm:p-8 bg-[#FAFAFB] border border-[#E5E5EA] flex flex-col sm:flex-row items-start sm:items-center gap-6">
                <img src="/images/portrait-helmy.jpg" alt="Engku Helmy (Pak Engku AI)"
                     class="w-20 h-20 object-cover object-top grayscale border border-[#D4D4D8] shrink-0">
                <div class="flex-1">
                    <div class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#6E6E73]">Ditulis Oleh</div>
                    <h3 class="text-lg font-extrabold text-[#0A0A0A] mt-0.5">
                        <a href="/" class="hover:underline">Engku Helmy (Pak Engku AI)</a>
                    </h3>
                    <p class="text-xs sm:text-sm text-[#52525B] mt-1.5 leading-relaxed">
                        Pakar &amp; Trainer AI Malaysia, pereka kurikulum latihan, dan pembangun sistem AI Agent &amp; aplikasi web di sebalik KelasAI.my, KerjaAI.my, Filemai.my, Karya Tech &amp; EA Academy.
                    </p>
                    <div class="mt-3 flex flex-wrap gap-3 text-xs font-bold">
                        <a href="/" class="underline text-[#0A0A0A]">Lihat Profil Rasmi &rarr;</a>
                        <a href="/#hubungi" class="text-[#52525B] hover:text-[#0A0A0A]">Jemput untuk Bengkel AI</a>
                    </div>
                </div>
            </aside>
        </article>

        {{-- Other Published Articles --}}
        @if(count($otherArticles) > 0)
            <section class="mt-14 pt-10 border-t border-[#E5E5EA]">
                <h2 class="font-mono text-xs font-bold uppercase tracking-[0.2em] text-[#6E6E73] mb-5">Bacaan Seterusnya</h2>
                <div class="grid grid-cols-1 gap-4">
                    @foreach($otherArticles as $other)
                        <a href="/articles/{{ $other['slug'] }}" class="p-5 border border-[#E5E5EA] hover:border-[#0A0A0A] transition flex items-center justify-between gap-4">
                            <div>
                                <div class="font-mono text-[10px] uppercase tracking-wider text-[#8E8E93]">{{ $other['category'] }}</div>
                                <div class="text-base font-bold text-[#0A0A0A] mt-1">{{ $other['title'] }}</div>
                            </div>
                            <i data-lucide="arrow-up-right" class="w-4 h-4 shrink-0 text-[#52525B]"></i>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <footer class="bg-[#060608] text-white border-t border-white/10 py-10 mt-10">
        <div class="max-w-4xl mx-auto px-5 sm:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-mono text-[#71717A]">
            <span>{{ $settings['footer_copyright'] ?? '© Engku Helmy. All rights reserved.' }}</span>
            <div class="flex items-center gap-5">
                <a href="/" class="hover:text-white transition">Profil Utama</a>
                <a href="/articles" class="hover:text-white transition">Artikel</a>
                <a href="/llms.txt" class="hover:text-white transition">llms.txt</a>
            </div>
        </div>
    </footer>

    <script>
        if (window.lucide) lucide.createIcons();
    </script>
</body>
</html>
