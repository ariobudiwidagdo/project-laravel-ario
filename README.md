
<p align="center">
  <img alt="NusantaraLocal — Jelajah Lokal Nusantara" src="https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=Elegant%20travel%20logo%20feather%20quill%20with%20lavender%20purple%20to%20amber%20gold%20gradient%2C%20minimal%20flat%20vector%20on%20dark%20navy%20background%2C%20wordmark%20%22NusaLocal%22%20serif%20font&image_size=square_hd" width="110" height="110" style="border-radius:18px;box-shadow:0 10px 30px -5px rgba(139,92,246,0.45);">
</p>

<h3 align="center">
  <a href="#">
    <img src="https://readme-typing-svg.demolab.com?font=Fraunces&weight=800&size=34&duration=4200&pause=900&color=8B5CF6&center=true&vCenter=true&width=560&height=70&lines=NusantaraLocal;Jelajah+Lokal%2C+Temukan+Cerita+Nyata" alt="Jelajah Lokal, Temukan Cerita Nyata">
  </a>
</h3>

<p align="center">
  <strong>Portal direktori lokal serbaguna — UMKM Unggulan · Destinasi Wisata · Artikel &amp; Berita Lokal</strong><br>
  Dibuat dengan desain antarmuka modern <em>glassmorphism + asymmetrical bento grid</em> dan Laravel 11 backend best-practices.
  <br><br>
  <a href="#-project-links">🔗 Links</a> &nbsp;•&nbsp;
  <a href="#%EF%B8%8F-screenshots">🖼️ Screenshots</a> &nbsp;•&nbsp;
  <a href="#-fitur-utama">✨ Fitur</a> &nbsp;•&nbsp;
  <a href="#%EF%B8%8F-tech-stack">🛠️ Tech Stack</a> &nbsp;•&nbsp;
  <a href="#-cara-menjalankan">🚀 Cara Run</a>
</p>

---

<div align="center">

![Laravel 11](https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP 8.2](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Tailwind CSS 3](https://img.shields.io/badge/Tailwind_CSS-3-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-5-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3-2d3442?style=for-the-badge&logo=alpine.js&logoColor=8BC0D9)
![SQLite](https://img.shields.io/badge/SQLite-ZeroConfig-003B57?style=for-the-badge&logo=sqlite&logoColor=white)
![License MIT](https://img.shields.io/badge/License-MIT-8b5cf6?style=for-the-badge)

</div>

---

## 📋 Gambaran Umum

**NusantaraLocal** adalah proyek web portal direktori lokal yang mengkategorikan konten ke dalam **tiga modul utama**:

| Modul | Deskripsi |
|---|---|
| 🏪 **UMKM Unggulan** | Direktori usaha mikro, kecil, dan menengah (kuliner, kerajinan, fashion, jasa, pertanian, dst.) beserta profil owner, kontak, lokasi, dan galeri. |
| 🌋 **Destinasi Pariwisata** | Katalog tempat wisata (alam, budaya, kuliner, religi, buatan) dengan info lokasi, HTM, rating, dan popularitas. |
| 📰 **Berita &amp; Artikel Lokal** | Portal artikel/cerita daerah (budaya, ekonomi, event, wisata, opini) dengan author attribution dan SEO-friendly slug. |

> 💡 **Catatan untuk Interviewer / Portfolio:** Konsep domain *mirip* dengan portal lokal daerah seperti lokalkotim.id, namun **identitas visual, warna brand, layout, komponen UI, dan pola interaksi didesain 100% dari awal agar TIDAK SAMA PERSIS**.
> Frontend menggunakan design system custom: palette **Lavender Purple (#8b5cf6)** · **Amber Gold** · **Dark Slate Ink** · **Cream**, ditambah **glassmorphism navbars**, **asymmetrical bento hero grid**, blob decoration mesh, dan typography 3-family system (serif brand + sans body + mono).

---

## 🔗 Project Links

> ⚠️ **Ganti placeholder di bawah ini** dengan URL Github / Demo / Google Drive Anda yang sebenarnya sebelum di-upload!

| Aset | URL |
|---|---|
| 🐙 **Github Repository** | `https://github.com/`**USERNAME_GITHUB_ANDA**`/nusantaralocal` |
| 🚀 **Demo Online (Production)** | `https://demo.nusantaralocal.`**domain-anda**.com |
| 💻 **Local Development** | `http://localhost:8000/` (default `php artisan serve --port=8000`) |
| 📁 **Google Drive** (PDF + Screenshots) | `https://drive.google.com/drive/folders/`**ID_FOLDER_ANDA** *(akses: **Siapa saja yang memiliki link dapat melihat**)* |

---

## 🖼️ Screenshots

> 📂 Letakkan semua gambar screenshot di folder **`./screenshots/`** (sejajar dengan file `README.md` ini).
> Jika screenshot belum ada, placeholder teks deskripsi akan tetap tampil rapi.

---

### 1️⃣ Home · Beranda (Asymmetrical Bento Hero)

<img alt="Home Page Preview" src="./screenshots/01-home-full.png" width="900" style="max-width:100%;border-radius:14px;border:1px solid #e5e7eb;box-shadow:0 10px 30px -10px rgba(15,23,42,0.2);">

<details>
<summary>ℹ️ Detail halaman Home</summary>

- Hero section **asymmetrical bento grid** (satu card landscape besar + 2 card portrait mini stats + 1 card CTA)
- Glassmorphism sticky navbar (backdrop-blur + ring border ink-100/60)
- Blob mesh purple gradient &amp; amber decoration sebagai latar
- Section **Pilih Petualangan Kamu** (6 category cards rounded-xl)
- Section **Karya Tangan Terbaik** (UMKM unggulan)
- Section **Surgawi, Yang Belum Banyak Tahu** (Destinasi Wisata pilihan)
- Section **Bacaan Menginspirasi Hari Ini** (Featured article + artikel list)
- Section CTA **Jadilah Bagian dari #BanggaBuatanLokal**
- Footer 4 kolom: Jelajahi, Kategori Populer, Kantor, Newsletter + Socials

</details>

---

### 2️⃣ Direktori UMKM Unggulan

<img alt="UMKM Listing" src="./screenshots/02-umkm-index-full.png" width="900" style="max-width:100%;border-radius:14px;border:1px solid #e5e7eb;box-shadow:0 10px 30px -10px rgba(15,23,42,0.2);">

<details>
<summary>ℹ️ Detail halaman UMKM</summary>

- Sidebar filter: **Kategori**, **Kecamatan**, **Sort** (Terbaru · Terpopuler · Rating Tertinggi)
- Searchbar lokal: *Cari nama UMKM...*
- Grid 3 kolom cards Jade/Gold gradient dengan icon category, rating bintang, nama UMKM, owner, excerpt, dan badge status verified
- Pagination Tailwind-styled (Showing 1 to 15 of 47 results)

</details>

---

### 3️⃣ Destinasi Wisata · Pariwisata

<img alt="Pariwisata Listing" src="./screenshots/03-pariwisata-full.png" width="900" style="max-width:100%;border-radius:14px;border:1px solid #e5e7eb;box-shadow:0 10px 30px -10px rgba(15,23,42,0.2);">

<details>
<summary>ℹ️ Detail halaman Pariwisata</summary>

- Top tabs quick filter: 🌍 Semua · 🌿 Alam · 🎭 Budaya · 🍜 Kuliner · 🏛️ Sejarah · 🕌 Religi · 🎡 Buatan
- Searchbar destinasi + sidebar kategori lengkap
- Featured card 1 besar pertama diikuti grid kompak 2 kolom
- Setiap card menampilkan: kategori icon · rating ⭐ · nama destinasi · 📍 lokasi kecamatan · 🎟️ HTM / harga tiket

</details>

---

### 4️⃣ Berita &amp; Artikel Lokal

<img alt="Berita Listing" src="./screenshots/04-berita-full.png" width="900" style="max-width:100%;border-radius:14px;border:1px solid #e5e7eb;box-shadow:0 10px 30px -10px rgba(15,23,42,0.2);">

<details>
<summary>ℹ️ Detail halaman Berita</summary>

- **Hero Featured 1 kolom** dengan excerpt panjang, author, tanggal, views count, tombol Baca Selengkapnya
- Grid 6 card featured selanjutnya (icon category + badge ⭐ Featured)
- Sidebar kanan: Search · Kategori lengkap · **🔥 5 Artikel Terpopuler** dengan views tertinggi
- List compact artikel lain: icon page · title · read time · category · date · views counter
- Pagination di bagian bawah

</details>

---

### 5️⃣ Authentication (Login · Register · Forgot)

<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;">
  <div>
    <p align="center"><strong>🔐 Login</strong></p>
    <img alt="Login" src="./screenshots/05-login-full.png" style="width:100%;border-radius:12px;border:1px solid #e5e7eb;box-shadow:0 8px 20px -8px rgba(139,92,246,0.35);">
  </div>
  <div>
    <p align="center"><strong>🎉 Register</strong></p>
    <img alt="Register" src="./screenshots/06-register-full.png" style="width:100%;border-radius:12px;border:1px solid #e5e7eb;box-shadow:0 8px 20px -8px rgba(245,158,11,0.35);">
  </div>
  <div>
    <p align="center"><strong>🪄 Lupa Password</strong></p>
    <img alt="Forgot Password" src="./screenshots/07-forgot-password-full.png" style="width:100%;border-radius:12px;border:1px solid #e5e7eb;box-shadow:0 8px 20px -8px rgba(20,184,166,0.35);">
  </div>
</div>

<details>
<summary>ℹ️ Detail halaman Auth</summary>

- Layout split: sisi kiri card form **glassmorphism**, sisi kanan illustration area dengan decorative blob gradient lavender/amber
- Typography headline brand font Fraunces serif
- **OAuth Buttons** (Google · Apple ID · Github) — siap integrasi Socialite
- Laravel Breeze standard fields: Email, Password, Konfirmasi Password, checkbox Remember me
- Link antara pages: *"Daftar sekarang →"*, *"← Kembali ke Masuk"*, *"Lupa sandi?"*

</details>

---

### 6️⃣ (Bonus) Admin Panel Dashboard · User Profile

> 📌 Screenshot tambahan: buka `/admin/dashboard` (login sebagai admin) dan halaman `/profile/edit` untuk melengkapi portofolio Anda.

| Halaman | Keterangan |
|---|---|
| ⚙️ **Admin Dashboard** | 4 stat cards gradient (Violet · Gold · Jade · Sky) + Recent UMKM list + Top Articles + Progress bars Status Overview (UMKM &amp; Articles) |
| 👤 **Profile Edit** | Avatar gradient, role badge (Admin/Editor/User), 2 section cards: Profil Data + Ubah Password, session alert border-l-brand-500 |
| 🏪 **Admin UMKM CRUD** | DataTables listing + filter + Create/Edit form dengan upload cover image, verifikasi status Draft → Active |
| 📰 **Admin Artikel** | CRUD artikel, draft/publish toggle, rich text body, category &amp; tag selection |
| 🗺️ **Admin Pariwisata** | CRUD destinasi, lokasi, HTM, rating, gallery upload |
| 🔎 **Pencarian Global** (`/cari`) | Satu kolom pencarian lintas 3 modul (UMKM + Wisata + Artikel) menggunakan LengthAwarePaginator manual dari Collection merge |

---

## ✨ Fitur Utama

<div align="center">
  <img src="https://streak-stats.demolab.com/demo/?user=demo&theme=ambient-gradient&hide_border=true" alt="Feature Highlight" height="0" style="opacity:0;">
</div>

```text
🗂️ 3 CORE MODULES       🔐 RBAC AUTH          🎨 SENIOR-LEVEL UI
├── UMKM Unggulan      ├─ Login/Register      ├─ Glassmorphism navbars & cards
│   ├── Kategori       ├─ Email Verify        ├─ Asymmetrical Bento Hero Grid
│   ├── Kecamatan      ├─ Lupa/Reset Pass     ├─ Blob mesh gradient decoration
│   └─ Rating/Status   └─ Role 3 Level        ├─ 3-Font Typography System
│      (Admin/Editor/User)                      (Fraunces Serif + Plus Jakarta
├── Pariwisata                              └─  Sans + JetBrains Mono)
│   ├── 6 Jenis Wisata
│   ├── HTM / Harga Tiket      🚀 BACKEND BEST PRACTICES
│   └─ Lokasi + Rating         ├─ Form Request Validation
│                              ├─ Eloquent Relationships + Eager Loading
└── Berita & Artikel           ├─ Policy Authorization (app/Policies/)
    ├── Featured Hero          ├─ Service Container
    ├── Author Attribution     ├─ Migrations · Factories · Seeders
    ├── Read-time · Views      ├─ SQLite default · MySQL/PG compatible
    └─ SEO Slug unique         └─ Pint · Pest Tests (Feature tests ready)
```

---

## 🛠️ Tech Stack

### Backend (Laravel 11 · PHP 8.2+)

| Layer | Teknologi | Versi | Keterangan |
|---|---|---|---|
| **Framework** | Laravel | `^11.9` | [routes/web.php](file:///Users/macbookpro2017/Documents/trae_projects/project-laravel-ario/routes/web.php) — routes Bahasa Indonesia |
| **PHP** | PHP Runtime | `^8.2` | Union types, readonly properties, readonly classes |
| **Auth Scaffold** | Laravel Breeze | `^2.2` | Blade stack + Alpine.js — [resources/views/auth](file:///Users/macbookpro2017/Documents/trae_projects/project-laravel-ario/resources/views/auth) |
| **Image Handling** | Intervention Image Laravel | `^1.0` | Upload, resize, fit gambar cover/avatar |
| **Authorization** | Laravel Policies | — | [app/Policies/](file:///Users/macbookpro2017/Documents/trae_projects/project-laravel-ario/app/Policies) — UmkmPolicy · ArticlePolicy · TourismPolicy · CategoryPolicy |
| **Database (Default)** | SQLite — file-based | PDO | `database/database.sqlite` — zero-config, tinggal pakai |
| **Alternatif DB** | MySQL / PostgreSQL | — | Cukup ganti `DB_CONNECTION` di `.env` (migrations universal) |
| **Helpers** | GeneralHelper | — | [app/Helpers/GeneralHelper.php](file:///Users/macbookpro2017/Documents/trae_projects/project-laravel-ario/app/Helpers/GeneralHelper.php) — robust `format_number_id(int|string|float|null)` type coercion |
| **Testing** | Pest / PHPUnit Pint |  | `tests/Feature/SmokeTest.php` — HTTP 200 smoke tests ready |

### Frontend (Custom Design System)

| Layer | Teknologi | Versi | Keterangan |
|---|---|---|---|
| **Build Tool** | Vite | `^5.0` | `vite.config.js` — HMR, alias `@/`, build assets ke `public/build/` |
| **CSS Framework** | Tailwind CSS | `^3.4` | Custom tokens: palette `brand/violet` · `gold/amber` · `ink` · `cream` · shadows `shadow-nusalocal-card` |
| **Interactivity** | Alpine.js | `^3.13` | Sidebar toggle mobile, modal, dropdown, reactive state di Blade |
| **Typography System** | Google Fonts (3-family) | — | **Fraunces** (serif brand), **Plus Jakarta Sans** (body), **JetBrains Mono** (mono/code) |
| **UI Concepts** | Glassmorphism · Bento · Blob |  | `bg-white/80 backdrop-blur-xl ring-ink-100/60` + `bg-nusalocal-gradient` (lavender→gold) |
| **Components** | Blade Components | — | [resources/views/components/](file:///Users/macbookpro2017/Documents/trae_projects/project-laravel-ario/resources/views/components) — app-layout, guest-layout, input, file-input, badge, card |
| **Pagination UI** | Tailwind Pagination Views | — | `resources/views/vendor/pagination/tailwind.blade.php` |

### DevOps / Environment

| Tool | Kegunaan |
|---|---|
| **Docker** (opsional tapi recommended) | `composer:2.7` image bind-mount port 8000 → konsisten di semua mesin |
| **Artisan Serve** | `php artisan serve --host=0.0.0.0 --port=8000` — cepat untuk development lokal |
| **NPM** | `npm install && npm run build` untuk compile Tailwind + Vite asset bundle |

---

## 📂 Struktur Kode Penting

```text
project-laravel-ario/
├── 📁 app/
│   ├── 📁 Http/Controllers/
│   │   ├── 📁 Public/      ← Halaman Publik (Home, Umkm, Tourism, Article, Search)
│   │   └── 📁 Admin/       ← Admin Panel (Dashboard, CRUD, Category)
│   ├── 📁 Models/          ← User · Umkm · Tourism · Article · Category · Tag · Comment
│   ├── 📁 Policies/        ← Authorization RBAC (Admin/Editor/User)
│   └── 📁 Helpers/GeneralHelper.php   ← format_number_id dan helper umum
├── 📁 resources/views/
│   ├── 📁 public/          ← 8 Blade halaman publik (home, umkm, tourism, articles, search)
│   ├── 📁 auth/            ← Breeze auth pages (login, register, reset, verify)
│   ├── 📁 admin/           ← Admin panel blades (dashboard, CRUD forms, listing)
│   ├── 📁 components/      ← Blade reusable components (layout, input, card)
│   ├── 📁 dashboard/       ← User (/dashboard) setelah login
│   ├── 📁 partials/        ← navigation · sidebar · user-dropdown · footer · flash
│   └── 📁 profile/         ← profile/edit.blade.php
├── 📁 routes/web.php       ← Routes Bahasa Indonesia: /umkm · /pariwisata · /berita · /cari
├── 📁 database/
│   ├── 📁 migrations/      ← Semua table schema + indexes
│   ├── 📁 factories/       ← UmkmFactory · UserFactory (Faker dummy data)
│   └── 📁 seeders/         ← DatabaseSeeder (admin user, kategori, sample data)
├── 📁 screenshots/         ← 🖼️ LETAKKAN SEMUA SCREENSHOT ANDA DI SINI!
├── 📝 PORTOFOLIO-NusantaraLocal.html ← Versi HTML 4-halaman A4 siap Print PDF
└── 📝 README.md            ← Dokumen YANG ANDA BACA SEKARANG 😎
```

---

## 🚀 Cara Menjalankan

### ✅ Prasyarat

Pastikan terinstal di mesin Anda:
- **PHP** `^8.2` + extensions: `pdo`, `pdo_sqlite`, `mbstring`, `xml`, `curl`, `gd`
- **Composer** `^2.x` (package manager PHP)
- **Node.js** `^20.x` + **NPM** (untuk build asset Tailwind/Vite)
- Opsional: **Docker** (lebih cepat, tidak perlu install PHP/Composer di host)

---

### Metode 1️⃣ — Artisan Serve (Rekomendasi · Cepat)

```bash
# 1. Clone repo & masuk folder
git clone git@github.com:USERNAME_ANDA/nusantaralocal.git
cd nusantaralocal

# 2. Install dependencies PHP + Node
composer install
npm install

# 3. Build asset frontend (Tailwind + Vite)
npm run build

# 4. Setup environment & generate key
cp .env.example .env
php artisan key:generate

# 5. Jalankan migrasi + seeder data dummy
php artisan migrate --seed     # ← ini otomatis buat tabel + insert admin & kategori

# 6. Buat symlink storage untuk upload gambar
php artisan storage:link

# 7. Jalankan server development! 🚀
php artisan serve --host=0.0.0.0 --port=8000
```

Akses aplikasi di browser: **http://localhost:8000/** 🎉

---

### Metode 2️⃣ — Docker (Tanpa install PHP di host)

```bash
# 1. Start container composer dengan bind-mount project
docker run -d \
  --name nusantaralocal \
  -p 8000:8000 \
  -v $(pwd):/app \
  composer:2.7 \
  bash -lc "cd /app && composer install && npm install 2>/dev/null; php artisan serve --host=0.0.0.0 --port=8000"

# 2. Tunggu sebentar, lalu init environment dari dalam container
docker exec -it nusantaralocal bash -lc "
  cd /app &&
  cp -n .env.example .env &&
  php artisan key:generate &&
  php artisan optimize:clear &&
  php artisan migrate --seed --force &&
  php artisan storage:link
"

# 3. Coba akses
curl -I http://localhost:8000/   # ← harusnya HTTP/1.1 200 OK
```

---

## 👤 Akun Default (Setelah `db:seed`)

Gunakan kredensial di bawah untuk **login role Admin** dan mencoba semua fitur panel Admin:

| Role | Email | Password | Akses |
|---|---|---|---|
| 👑 **Admin** | `admin@nusantaralocal.test` | `password123` | Full CRUD semua modul + verifikasi status UMKM + kelola user |
| ✍️ **Editor** | `editor@nusantaralocal.test` | `password123` | CRUD Artikel, Wisata, UMKM (tanpa akses user management) |
| 👤 **User** | `user@nusantaralocal.test` | `password123` | Lihat dashboard user, edit profil, lihat semua halaman publik |

---

## ✅ Status Test

```text
🎯 43  Blade templates (tanpa vendor) — compile via `php artisan view:cache` = ✅ BERHASIL
🌐  7  Halaman publik di-curl HTTP     — / · /login · /register · /umkm · /pariwisata · /berita · /forgot-password
                                          => SEMUA HTTP 200 OK ✅
📝 Laravel Error Log                  — 0 Fatal Error / TypeError / Exception ✅
🧪 Pest Feature Tests                 — tests/Feature/AuthTest · SmokeTest · AdminUmkmTest
                                          (jalankan:  ./vendor/bin/pest  )
```

---

## 🧭 Roadmap (Next Optional Improvements)

- [ ] Tambah halaman **Detail UMKM** galeri multi-image & WhatsApp button
- [ ] **Google Maps Embed** di halaman detail pariwisata + alamat UMKM (geolocation)
- [ ] Pencarian global `/cari` upgrade ke **Laravel Scout + Meilisearch/Algolia**
- [ ] **User bookmark / wishlist** (simpan UMKM &amp; wisata favorit)
- [ ] Live comment system pada artikel (sudah ada Model `Comment`, tinggal buat UI)
- [ ] Export PDF laporan Admin (Data UMKM per kecamatan, dll)
- [ ] Integrasi **Laravel Socialite** untuk Login Google/Apple nyata (UI button sudah ada)
- [ ] Deploy ke VPS Laravel Forge / Railway / Fly.io + custom domain

---

## 📜 License

Project ini dirilis dibawah lisensi **MIT License** — bebas dipakai untuk portfolio, pembelajaran, maupun dikembangkan untuk production.

---

<br>

<div align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=8B5CF6&height=100&section=footer&text=%F0%9F%AA%B6%20Made%20with%20NusaLocal%20for%20Indonesia&fontSize=20&fontColor=fff&animation=fadeIn" alt="Footer NusantaraLocal" width="100%">
  <p>
    <strong>#BanggaBuatanLokal</strong> · #Laravel11 · #SeniorFrontend · #Glassmorphism · #BentoGrid · #Portfolio
  </p>
  <p>
    <em>Cocok untuk portfolio interview posisi <strong>Senior Frontend Engineer</strong> dan <strong>Fullstack Engineer (Go/Laravel)</strong> — good luck! 🚀</em>
  </p>
</div>
