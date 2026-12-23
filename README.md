# helmy.my

Laman profil peribadi & korporat rasmi **Engku Helmy (Pak Engku)** — AI Trainer, Digital Marketing Mentor & Tech Builder.

Dibina dengan **Laravel 13**, **SQLite**, **Blade**, **Tailwind CSS** dan **Lucide Icons**, lengkap dengan CMS terbina dalam.

## Ciri utama

- Rekaan editorial gaya majalah (hero split, watermark nama, kad potret bertingkat, pull-quote, timeline menegak).
- Responsif untuk desktop dan mudah alih.
- CMS admin di `/admin`: profil & tema, muat naik foto & CV PDF, slaid hero, statistik, kepakaran, ekosistem projek, kolaborasi (dengan logo), pautan sosial & SEO, tukar kata laluan.
- Mod "Edit Terus": sunting teks dan tukar foto terus di laman utama apabila log masuk.
- SEO, Open Graph dan Schema.org JSON-LD untuk pratonton pautan yang kemas.

## Pemasangan

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Tetapkan login admin dalam `.env`:

```env
ADMIN_EMAIL=admin@helmy.my
ADMIN_PASSWORD=kata-laluan-yang-kuat
```

Kemudian:

```bash
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

- Laman utama: http://127.0.0.1:8000
- Panel CMS: http://127.0.0.1:8000/admin (atau `Ctrl + Shift + E` di laman utama)

## Ujian

```bash
php artisan test
```

## Deploy

Ini aplikasi PHP/Laravel, jadi ia perlu hos yang menjalankan PHP 8.3+ (contoh: VPS, Laravel Forge, Ploi, cPanel dengan PHP, Railway, Render). GitHub Pages hanya menyokong fail statik dan tidak boleh menjalankan Laravel.

Pastikan `storage/`, `bootstrap/cache/`, `database/` dan `public/uploads/` boleh ditulis oleh pelayan web.

Spesifikasi reka bentuk asal: [docs/website-prompt.md](docs/website-prompt.md).
