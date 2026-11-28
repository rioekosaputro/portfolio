# Portofolio — Laravel 12 + Filament 5

Website portofolio yang seluruh isinya (foto, teks, pengalaman, proyek, keahlian, pendidikan, sertifikat) bisa diedit dari `/admin`.

- Produksi: https://rio-eko-saputro.vercel.app
- Hosting: Vercel (runtime komunitas `vercel-php`)
- Database dan foto: Supabase (Postgres + Storage)

## 1. Jalan di lokal

Butuh PHP 8.2+, Composer, dan PostgreSQL.

```bash
composer install
cp .env.example .env          # isi DB_PASSWORD
php artisan key:generate
php artisan migrate --seed    # tabel + konten awal
php artisan storage:link
php artisan make:filament-user
php artisan serve
```

Website: http://127.0.0.1:8000 · Admin: http://127.0.0.1:8000/admin

Tes: `php artisan test`

## 2. Siapkan Supabase (sekali saja)

1. Buat project. Region-nya harus sepadan dengan `regions` di `vercel.json` (sekarang `syd1` = Sydney, `ap-southeast-2`).
2. **SQL Editor**, jalankan: `create schema if not exists laravel;`
   Tabel disimpan di schema `laravel` karena schema `public` terbuka lewat Data API Supabase. Jangan tambahkan `laravel` ke *Exposed schemas*.
3. **Storage** → buat bucket `portfolio`, aktifkan **Public bucket**.
4. **Storage → S3 Connection** → buat access key. Catat endpoint dan region.
5. **Connect → Session pooler** → catat host dan username. Jangan pakai *Direct connection*: alamatnya IPv6, tidak bisa dijangkau Vercel.

Isi database dan unggah foto awal dari komputer sendiri:

```bash
cp .env.supabase.example .env.supabase   # isi semua nilainya
php artisan key:generate --show          # tempel hasilnya ke APP_KEY
php artisan migrate --seed --env=supabase
```

`ADMIN_EMAIL` dan `ADMIN_PASSWORD` di file itu menjadi akun login `/admin` di produksi. Pakai password yang kuat.

## 3. Deploy ke Vercel

Di **Settings → Environment Variables** project `rio-eko-saputro`, tambahkan untuk *Production* dan *Preview* (nilainya sama dengan `.env.supabase`):

`APP_KEY`, `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_URL`

Pengaturan lain yang tidak rahasia sudah ada di `vercel.json`. Di **Settings → Build and Deployment**: Framework Preset **Other**, Node.js **22.x**, semua *override* build/output dimatikan.

Urutannya:

1. Perubahan yang perlu diuji: push ke branch selain `cms` (mis. `uji/nama-fitur`) → Vercel membuat *Preview Deployment*.
2. Uji di URL preview: halaman utama, login `/admin`, ubah teks, **unggah foto**.
3. Kalau semua beres, merge ke `main` → tampil di domain utama.

Preview dan produksi memakai database yang sama, jadi perubahan lewat admin di preview ikut terlihat di produksi.

### Hemat kuota storage Vercel

Setiap deployment yang disimpan menambah pemakaian *Functions Storage*.

- Branch `cms` tidak di-deploy (`git.deploymentEnabled`), supaya satu commit tidak dibangun dua kali.
- Commit yang hanya mengubah `README.md`, `.github/`, atau `tests/` tidak dibangun (`ignoreCommand`).
- File yang tidak dibutuhkan PHP saat berjalan tidak dimasukkan ke function (`excludeFiles`).
- Atur **Settings → Build and Deployment → Deployment Retention Policy** sependek mungkin.

## Supaya Supabase tidak di-pause

[`.github/workflows/supabase-keep-alive.yml`](.github/workflows/supabase-keep-alive.yml) memanggil `/keep-alive` setiap hari, yang menulis ke database. Tidak perlu secret di GitHub.

- Jadwal hanya berjalan dari branch `main`. Uji manual: tab **Actions → Supabase keep-alive → Run workflow**.
- GitHub mematikan jadwal pada repository publik yang 60 hari tanpa aktivitas. Kalau menerima email soal itu, buka tab **Actions** lalu **Enable workflow**.

## Setelah ada perubahan struktur database

Vercel tidak menjalankan migrasi. Jalankan sendiri:

```bash
php artisan migrate --env=supabase
```
