<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel CMS — Engku Helmy</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .cms-input {
            width: 100%;
            background: #070709;
            border: 1px solid rgba(255, 255, 255, 0.14);
            padding: 0.6rem 0.85rem;
            font-size: 0.875rem;
            color: #ffffff;
            outline: none;
            transition: border-color 0.2s;
        }
        .cms-input:focus { border-color: #C0C0C0; }
        .cms-label {
            display: block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #A1A1AA;
            margin-bottom: 0.4rem;
        }
    </style>
</head>
<body class="bg-[#060608] text-white min-h-screen">
    @php
        $activeTab = request('tab', 'profil');
        $tabs = [
            'profil' => ['label' => 'Profil & Tema', 'icon' => 'user'],
            'media' => ['label' => 'Foto & CV', 'icon' => 'image'],
            'slides' => ['label' => 'Slaid Hero', 'icon' => 'sliders'],
            'stats' => ['label' => 'Statistik', 'icon' => 'bar-chart-3'],
            'services' => ['label' => 'Kepakaran', 'icon' => 'cpu'],
            'projects' => ['label' => 'Ekosistem', 'icon' => 'layers'],
            'collaborations' => ['label' => 'Kolaborasi', 'icon' => 'building-2'],
            'contact' => ['label' => 'Hubungan & SEO', 'icon' => 'globe'],
            'security' => ['label' => 'Keselamatan', 'icon' => 'shield'],
        ];
    @endphp

    {{-- Top Admin Header --}}
    <header class="sticky top-0 z-40 bg-[#0A0A0C]/95 backdrop-blur-md border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 border border-[#C0C0C0]/60 flex items-center justify-center font-extrabold text-xs tracking-[0.14em]">
                    {{ $settings['monogram'] ?? 'EH' }}
                </span>
                <div>
                    <div class="text-sm font-bold leading-tight">Engku Helmy CMS</div>
                    <div class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#8E8E93]">Laravel · SQLite Live Database</div>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('home') }}" target="_blank"
                   class="px-3.5 py-2 border border-white/25 text-xs font-semibold hover:border-white transition inline-flex items-center gap-1.5">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">Lihat Laman Live</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="px-3.5 py-2 bg-white/10 hover:bg-white/20 text-xs font-mono uppercase tracking-wider transition">
                        Log Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-8 py-8">
        {{-- Status & Validation Alerts --}}
        @if(session('status'))
            <div class="mb-6 border border-emerald-500/40 bg-emerald-500/10 text-emerald-200 px-4 py-3 text-sm flex items-center justify-between">
                <span>{{ session('status') }}</span>
                <a href="{{ route('home') }}" target="_blank" class="font-mono text-xs underline">Semak Perubahan &rarr;</a>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 border border-red-500/40 bg-red-500/10 text-red-200 px-4 py-3 text-xs space-y-1">
                @foreach($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

            {{-- Sidebar Navigation Tabs --}}
            <aside class="lg:col-span-3 border border-white/10 bg-[#111114] p-3">
                <nav class="flex lg:flex-col gap-1 overflow-x-auto lg:overflow-visible pb-1 lg:pb-0">
                    @foreach($tabs as $key => $meta)
                        <a href="{{ route('admin.dashboard', ['tab' => $key]) }}"
                           class="shrink-0 flex items-center gap-3 px-3.5 py-2.5 text-xs font-semibold transition {{ $activeTab === $key ? 'bg-white text-black' : 'text-[#A1A1AA] hover:text-white hover:bg-white/5' }}">
                            <i data-lucide="{{ $meta['icon'] }}" class="w-4 h-4"></i>
                            <span>{{ $meta['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </aside>

            {{-- Main Content Area --}}
            <section class="lg:col-span-9 border border-white/10 bg-[#111114] p-6 sm:p-8">

                {{-- =================================================
                     TAB 1: PROFIL & TEMA
                   ================================================= --}}
                @if($activeTab === 'profil')
                    <h2 class="text-xl font-extrabold mb-1">Profil Utama, Biografi &amp; Tema Rekaan</h2>
                    <p class="text-xs text-[#8E8E93] mb-6">Semua perubahan disimpan terus ke pangkalan data SQLite dan dikemas kini serta-merta di laman utama.</p>

                    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
                        @csrf
                        <input type="hidden" name="_tab" value="profil">
                        <input type="hidden" name="_section" value="design">

                        {{-- Theme Picker --}}
                        <div class="p-5 border border-white/10 bg-[#0A0A0D] space-y-4">
                            <div class="font-mono text-xs uppercase tracking-[0.18em] text-[#C0C0C0]">Arah Rekaan &amp; Tema</div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                @php $currentTheme = $settings['theme_preset'] ?? 'obsidian'; @endphp
                                <label class="cursor-pointer border p-3.5 transition {{ $currentTheme === 'obsidian' ? 'border-white bg-white/10' : 'border-white/15 hover:border-white/40' }}">
                                    <input type="radio" name="theme_preset" value="obsidian" class="hidden" {{ $currentTheme === 'obsidian' ? 'checked' : '' }}>
                                    <div class="flex items-center gap-2 mb-1.5">
                                        <span class="w-4 h-4 bg-black border border-[#C0C0C0]"></span>
                                        <span class="text-xs font-bold">Obsidian &amp; Perak</span>
                                    </div>
                                    <div class="text-[11px] text-[#8E8E93]">Hitam pekat, putih bersih &amp; perak elegan (spec .md)</div>
                                </label>
                                <label class="cursor-pointer border p-3.5 transition {{ $currentTheme === 'crimson' ? 'border-white bg-white/10' : 'border-white/15 hover:border-white/40' }}">
                                    <input type="radio" name="theme_preset" value="crimson" class="hidden" {{ $currentTheme === 'crimson' ? 'checked' : '' }}>
                                    <div class="flex items-center gap-2 mb-1.5">
                                        <span class="w-4 h-4 bg-[#DC0000] border border-white/40"></span>
                                        <span class="text-xs font-bold">Editorial Crimson</span>
                                    </div>
                                    <div class="text-[11px] text-[#8E8E93]">Gaya majalah merah-hitam-putih (gambar rujukan)</div>
                                </label>
                                <label class="cursor-pointer border p-3.5 transition {{ $currentTheme === 'graphite' ? 'border-white bg-white/10' : 'border-white/15 hover:border-white/40' }}">
                                    <input type="radio" name="theme_preset" value="graphite" class="hidden" {{ $currentTheme === 'graphite' ? 'checked' : '' }}>
                                    <div class="flex items-center gap-2 mb-1.5">
                                        <span class="w-4 h-4 bg-[#22242A] border border-[#D4D4D8]"></span>
                                        <span class="text-xs font-bold">Graphite Studio</span>
                                    </div>
                                    <div class="text-[11px] text-[#8E8E93]">Kelabu arang lembut &amp; perak monokrom</div>
                                </label>
                            </div>
                            <label class="inline-flex items-center gap-2.5 text-xs text-[#D4D4D8] cursor-pointer pt-1">
                                <input type="checkbox" name="portrait_grayscale" value="1" class="accent-white w-4 h-4"
                                    {{ ($settings['portrait_grayscale'] ?? '1') === '1' ? 'checked' : '' }}>
                                <span>Aktifkan kesan potret editorial Hitam &amp; Putih (*Monochrome B&amp;W*)</span>
                            </label>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="cms-label">Nama Paparan</label>
                                <input type="text" name="display_name" class="cms-input" value="{{ $settings['display_name'] ?? '' }}">
                            </div>
                            <div>
                                <label class="cms-label">Nama Penuh</label>
                                <input type="text" name="full_name" class="cms-input" value="{{ $settings['full_name'] ?? '' }}">
                            </div>
                            <div>
                                <label class="cms-label">Monogram / Nama Panggilan</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="monogram" class="cms-input" value="{{ $settings['monogram'] ?? 'EH' }}" placeholder="EH">
                                    <input type="text" name="nickname" class="cms-input" value="{{ $settings['nickname'] ?? 'Pak Engku' }}" placeholder="Pak Engku">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="cms-label">Eyebrow Hero</label>
                                <input type="text" name="eyebrow" class="cms-input" value="{{ $settings['eyebrow'] ?? '' }}">
                            </div>
                            <div>
                                <label class="cms-label">Teks Tandatangan Editorial</label>
                                <input type="text" name="signature_text" class="cms-input" value="{{ $settings['signature_text'] ?? 'Engku Helmy' }}">
                            </div>
                        </div>

                        <div>
                            <label class="cms-label">Tagline / Peranan Utama</label>
                            <input type="text" name="tagline" class="cms-input" value="{{ $settings['tagline'] ?? '' }}">
                        </div>

                        <div>
                            <label class="cms-label">Ringkasan Pendek Hero</label>
                            <textarea name="hero_summary" rows="2" class="cms-input">{{ $settings['hero_summary'] ?? '' }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="cms-label">Butang CTA Utama</label>
                                <input type="text" name="hero_cta_primary" class="cms-input" value="{{ $settings['hero_cta_primary'] ?? '' }}">
                            </div>
                            <div>
                                <label class="cms-label">Butang CTA Sekunder</label>
                                <input type="text" name="hero_cta_secondary" class="cms-input" value="{{ $settings['hero_cta_secondary'] ?? '' }}">
                            </div>
                        </div>

                        <hr class="border-white/10">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="cms-label">Tajuk Tentang Saya</label>
                                <input type="text" name="about_heading" class="cms-input" value="{{ $settings['about_heading'] ?? '' }}">
                            </div>
                            <div>
                                <label class="cms-label">Garis Masa Tepi (Timeline)</label>
                                <input type="text" name="career_timeline" class="cms-input" value="{{ $settings['career_timeline'] ?? '' }}">
                            </div>
                        </div>

                        <div>
                            <label class="cms-label">Perenggan Biografi 1</label>
                            <textarea name="about_p1" rows="2" class="cms-input">{{ $settings['about_p1'] ?? '' }}</textarea>
                        </div>
                        <div>
                            <label class="cms-label">Perenggan Biografi 2</label>
                            <textarea name="about_p2" rows="2" class="cms-input">{{ $settings['about_p2'] ?? '' }}</textarea>
                        </div>
                        <div>
                            <label class="cms-label">Perenggan Biografi 3 (Pendekatan Kerja / ROI)</label>
                            <textarea name="about_p3" rows="2" class="cms-input">{{ $settings['about_p3'] ?? '' }}</textarea>
                        </div>

                        <div>
                            <label class="cms-label">Tag Kemahiran (Dipisahkan dengan koma)</label>
                            <input type="text" name="skills_csv" class="cms-input" value="{{ $settings['skills_csv'] ?? '' }}">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="cms-label">Petikan Besar Editorial (Pull Quote)</label>
                                <input type="text" name="pull_quote" class="cms-input" value="{{ $settings['pull_quote'] ?? '' }}">
                            </div>
                            <div>
                                <label class="cms-label">Tajuk Seksyen Kepakaran</label>
                                <input type="text" name="career_heading" class="cms-input" value="{{ $settings['career_heading'] ?? '' }}">
                            </div>
                        </div>

                        <button type="submit" class="px-6 py-3 bg-white text-black font-bold text-sm hover:bg-[#E5E5E7] transition">
                            Simpan Semua Perubahan
                        </button>
                    </form>

                {{-- =================================================
                     TAB 2: FOTO & CV UPLOAD
                   ================================================= --}}
                @elseif($activeTab === 'media')
                    <h2 class="text-xl font-extrabold mb-1">Muat Naik Foto Potret &amp; Profil PDF</h2>
                    <p class="text-xs text-[#8E8E93] mb-6">Muat naik gambar terus ke pelayan Laravel (`public/uploads/`). Sokongan JPG, PNG, WebP (maks 5MB) dan fail CV PDF (maks 10MB).</p>

                    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        <input type="hidden" name="_tab" value="media">

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            @foreach([
                                'hero_portrait' => 'Potret Hero Utama',
                                'about_portrait' => 'Potret Kad Tentang Saya',
                                'career_portrait' => 'Potret Seksyen Kepakaran',
                            ] as $key => $title)
                                <div class="border border-white/10 bg-[#0A0A0D] p-4 flex flex-col justify-between">
                                    <div>
                                        <div class="cms-label">{{ $title }}</div>
                                        <div class="aspect-[3/4] bg-black border border-white/10 overflow-hidden mb-3">
                                            <img src="{{ $settings[$key] ?? '/images/portrait-helmy.jpg' }}"
                                                 alt="{{ $title }}"
                                                 class="w-full h-full object-cover object-top">
                                        </div>
                                    </div>
                                    <input type="file" name="{{ $key }}" accept="image/png,image/jpeg,image/webp"
                                           class="block w-full text-xs text-[#A1A1AA] file:mr-3 file:py-1.5 file:px-3 file:border-0 file:bg-white file:text-black file:font-semibold file:text-xs hover:file:bg-[#E5E5E7]">
                                </div>
                            @endforeach
                        </div>

                        <div class="border border-white/10 bg-[#0A0A0D] p-5 space-y-3">
                            <div class="cms-label">Fail Profil / CV (PDF)</div>
                            @if(!empty($settings['cv_url']))
                                <div class="text-xs text-emerald-300 font-mono">
                                    Fail semasa: <a href="{{ $settings['cv_url'] }}" target="_blank" class="underline">{{ $settings['cv_url'] }}</a>
                                </div>
                            @else
                                <div class="text-xs text-[#8E8E93]">Tiada fail PDF dimuat naik lagi. Butang muat turun akan muncul di footer secara automatik selepas dimuat naik.</div>
                            @endif
                            <input type="file" name="cv_file" accept="application/pdf"
                                   class="block w-full text-xs text-[#A1A1AA] file:mr-3 file:py-2 file:px-4 file:border-0 file:bg-white file:text-black file:font-semibold file:text-xs">
                        </div>

                        <button type="submit" class="px-6 py-3 bg-white text-black font-bold text-sm hover:bg-[#E5E5E7] transition">
                            Muat Naik &amp; Simpan Media
                        </button>
                    </form>

                {{-- =================================================
                     TAB 3: HERO SLIDES (01 — 05)
                   ================================================= --}}
                @elseif($activeTab === 'slides')
                    <h2 class="text-xl font-extrabold mb-1">Slaid Hero Editorial (Prev / Next)</h2>
                    <p class="text-xs text-[#8E8E93] mb-6">Urus senarai petikan bergilir `01 — 05` pada bahagian Hero.</p>

                    <div class="space-y-4 mb-8">
                        @foreach($slides as $slide)
                            <div class="border border-white/10 bg-[#0A0A0D] p-4">
                                <form method="POST" action="{{ route('admin.slides.update', $slide) }}" class="space-y-3">
                                    @csrf @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                        <div class="sm:col-span-10">
                                            <label class="cms-label">Tajuk / Petikan #{{ $loop->iteration }}</label>
                                            <input type="text" name="quote" class="cms-input" value="{{ $slide->quote }}" required>
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="cms-label">Susunan</label>
                                            <input type="number" name="sort_order" class="cms-input" value="{{ $slide->sort_order }}">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="cms-label">Penerangan</label>
                                        <textarea name="description" rows="2" class="cms-input" required>{{ $slide->description }}</textarea>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="cms-label">Label Pautan</label>
                                            <input type="text" name="link_label" class="cms-input" value="{{ $slide->link_label }}">
                                        </div>
                                        <div>
                                            <label class="cms-label">URL / Anchor</label>
                                            <input type="text" name="link_url" class="cms-input" value="{{ $slide->link_url }}">
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 pt-1">
                                        <button type="submit" class="px-4 py-2 bg-white text-black text-xs font-bold">Kemaskini</button>
                                </form>
                                <form method="POST" action="{{ route('admin.slides.destroy', $slide) }}" onsubmit="return confirm('Padam slaid ini?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-2 border border-red-500/40 text-red-300 text-xs hover:bg-red-500/15">Padam</button>
                                </form>
                                    </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-white/10 pt-6">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-[#C0C0C0] mb-4">+ Tambah Slaid Baharu</h3>
                        <form method="POST" action="{{ route('admin.slides.store') }}" class="space-y-3">
                            @csrf
                            <input type="text" name="quote" class="cms-input" placeholder="Tajuk / Petikan ringkas" required>
                            <textarea name="description" rows="2" class="cms-input" placeholder="Penerangan ringkas" required></textarea>
                            <div class="grid grid-cols-2 gap-3">
                                <input type="text" name="link_label" class="cms-input" placeholder="Label pautan (cth: Lihat Projek)">
                                <input type="text" name="link_url" class="cms-input" placeholder="#projek">
                            </div>
                            <button type="submit" class="px-5 py-2.5 bg-white text-black text-xs font-bold">Tambah Slaid</button>
                        </form>
                    </div>

                {{-- =================================================
                     TAB 4: STATISTIK BENTO
                   ================================================= --}}
                @elseif($activeTab === 'stats')
                    <h2 class="text-xl font-extrabold mb-1">Statistik &amp; Pencapaian Utama</h2>
                    <p class="text-xs text-[#8E8E93] mb-6">Urus kad pencapaian infografik (ikon menggunakan nama Lucide seperti `trending-up`, `globe`, `sparkles`, `award`).</p>

                    <div class="space-y-4 mb-8">
                        @foreach($stats as $stat)
                            <div class="border border-white/10 bg-[#0A0A0D] p-4">
                                <form method="POST" action="{{ route('admin.stats.update', $stat) }}" class="space-y-3">
                                    @csrf @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                                        <div>
                                            <label class="cms-label">Nilai</label>
                                            <input type="text" name="value" class="cms-input" value="{{ $stat->value }}" required>
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="cms-label">Label</label>
                                            <input type="text" name="label" class="cms-input" value="{{ $stat->label }}" required>
                                        </div>
                                        <div>
                                            <label class="cms-label">Ikon Lucide</label>
                                            <input type="text" name="icon" class="cms-input" value="{{ $stat->icon }}">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                        <div class="sm:col-span-10">
                                            <label class="cms-label">Huraian Ringkas</label>
                                            <input type="text" name="detail" class="cms-input" value="{{ $stat->detail }}">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="cms-label">Susunan</label>
                                            <input type="number" name="sort_order" class="cms-input" value="{{ $stat->sort_order }}">
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <button type="submit" class="px-4 py-2 bg-white text-black text-xs font-bold">Kemaskini</button>
                                </form>
                                <form method="POST" action="{{ route('admin.stats.destroy', $stat) }}" onsubmit="return confirm('Padam statistik ini?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-2 border border-red-500/40 text-red-300 text-xs">Padam</button>
                                </form>
                                    </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-white/10 pt-6">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-[#C0C0C0] mb-4">+ Tambah Statistik Baharu</h3>
                        <form method="POST" action="{{ route('admin.stats.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @csrf
                            <input type="text" name="value" class="cms-input" placeholder="Nilai (cth: 10+ Tahun)" required>
                            <input type="text" name="label" class="cms-input" placeholder="Label (cth: Pemasaran Digital)" required>
                            <input type="text" name="detail" class="cms-input sm:col-span-2" placeholder="Huraian ringkas">
                            <input type="text" name="icon" class="cms-input" placeholder="Ikon Lucide (cth: award)">
                            <button type="submit" class="px-5 py-2.5 bg-white text-black text-xs font-bold">Tambah Statistik</button>
                        </form>
                    </div>

                {{-- =================================================
                     TAB 5: KEPAKARAN & PERANAN
                   ================================================= --}}
                @elseif($activeTab === 'services')
                    <h2 class="text-xl font-extrabold mb-1">Kepakaran &amp; Peranan Semasa</h2>
                    <p class="text-xs text-[#8E8E93] mb-6">Tambah atau sunting perkhidmatan, peranan, dan kemahiran utama.</p>

                    <div class="space-y-4 mb-8">
                        @foreach($services as $service)
                            <div class="border border-white/10 bg-[#0A0A0D] p-4">
                                <form method="POST" action="{{ route('admin.services.update', $service) }}" class="space-y-3">
                                    @csrf @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                        <div class="sm:col-span-7">
                                            <label class="cms-label">Tajuk Peranan</label>
                                            <input type="text" name="title" class="cms-input" value="{{ $service->title }}" required>
                                        </div>
                                        <div class="sm:col-span-3">
                                            <label class="cms-label">Ikon Lucide</label>
                                            <input type="text" name="icon" class="cms-input" value="{{ $service->icon }}">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="cms-label">Susunan</label>
                                            <input type="number" name="sort_order" class="cms-input" value="{{ $service->sort_order }}">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="cms-label">Penerangan</label>
                                        <textarea name="description" rows="2" class="cms-input" required>{{ $service->description }}</textarea>
                                    </div>
                                    <div>
                                        <label class="cms-label">Tag (Pisahkan dengan koma)</label>
                                        <input type="text" name="tags" class="cms-input" value="{{ $service->tags }}">
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <button type="submit" class="px-4 py-2 bg-white text-black text-xs font-bold">Kemaskini</button>
                                </form>
                                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Padam kepakaran ini?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-2 border border-red-500/40 text-red-300 text-xs">Padam</button>
                                </form>
                                    </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-white/10 pt-6">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-[#C0C0C0] mb-4">+ Tambah Kepakaran Baharu</h3>
                        <form method="POST" action="{{ route('admin.services.store') }}" class="space-y-3">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <input type="text" name="title" class="cms-input sm:col-span-2" placeholder="Tajuk Kepakaran" required>
                                <input type="text" name="icon" class="cms-input" placeholder="Ikon (cpu, code-2, video)">
                            </div>
                            <textarea name="description" rows="2" class="cms-input" placeholder="Penerangan lengkap" required></textarea>
                            <input type="text" name="tags" class="cms-input" placeholder="Tag dipisahkan koma (cth: Laravel, AI, Meta Ads)">
                            <button type="submit" class="px-5 py-2.5 bg-white text-black text-xs font-bold">Tambah Kepakaran</button>
                        </form>
                    </div>

                {{-- =================================================
                     TAB 6: EKOSISTEM & PROJEK
                   ================================================= --}}
                @elseif($activeTab === 'projects')
                    <h2 class="text-xl font-extrabold mb-1">Ekosistem &amp; Projek Utama</h2>
                    <p class="text-xs text-[#8E8E93] mb-6">Urus semua platform digital, komuniti, dan perniagaan aktif.</p>

                    <div class="space-y-4 mb-8">
                        @foreach($projects as $project)
                            <div class="border border-white/10 bg-[#0A0A0D] p-4">
                                <form method="POST" action="{{ route('admin.projects.update', $project) }}" class="space-y-3">
                                    @csrf @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                        <div class="sm:col-span-5">
                                            <label class="cms-label">Nama Projek / Jenama</label>
                                            <input type="text" name="name" class="cms-input" value="{{ $project->name }}" required>
                                        </div>
                                        <div class="sm:col-span-3">
                                            <label class="cms-label">Kategori</label>
                                            <input type="text" name="category" class="cms-input" value="{{ $project->category }}" required>
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="cms-label">Status</label>
                                            <input type="text" name="status" class="cms-input" value="{{ $project->status }}" required>
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="cms-label">Susunan</label>
                                            <input type="number" name="sort_order" class="cms-input" value="{{ $project->sort_order }}">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="cms-label">Penerangan</label>
                                        <textarea name="description" rows="2" class="cms-input" required>{{ $project->description }}</textarea>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="cms-label">URL Web (Pilihan)</label>
                                            <input type="text" name="url" class="cms-input" value="{{ $project->url }}" placeholder="https://...">
                                        </div>
                                        <div>
                                            <label class="cms-label">Ikon Lucide</label>
                                            <input type="text" name="icon" class="cms-input" value="{{ $project->icon }}">
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <button type="submit" class="px-4 py-2 bg-white text-black text-xs font-bold">Kemaskini</button>
                                </form>
                                <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Padam projek ini?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-2 border border-red-500/40 text-red-300 text-xs">Padam</button>
                                </form>
                                    </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-white/10 pt-6">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-[#C0C0C0] mb-4">+ Tambah Projek Baharu</h3>
                        <form method="POST" action="{{ route('admin.projects.store') }}" class="space-y-3">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <input type="text" name="name" class="cms-input" placeholder="Nama Projek" required>
                                <input type="text" name="category" class="cms-input" placeholder="Kategori (cth: EdTech & AI)" required>
                                <input type="text" name="status" class="cms-input" value="Live" placeholder="Live / Active" required>
                            </div>
                            <textarea name="description" rows="2" class="cms-input" placeholder="Penerangan projek" required></textarea>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <input type="text" name="url" class="cms-input" placeholder="URL (cth: https://kelasai.my)">
                                <input type="text" name="icon" class="cms-input" placeholder="Ikon Lucide (layers, cloud, briefcase)">
                            </div>
                            <button type="submit" class="px-5 py-2.5 bg-white text-black text-xs font-bold">Tambah Projek</button>
                        </form>
                    </div>

                {{-- =================================================
                     TAB 7: KOLABORASI JENAMA & AGENSI
                   ================================================= --}}
                @elseif($activeTab === 'collaborations')
                    <h2 class="text-xl font-extrabold mb-1">Kolaborasi Jenama &amp; Agensi Kerajaan</h2>
                    <p class="text-xs text-[#8E8E93] mb-6">Tambah jenama antarabangsa atau kementerian/agensi, termasuk pilihan muat naik fail logo rasmi.</p>

                    <div class="border border-white/10 bg-[#0A0A0D] p-5 mb-8">
                        <h3 class="text-xs font-mono uppercase tracking-[0.18em] text-[#C0C0C0] mb-4">+ Tambah Organisasi</h3>
                        <form method="POST" action="{{ route('admin.collaborations.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @csrf
                            <input type="text" name="name" class="cms-input" placeholder="Nama Organisasi / Agensi" required>
                            <select name="type" class="cms-input">
                                <option value="corporate">Jenama &amp; Korporat Antarabangsa</option>
                                <option value="government">Kementerian &amp; Agensi Kerajaan</option>
                            </select>
                            <input type="text" name="subtitle" class="cms-input" placeholder="Label kecil (cth: Tech Partner / Agensi)">
                            <input type="file" name="logo" accept="image/*" class="block w-full text-xs text-[#A1A1AA] file:mr-2 file:py-2 file:px-3 file:border-0 file:bg-white file:text-black file:font-semibold file:text-xs">
                            <div class="sm:col-span-2">
                                <button type="submit" class="px-5 py-2.5 bg-white text-black text-xs font-bold">Tambah Kolaborasi</button>
                            </div>
                        </form>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($collaborations as $collab)
                            <div class="border border-white/10 bg-[#0A0A0D] p-4 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="font-mono text-[10px] uppercase tracking-wider text-[#8E8E93]">
                                        {{ $collab->type === 'corporate' ? 'Korporat' : 'Kerajaan / Agensi' }}
                                    </div>
                                    <div class="text-sm font-bold truncate">{{ $collab->name }}</div>
                                    @if($collab->subtitle)
                                        <div class="text-xs text-[#A1A1AA]">{{ $collab->subtitle }}</div>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('admin.collaborations.destroy', $collab) }}" onsubmit="return confirm('Padam organisasi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 border border-red-500/40 text-red-300 text-xs hover:bg-red-500/15">Padam</button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                {{-- =================================================
                     TAB 8: HUBUNGAN & SEO
                   ================================================= --}}
                @elseif($activeTab === 'contact')
                    <h2 class="text-xl font-extrabold mb-1">Pautan Sosial, Hubungan &amp; SEO</h2>
                    <p class="text-xs text-[#8E8E93] mb-6">Tetapkan pautan hubungan terus dan metadata pratonton pautan (*Open Graph / SEO*).</p>

                    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5">
                        @csrf
                        <input type="hidden" name="_tab" value="contact">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="cms-label">Tajuk Seksyen Hubungi</label>
                                <input type="text" name="contact_heading" class="cms-input" value="{{ $settings['contact_heading'] ?? '' }}">
                            </div>
                            <div>
                                <label class="cms-label">E-mel Rasmi</label>
                                <input type="email" name="email" class="cms-input" value="{{ $settings['email'] ?? '' }}">
                            </div>
                        </div>

                        <div>
                            <label class="cms-label">Penerangan Hubungi</label>
                            <textarea name="contact_subtitle" rows="2" class="cms-input">{{ $settings['contact_subtitle'] ?? '' }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="cms-label">GitHub URL</label>
                                <input type="url" name="github_url" class="cms-input" value="{{ $settings['github_url'] ?? '' }}">
                            </div>
                            <div>
                                <label class="cms-label">TikTok URL</label>
                                <input type="url" name="tiktok_url" class="cms-input" value="{{ $settings['tiktok_url'] ?? '' }}">
                            </div>
                            <div>
                                <label class="cms-label">LinkedIn URL</label>
                                <input type="url" name="linkedin_url" class="cms-input" value="{{ $settings['linkedin_url'] ?? '' }}">
                            </div>
                            <div>
                                <label class="cms-label">WhatsApp Link (wa.me)</label>
                                <input type="url" name="whatsapp_url" class="cms-input" value="{{ $settings['whatsapp_url'] ?? '' }}">
                            </div>
                        </div>

                        <div>
                            <label class="cms-label">Teks Hak Cipta Footer</label>
                            <input type="text" name="footer_copyright" class="cms-input" value="{{ $settings['footer_copyright'] ?? '' }}">
                        </div>

                        <hr class="border-white/10">

                        <div class="font-mono text-xs uppercase tracking-[0.18em] text-[#C0C0C0]">SEO &amp; Open Graph</div>
                        <div>
                            <label class="cms-label">SEO Title</label>
                            <input type="text" name="seo_title" class="cms-input" value="{{ $settings['seo_title'] ?? '' }}">
                        </div>
                        <div>
                            <label class="cms-label">SEO Description</label>
                            <textarea name="seo_description" rows="2" class="cms-input">{{ $settings['seo_description'] ?? '' }}</textarea>
                        </div>
                        <div>
                            <label class="cms-label">SEO Keywords</label>
                            <input type="text" name="seo_keywords" class="cms-input" value="{{ $settings['seo_keywords'] ?? '' }}">
                        </div>

                        <button type="submit" class="px-6 py-3 bg-white text-black font-bold text-sm hover:bg-[#E5E5E7] transition">
                            Simpan Hubungan &amp; SEO
                        </button>
                    </form>

                {{-- =================================================
                     TAB 9: KESELAMATAN ADMIN
                   ================================================= --}}
                @elseif($activeTab === 'security')
                    <h2 class="text-xl font-extrabold mb-1">Keselamatan Akaun Admin</h2>
                    <p class="text-xs text-[#8E8E93] mb-6">Tukar kata laluan lalai sebelum melancarkan laman web ini secara rasmi (*production*).</p>

                    <form method="POST" action="{{ route('admin.password.update') }}" class="space-y-4 max-w-md">
                        @csrf
                        <div>
                            <label class="cms-label">Kata Laluan Semasa</label>
                            <input type="password" name="current_password" class="cms-input" required>
                        </div>
                        <div>
                            <label class="cms-label">Kata Laluan Baharu (Min 6 aksara)</label>
                            <input type="password" name="new_password" class="cms-input" required>
                        </div>
                        <div>
                            <label class="cms-label">Sahkan Kata Laluan Baharu</label>
                            <input type="password" name="new_password_confirmation" class="cms-input" required>
                        </div>
                        <button type="submit" class="px-6 py-3 bg-white text-black font-bold text-sm hover:bg-[#E5E5E7] transition">
                            Tukar Kata Laluan
                        </button>
                    </form>
                @endif

            </section>
        </div>
    </main>

    <script>
        if (window.lucide) lucide.createIcons();
    </script>
</body>
</html>
