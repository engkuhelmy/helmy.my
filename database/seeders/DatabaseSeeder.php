<?php

namespace Database\Seeders;

use App\Models\Collaboration;
use App\Models\HeroSlide;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Stat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin CMS user (credentials come from .env — never hardcode them in a public repo)
        $adminEmail = env('ADMIN_EMAIL', 'admin@helmy.my');
        $adminPassword = env('ADMIN_PASSWORD');
        if (empty($adminPassword)) {
            $adminPassword = Str::random(16);
            $this->command?->warn("ADMIN_PASSWORD tidak ditetapkan dalam .env. Kata laluan admin sementara: {$adminPassword}");
        }

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Engku Helmy',
                'password' => Hash::make($adminPassword),
                'email_verified_at' => now(),
            ]
        );

        // Site Settings
        $settings = [
            // Theme & Visuals
            ['key' => 'theme_preset', 'value' => 'obsidian', 'group' => 'design'], // obsidian | crimson | graphite
            ['key' => 'portrait_grayscale', 'value' => '1', 'group' => 'design'],
            ['key' => 'monogram', 'value' => 'EH', 'group' => 'hero'],

            // Hero & Identity
            ['key' => 'display_name', 'value' => 'Engku Helmy', 'group' => 'hero'],
            ['key' => 'full_name', 'value' => 'Engku Anwar Hilmi', 'group' => 'hero'],
            ['key' => 'nickname', 'value' => 'Pak Engku', 'group' => 'hero'],
            ['key' => 'eyebrow', 'value' => 'Kuala Lumpur, Malaysia · Pengasas EA Group Company', 'group' => 'hero'],
            ['key' => 'tagline', 'value' => 'Pakar & Trainer AI Praktikal Malaysia · AI Agent & Vibe Coding', 'group' => 'hero'],
            ['key' => 'hero_summary', 'value' => 'Engku Helmy (Pak Engku AI) ialah Trainer AI Malaysia, pereka kurikulum latihan, dan pembangun sistem AI Agent serta web app tanpa asas coding (Vibe Coding) berpangkalan di Kuala Lumpur — pengasas di sebalik ekosistem KelasAI.my, KerjaAI.my, Filemai.my, Karya Tech, Stark Industri & Wayne Enterprise.', 'group' => 'hero'],
            ['key' => 'hero_cta_primary', 'value' => 'Hubungi Saya', 'group' => 'hero'],
            ['key' => 'hero_cta_secondary', 'value' => 'Lihat Portfolio', 'group' => 'hero'],
            ['key' => 'hero_portrait', 'value' => '/images/portrait-helmy.jpg', 'group' => 'media'],
            ['key' => 'about_portrait', 'value' => '/images/portrait-helmy.jpg', 'group' => 'media'],
            ['key' => 'career_portrait', 'value' => '/images/portrait-helmy.jpg', 'group' => 'media'],
            ['key' => 'signature_text', 'value' => 'Engku Helmy', 'group' => 'about'],

            // About Section
            ['key' => 'about_heading', 'value' => 'TENTANG ENGKU HELMY', 'group' => 'about'],
            ['key' => 'about_p1', 'value' => 'Berasal dari Kuala Terengganu, Terengganu dan kini menetap di Kuala Lumpur / Lembah Klang. Bekas pelajar Perakaunan & Kewangan Islam, Universiti Malaya (UM).', 'group' => 'about'],
            ['key' => 'about_p2', 'value' => 'Pengasas EA Group Company yang merangkumi servis pemasaran digital, e-dagang (e-commerce), teknologi awan (Cloud), pendidikan, makanan, serta produk medikal.', 'group' => 'about'],
            ['key' => 'about_p3', 'value' => 'Pendekatan Kerja: Strategi pemasaran berasaskan data dan bacaan pattern untuk menilai keberkesanan kempen serta menghasilkan pulangan (ROI) yang pantas mengikut industri klien.', 'group' => 'about'],
            ['key' => 'skills_csv', 'value' => 'AI Automation, Digital Marketing, E-Commerce, Data-Driven ROI, No-Code & Web Dev, Live Commerce, Event Management, Curriculum Design', 'group' => 'about'],

            // Career / Expertise Section
            ['key' => 'pull_quote', 'value' => 'DATA, PATTERN & AI — BINA IMPAK & ROI PANTAS.', 'group' => 'career'],
            ['key' => 'career_heading', 'value' => 'KEPAKARAN & PERANAN', 'group' => 'career'],
            ['key' => 'career_timeline', 'value' => '2015 — 2026', 'group' => 'career'],

            // Projects & Collab Section Headings
            ['key' => 'projects_heading', 'value' => 'EKOSISTEM & PROJEK UTAMA', 'group' => 'projects'],
            ['key' => 'projects_subtitle', 'value' => 'Inisiatif teknologi, platform digital, komuniti AI, dan perniagaan aktif di bawah ekosistem EA Group.', 'group' => 'projects'],
            ['key' => 'collab_heading', 'value' => 'KOLABORASI JENAMA & AGENSI', 'group' => 'collaborations'],
            ['key' => 'collab_subtitle', 'value' => 'Dipercayai oleh jenama antarabangsa, korporat serantau, kementerian, dan agensi kerajaan Malaysia.', 'group' => 'collaborations'],

            // Contact & Socials
            ['key' => 'contact_heading', 'value' => 'JEMPUTAN & KOLABORASI', 'group' => 'contact'],
            ['key' => 'contact_subtitle', 'value' => 'Tersedia untuk jemputan bengkel AI, latihan korporat, konsultansi pemasaran digital berasaskan data, dan kolaborasi strategik.', 'group' => 'contact'],
            ['key' => 'github_url', 'value' => 'https://github.com/engkuhelmy', 'group' => 'contact'],
            ['key' => 'tiktok_url', 'value' => 'https://tiktok.com/@engkuhelmy', 'group' => 'contact'],
            ['key' => 'linkedin_url', 'value' => 'https://linkedin.com/in/engkuhelmy', 'group' => 'contact'],
            ['key' => 'whatsapp_url', 'value' => 'https://wa.me/60123456789?text=Assalamualaikum%20Engku%20Helmy%2C%20saya%20ingin%20berhubung%20mengenai%20kolaborasi%20atau%20jemputan.', 'group' => 'contact'],
            ['key' => 'email', 'value' => 'hello@helmy.my', 'group' => 'contact'],
            ['key' => 'cv_url', 'value' => '', 'group' => 'contact'],
            ['key' => 'footer_copyright', 'value' => '© Engku Helmy. All rights reserved.', 'group' => 'contact'],

            // SEO
            ['key' => 'seo_title', 'value' => 'Engku Helmy (Pak Engku AI) — Pakar & Trainer AI Malaysia | AI Agent & Vibe Coding', 'group' => 'seo'],
            ['key' => 'seo_description', 'value' => 'Engku Helmy (Pak Engku AI) ialah Trainer AI Malaysia, pembangun sistem AI Agent & web app, serta pengasas ekosistem KelasAI.my, Karya Tech & EA Academy. Latihan AI korporat, HRDC & praktikal.', 'group' => 'seo'],
            ['key' => 'seo_keywords', 'value' => 'Engku Helmy, Pak Engku AI, Trainer AI Malaysia, Vibe Coding Malaysia, AI Agent Malaysia, Latihan AI Korporat HRDC, EA Group Company, KelasAI.my, KerjaAI.my, Filemai.my, Karya Tech, Stark Industri, Wayne Enterprise', 'group' => 'seo'],
        ];

        foreach ($settings as $item) {
            SiteSetting::updateOrCreate(['key' => $item['key']], $item);
        }
        SiteSetting::clearCache();

        // Hero Slides (01 — 05 editorial carousel matching reference design)
        if (HeroSlide::count() === 0) {
            $slides = [
                [
                    'quote' => 'AI Trainer, Digital Marketing Mentor & Tech Builder.',
                    'description' => 'Membantu usahawan, pencipta kandungan, dan organisasi menguasai pemasaran digital berasaskan data, e-dagang, dan automasi AI.',
                    'link_label' => 'Tentang Saya',
                    'link_url' => '#tentang',
                    'sort_order' => 1,
                ],
                [
                    'quote' => 'Strategi berasaskan data & bacaan pattern untuk ROI pantas.',
                    'description' => 'Pengasas EA Group Company merangkumi pemasaran digital, e-dagang, Cloud, pendidikan, F&B, dan produk medikal.',
                    'link_label' => 'Lihat Kepakaran',
                    'link_url' => '#kepakaran',
                    'sort_order' => 2,
                ],
                [
                    'quote' => 'Membina ekosistem AI & platform digital tempatan.',
                    'description' => 'Penggerak KelasAI.my, Filemai.my, KerjaAI.my, EA Clouds Technology, EA Academy & Training serta Karya Tech.',
                    'link_label' => 'Lihat Ekosistem',
                    'link_url' => '#projek',
                    'sort_order' => 3,
                ],
                [
                    'quote' => '2,000+ tip pemasaran percuma dikongsi sejak MCO.',
                    'description' => 'Master Trainer & Fasilitator Bengkel AI & Web bersama MDEC, MARA, kementerian, dan komuniti usahawan Malaysia.',
                    'link_label' => 'Lihat Kolaborasi',
                    'link_url' => '#kolaborasi',
                    'sort_order' => 4,
                ],
                [
                    'quote' => 'Pak Engku AI — Berita AI Hari Ini & Live Commerce.',
                    'description' => 'Pengarah Konvensyen HIPS di ASWARA KL (2024 & 2025) bersama TikTok Shop Malaysia & Maybank.',
                    'link_label' => 'Hubungi Saya',
                    'link_url' => '#hubungi',
                    'sort_order' => 5,
                ],
            ];
            foreach ($slides as $slide) {
                HeroSlide::create($slide);
            }
        }

        // Stats (4 Bento Cards)
        if (Stat::count() === 0) {
            $stats = [
                [
                    'value' => '10+ Tahun',
                    'label' => 'Pemasaran Digital & E-Dagang',
                    'detail' => 'Strategi kempen berasaskan data & prestasi ROI merentas pelbagai industri.',
                    'icon' => 'trending-up',
                    'sort_order' => 1,
                ],
                [
                    'value' => '5+ Tahun',
                    'label' => 'Pengalaman Antarabangsa',
                    'detail' => 'Pendedahan industri serantau di Brisbane, Australia & Singapura.',
                    'icon' => 'globe',
                    'sort_order' => 2,
                ],
                [
                    'value' => '2,000+',
                    'label' => 'Tip Pemasaran Percuma',
                    'detail' => 'Dikongsi menerusi sesi Zoom & Google Meet bersama komuniti sejak MCO.',
                    'icon' => 'sparkles',
                    'sort_order' => 3,
                ],
                [
                    'value' => 'MDEC / MARA',
                    'label' => 'Master Trainer & Fasilitator',
                    'detail' => 'Mengendalikan bengkel praktikal AI, pembangunan web & pemasaran digital.',
                    'icon' => 'award',
                    'sort_order' => 4,
                ],
            ];
            foreach ($stats as $stat) {
                Stat::create($stat);
            }
        }

        // Services & Roles
        if (Service::count() === 0) {
            $services = [
                [
                    'title' => 'Jurulatih AI & Pereka Kurikulum',
                    'description' => 'Mengendalikan bengkel praktikal no-code web/app development (Gemini, Google AI Studio), automasi AI, dan penerbitan podcast belia.',
                    'icon' => 'cpu',
                    'tags' => 'Gemini, Google AI Studio, No-Code, Automasi AI, Podcast Belia',
                    'sort_order' => 1,
                ],
                [
                    'title' => 'Pembangun Web & Platform Digital',
                    'description' => 'Membangunkan aplikasi web dan platform digital berskala menggunakan Laravel, MariaDB, SQLite3, HTML5/CSS3/JS, Firebase & GitHub Pages.',
                    'icon' => 'code-2',
                    'tags' => 'Laravel, MariaDB, SQLite3, HTML5/CSS3/JS, Firebase, GitHub Pages',
                    'sort_order' => 2,
                ],
                [
                    'title' => 'Pencipta Kandungan & Pemasaran',
                    'description' => 'Hos dan penyelaras live-stream TikTok & Shopee Live, penghasilan UGC/PGC, pengurusan Meta Ads, serta persona kreatif Pak Engku AI (Berita AI Hari Ini).',
                    'icon' => 'video',
                    'tags' => 'TikTok Live, Shopee Live, UGC/PGC, Meta Ads, Pak Engku AI',
                    'sort_order' => 3,
                ],
                [
                    'title' => 'Pengurusan Acara & Konvensyen',
                    'description' => 'Pengurus Projek & Pengarah Konvensyen Himpunan Penulis Swaterbit (HIPS) di ASWARA KL (2024 & 2025) bersama TikTok Shop Malaysia & Maybank.',
                    'icon' => 'calendar-check',
                    'tags' => 'HIPS ASWARA KL, TikTok Shop Malaysia, Maybank, Event Direction',
                    'sort_order' => 4,
                ],
            ];
            foreach ($services as $service) {
                Service::create($service);
            }
        }

        // Projects / Ventures
        if (Project::count() === 0) {
            $projects = [
                [
                    'name' => 'KelasAI.my',
                    'category' => 'EdTech & Komuniti AI',
                    'status' => 'Live',
                    'description' => 'Portal pembelajaran dan komuniti AI Malaysia yang dilengkapi ekosistem profil pengguna serta laluan pembelajaran praktikal.',
                    'url' => 'https://kelasai.my',
                    'icon' => 'graduation-cap',
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Filemai.my',
                    'category' => 'Media & Penstriman',
                    'status' => 'Live',
                    'description' => 'Platform penstriman mikro-drama & filem pendek menegak yang dibina bersama ekosistem Creator Studio untuk pembikin kandungan.',
                    'url' => 'https://filemai.my',
                    'icon' => 'clapperboard',
                    'sort_order' => 2,
                ],
                [
                    'name' => 'KerjaAI.my',
                    'category' => 'Kerjaya & Produktiviti AI',
                    'status' => 'Active',
                    'description' => 'Inisiatif ekosistem kerja, bakat digital, dan peluang kerjaya berasaskan teknologi AI untuk pasaran tempatan dan serantau.',
                    'url' => 'https://kerjaai.my',
                    'icon' => 'briefcase',
                    'sort_order' => 3,
                ],
                [
                    'name' => 'EA Clouds Technology',
                    'category' => 'Teknologi Awan & Infrastruktur',
                    'status' => 'Active',
                    'description' => 'Penyelesaian teknologi awan (Cloud), automasi sistem, dan infrastruktur digital berskala di bawah EA Group Company.',
                    'url' => null,
                    'icon' => 'cloud',
                    'sort_order' => 4,
                ],
                [
                    'name' => 'EA Academy & Training',
                    'category' => 'Latihan Korporat & Kurikulum AI',
                    'status' => 'Active',
                    'description' => 'Latihan praktikal AI, bengkel teknologi HRDC, pembangunan modul latihan Vibe Coding, dan pemerkasaan bakat organisasi di Malaysia.',
                    'url' => null,
                    'icon' => 'book-open',
                    'sort_order' => 5,
                ],
                [
                    'name' => 'Karya Tech',
                    'category' => 'Komuniti Teknologi & Hackathon',
                    'status' => 'Active',
                    'description' => 'Komuniti teknologi, hackathon, bengkel praktikal, dan jaringan pembina produk digital Malaysia.',
                    'url' => null,
                    'icon' => 'users',
                    'sort_order' => 6,
                ],
                [
                    'name' => 'Stark Industri',
                    'category' => 'AI Agents & Agentic AI',
                    'status' => 'Active',
                    'description' => 'Projek fokus kepada pembangunan AI Agents, sistem multi-agent, dan automasi aliran kerja Agentic AI untuk perniagaan.',
                    'url' => null,
                    'icon' => 'bot',
                    'sort_order' => 7,
                ],
                [
                    'name' => 'Wayne Enterprise',
                    'category' => 'Internet of Things (IoT)',
                    'status' => 'Active',
                    'description' => 'Inisiatif teknologi berfokuskan Internet of Things (IoT), integrasi peranti pintar, dan automasi operasi.',
                    'url' => null,
                    'icon' => 'cpu',
                    'sort_order' => 8,
                ],
            ];
            foreach ($projects as $project) {
                Project::create($project);
            }
        }

        // Collaborations
        if (Collaboration::count() === 0) {
            $corporates = [
                ['name' => 'Google Malaysia', 'subtitle' => 'Tech Partner', 'logo_path' => '/images/logos/google.svg'],
                ['name' => 'Google Asia Pacific (APEC)', 'subtitle' => 'Regional', 'logo_path' => '/images/logos/google.svg'],
                ['name' => 'Facebook / Meta Malaysia', 'subtitle' => 'Digital Ecosystem', 'logo_path' => '/images/logos/meta.svg'],
                ['name' => 'Shopee Malaysia', 'subtitle' => 'E-Commerce', 'logo_path' => '/images/logos/shopee.svg'],
                ['name' => 'Mudah.my', 'subtitle' => 'Marketplace', 'logo_path' => null],
                ['name' => 'Rocket Internet', 'subtitle' => 'Germany', 'logo_path' => null],
                ['name' => 'iTrain Asia Sdn Bhd', 'subtitle' => 'Tech Training', 'logo_path' => '/images/logos/itrain-asia.png'],
                ['name' => 'Besedo Sdn Bhd', 'subtitle' => 'Malta & Maldives', 'logo_path' => null],
            ];
            foreach ($corporates as $i => $corp) {
                Collaboration::create([
                    'name' => $corp['name'],
                    'type' => 'corporate',
                    'subtitle' => $corp['subtitle'],
                    'logo_path' => $corp['logo_path'],
                    'sort_order' => $i + 1,
                ]);
            }

            $governments = [
                ['name' => 'Kementerian Kewangan Malaysia (MOF)', 'subtitle' => 'Kementerian', 'logo_path' => '/images/logos/mof.svg'],
                ['name' => 'Kementerian Belia & Sukan (KBS)', 'subtitle' => 'Kementerian', 'logo_path' => '/images/logos/kbs.png'],
                ['name' => 'Kementerian Kemajuan Luar Bandar (KKLW)', 'subtitle' => 'Kementerian', 'logo_path' => '/images/logos/kklw.png'],
                ['name' => 'MDEC', 'subtitle' => 'Agensi Digital', 'logo_path' => '/images/logos/mdec.png'],
                ['name' => 'SITEC', 'subtitle' => 'Selangor Tech', 'logo_path' => '/images/logos/sitec.png'],
                ['name' => 'RISDA', 'subtitle' => 'Agensi', 'logo_path' => '/images/logos/risda.svg'],
                ['name' => 'MADA', 'subtitle' => 'Agensi', 'logo_path' => '/images/logos/mada.png'],
                ['name' => 'KETENGAH', 'subtitle' => 'Agensi', 'logo_path' => '/images/logos/ketengah.png'],
            ];
            foreach ($governments as $i => $gov) {
                Collaboration::create([
                    'name' => $gov['name'],
                    'type' => 'government',
                    'subtitle' => $gov['subtitle'],
                    'logo_path' => $gov['logo_path'],
                    'sort_order' => $i + 1,
                ]);
            }
        }
    }
}
