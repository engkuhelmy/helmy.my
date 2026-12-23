# Prompt: Bina Website Profil Peribadi & Korporat (Editable CMS) — Engku Helmy

## Objektif
Bina satu *single-page personal & corporate profile website* yang moden, responsif (*desktop & mobile*), eksklusif, dan **mempunyai sistem CMS terbina dalam (*editable CMS*)** untuk **Engku Helmy (Pak Engku)** supaya boleh dikongsi sebagai pautan profil rasmi (*shareable profile link*) serta mudah dikemas kini pada bila-bila masa untuk kegunaan laman web *live*.

---

## Arah Rekaan & Estetika (Design System)
- **Tema:** Minimalis, Moden, Korporat & Eksklusif
- **Palet Warna:**
  - **Latar Utama / Aksen Gelap:** Hitam Pekat (`#000000` / `#0A0A0A`) & Kelabu Arang (`#141416` untuk kad gelap)
  - **Latar Bersih / Teks Utama:** Putih Bersih (`#FFFFFF`) & Putih Lembut (`#F5F5F7` untuk seksyen selang-seli)
  - **Aksen / Garisan / Ikon:** Perak Elegan (`#C0C0C0` & `#8E8E93`) dengan *hairline border* (`rgba(192, 192, 192, 0.25)`)
- **Tipografi:** Moden *sans-serif* yang kemas (**Inter**, **Plus Jakarta Sans**, atau **Geist**) dipadankan dengan *monospace* halus (**JetBrains Mono**) untuk label kategori/statistik dengan *visual hierarchy* yang tajam.
- **Susun Atur:** Gabungan *Bento-grid* dan *clean editorial layout* dengan *whitespace* yang luas, animasi *scroll* yang halus (*subtle*, menghormati `prefers-reduced-motion`), dan mesra peranti mudah alih (*mobile-first*).
- **Responsif (Desktop & Mobile):**
  - **Desktop (`1280px+`):** Bahagian *Hero* muat penuh skrin (`100vh`) dengan susun atur seimbang (teks & CTA di kiri, potret korporat di kanan) tanpa teks terpotong atau *overflow*.
  - **Mobile (`320px–768px`):** Susun atur menegak kemas, menu navigasi *hamburger* responsif, tipografi berskala (`clamp()`), butang CTA mesra sentuhan (*touch-friendly*), dan bahagian *Hero* muat skrin dengan jelas walaupun pada skrin kecil (`320px`).
- **Aset Visual:**
  - Ruang *placeholder* (dan fungsi muat naik gambar terus) untuk gambar potret korporat berlatar belakang putih bersih.
  - Logo monogram **EH** (SVG vektor tajam untuk *navbar*, *favicon*, dan *footer*).
  - Bahagian *logo strip / logo grid* monokrom perak/kelabu untuk jenama antarabangsa dan agensi kerajaan.

---

## Struktur & Kandungan Website

### 0. Navigasi Atas (Sticky Header)
- Logo monogram **EH** + nama ringkas (`Engku Helmy`).
- Pautan navigasi pantas: **Tentang**, **Kepakaran**, **Ekosistem**, **Kolaborasi**, dan butang CTA **"Hubungi Saya"**.
- Menu *hamburger* responsif untuk skrin telefon pintar.
- *(Pilihan)* Butang **Kongsi Profil (*Copy Link / QR Code*)** & **Muat Turun Profil (PDF)**.

### 1. Hero Section
- **Label Kecil (*Eyebrow*):** Kuala Lumpur, Malaysia · Founder, EA Group Company
- **Nama:** Engku Helmy *(Engku Anwar Hilmi)*
- **Tagline / Peranan:** AI Trainer, Digital Marketing Mentor & Tech Builder
- **Ringkasan Pendek:** Membantu usahawan, pencipta kandungan, dan organisasi menguasai pemasaran digital berasaskan data, e-dagang, dan automasi AI.
- **CTA Button:**
  - Utama: **"Hubungi Saya"** (terus ke seksyen hubungan / WhatsApp)
  - Sekunder: **"Lihat Portfolio"** (skrol ke Ekosistem & Projek) + pilihan **"Muat Turun Profil / CV (PDF)"**
- **Visual:** Potret korporat berlatar putih bersih (gaya *rounded* atau *framed* dengan *border* perak nipis `#C0C0C0`).

### 2. Statistik & Pencapaian Utama (Infografik / Bento Cards)
- **10+ Tahun** — Pengalaman dalam Pemasaran Digital & E-Dagang
- **5+ Tahun** — Pengalaman Antarabangsa (Brisbane, Australia & Singapura)
- **2,000+** — Tip Pemasaran Percuma Dikongsi (Zoom & Google Meet sejak MCO)
- **MDEC / MARA** — Master Trainer & Fasilitator Bengkel AI & Web

### 3. Tentang Saya (About)
- Berasal dari **Kuala Terengganu, Terengganu** dan kini menetap di **Kuala Lumpur / Lembah Klang**.
- Bekas pelajar **Perakaunan & Kewangan Islam, Universiti Malaya (UM)**.
- **Pengasas EA Group Company** yang merangkumi servis pemasaran digital, e-dagang (*e-commerce*), teknologi awan (*Cloud*), pendidikan, makanan, serta produk medikal.
- **Pendekatan Kerja:** Strategi pemasaran berasaskan data dan bacaan *pattern* untuk menilai keberkesanan kempen serta menghasilkan pulangan (*ROI*) yang pantas mengikut industri klien.
- **Tag Kemahiran (*Pill Badges*):** AI Automation, Digital Marketing, E-Commerce, Data-Driven ROI, No-Code/Web Dev, Live Commerce, Event Management, Curriculum Design.

### 4. Kepakaran & Peranan Semasa (Services & Roles — Bento Grid)
- **Jurulatih AI & Pereka Kurikulum:** Mengendalikan bengkel praktikal *no-code* web/app development (Gemini, Google AI Studio), automasi AI, dan penerbitan *podcast* belia.
- **Pembangun Web & Platform Digital:** Laravel, MariaDB, SQLite3, HTML5/CSS3/JS, Firebase & GitHub Pages.
- **Pencipta Kandungan & Pemasaran:** Hos/penyelaras *live-stream* TikTok & Shopee Live, penghasilan UGC/PGC, pengurusan Meta Ads, serta persona kreatif **Pak Engku AI** (*Berita AI Hari Ini*).
- **Pengurusan Acara:** Pengurus Projek & Pengarah Konvensyen *Himpunan Penulis Swaterbit (HIPS)* di ASWARA KL (2024 & 2025) bersama TikTok Shop Malaysia & Maybank.

### 5. Ekosistem & Projek Utama (Projects / Ventures)
Paparkan dalam kad moden dengan status (*Live / Active*), penerangan ringkas, kategori/teknologi, dan pautan keluar (jika ada):
- **KelasAI.my** — Portal pembelajaran dan komuniti AI dengan ekosistem profil pengguna.
- **Filemai.my** — Platform penstriman mikro-drama & filem pendek menegak bersama *Creator Studio*.
- **KerjaAI.my** — Inisiatif kerjaya, produktiviti, dan ekosistem kerja berasaskan AI.
- **EA Clouds Technology** — Penyelesaian teknologi awan (*Cloud*) & infrastruktur digital perniagaan.
- **EA Academy & Training & Karya Tech** — Inisiatif latihan korporat, pembangunan bakat, teknologi, dan komuniti.
- **Ikan Bakar Sedap Nombor Satu Kuantan** — Perniagaan F&B tepi sungai di Kuantan, Pahang.

### 6. Kolaborasi Jenama Antarabangsa & Agensi Kerajaan (Logo Grid)
Dipaparkan secara tersusun dalam dua kategori (gaya monokrom/perak elegan dengan kesan *hover* halus):
- **Jenama & Korporat:** Google Malaysia, Google Asia Pacific (APEC), Facebook Malaysia, Shopee Malaysia, Mudah.my, Rocket Internet (Germany), iTrain Asia Sdn Bhd, Besedo Sdn Bhd (Malta & Maldives).
- **Kementerian & Agensi:** Kementerian Kewangan Malaysia (MOF), Kementerian Belia & Sukan (KBS), Kementerian Kemajuan Luar Bandar (KKLW), MDEC, SITEC, RISDA, MADA, KETENGAH.

### 7. Bahagian Jemputan, Hubungan & Footer (Contact & Socials)
- **CTA Jemputan / Kolaborasi:** Jemputan sebagai penceramah (*speaker*), jurulatih bengkel AI, konsultansi pemasaran digital, atau kolaborasi strategik.
- **Pautan Terus (dengan Lucide Icons):**
  - **GitHub:** `https://github.com/engkuhelmy`
  - **TikTok:** *(pautan boleh disunting dalam CMS)*
  - **LinkedIn:** *(pautan boleh disunting dalam CMS)*
  - **WhatsApp:** *(pautan terus dengan mesej pra-isi)*
  - **E-mel:** *(pautan `mailto:` boleh disunting dalam CMS)*
- **Fungsi Kongsi Pantas:** Butang *"Salin Pautan Profil"* (*Copy Profile URL*) dengan notifikasi *toast* ringkas.
- **Footer:** Monogram **EH** & hak cipta ringkas: `© Engku Helmy. All rights reserved.`

---

## Keperluan Sistem CMS (Editable CMS untuk Kegunaan Live)
Website ini mesti direka supaya pemilik boleh mengemas kini kandungan sendiri tanpa perlu menyunting kod secara manual:

1. **Mod Suntingan (*CMS Control Center*):**
   - Boleh dibuka melalui butang admin tersembunyi/terapung atau pintasan papan kekunci (contoh: `Ctrl + Shift + E` atau parameter URL `?admin=1`) dengan pilihan PIN/kata laluan mudah supaya pelawat awam tidak melihat antaramuka editor.
2. **Suntingan Terus (*In-Place Editing*):**
   - Semua teks utama (Hero, Statistik, Tentang Saya, Kepakaran, CTA, Pautan Sosial, dan SEO Title/Description) boleh disunting terus pada halaman atau melalui panel sisi CMS.
3. **Muat Naik Foto & Aset Visual (*Upload Photo*):**
   - Menyokong muat naik gambar potret korporat, logo monogram **EH**, dan logo kolaborasi (PNG/JPG/WebP) terus dari komputer/telefon — ditukar secara automatik ke *Base64* (untuk mod *static single-file*) atau dimuat naik ke **Firebase Storage / Supabase Storage** (untuk mod *live cloud CMS*).
4. **Pengurusan Item Dinamik (CRUD):**
   - Boleh **Tambah, Sunting, Susun Semula, dan Padam** item bagi bahagian **Statistik**, **Kepakaran**, **Ekosistem & Projek**, **Kolaborasi/Agensi**, dan **Pautan Sosial**.
5. **Simpan & Terbit (*Save & Publish*):**
   - **Mod Tanpa Backend (GitHub Pages / Static):** Simpan draf ke `localStorage`, sokongan *Export/Import JSON* untuk sandaran (*backup*), dan butang **"Export & Download `index.html`"** yang menjana fail HTML bersih sedia *deploy* dengan semua suntingan serta gambar telah tertanam.
   - **Mod Live Cloud (Pilihan Naik Taraf):** Struktur data JSON yang bersih (`siteState`) supaya mudah disambungkan ke **Firebase Firestore / Supabase / GitHub API** bagi kemas kini *real-time* terus pada laman web *live*.

---

## Keperluan Teknikal, SEO & Kualiti Production
- **Teknologi:** Bina menggunakan **HTML5, CSS3 (Tailwind CSS), dan Vanilla JavaScript** (sedia *deploy* terus ke **GitHub Pages / Vercel / Cloudflare Pages** tanpa *build step* rumit), atau struktur **Next.js + Tailwind CSS** jika digabungkan dengan *live backend CMS*.
- **Ikonografi:** Gunakan **Lucide Icons** (gaya garisan halus, warna perak `#C0C0C0` / monokrom).
- **SEO & Shareable Link Preview:**
  - Meta tag SEO lengkap (`title`, `description`, `keywords`, `canonical`).
  - **Open Graph (`og:title`, `og:description`, `og:image`, `og:url`)** & **Twitter Card** supaya pratonton pautan nampak profesional apabila dikongsi di WhatsApp, LinkedIn, dan media sosial.
  - **JSON-LD (`Schema.org` `Person` & `Organization`)** untuk pengindeksan Google yang lebih baik.
- **Kebolehcapaian & Prestasi:**
  - Kontras hitam-putih-perak yang tajam (mematuhi piawaian kebolehcapaian WCAG).
  - Pemuatan pantas (*lazy loading* untuk imej bawah skrin, fon web dioptimumkan, kod kemas dan modular).
