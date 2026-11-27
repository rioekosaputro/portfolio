<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Mengisi database dengan konten website versi statis.
 * Aman dijalankan ulang: tabel yang sudah berisi tidak ditimpa.
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedProfile();
        $this->seedExperiences();
        $this->seedProjects();
        $this->seedSkills();
        $this->seedEducation();
        $this->seedCertificates();
    }

    private function seedProfile(): void
    {
        if (Profile::query()->exists()) {
            return;
        }

        Profile::create([
            'first_name' => 'Rio Eko',
            'last_name' => 'Saputro',
            'status_text' => 'ONLINE — SEDANG BEKERJA',
            'location' => 'SEMARANG, ID',
            'hero_tag' => 'SOFTWARE ENGINEER @ PT NORXEL TEKNOLOGI INDONESIA · IPK 3.87',
            'hero_role' => 'Full-Stack Web Developer — Laravel & TALL Stack, dengan kaki di dunia IoT dan jaringan.',
            'hero_sub' => 'Kini membangun dan mengembangkan Sistem Finance DEPOS di PT Norxel Teknologi Indonesia. Membiayai kuliah sendiri sambil ngoding. Hasil, bukan alasan.',
            'photo' => $this->upload('foto-rio.jpg', 'profile'),
            'about_title' => "Disiplin, mandiri,\nberorientasi solusi.",
            'about_body' => '<p>Saya seorang <strong>Software Engineer di PT Norxel Teknologi Indonesia</strong>, lulusan S1 Teknik Informatika dengan spesialisasi pengembangan web menggunakan <strong>PHP Laravel</strong> dan <strong>MySQL</strong>. Saat ini membangun dan mengembangkan <strong>Sistem Finance DEPOS</strong>, serta berpengalaman dengan sistem manajemen dan pengarsipan digital memakai TALL Stack (Tailwind, Alpine.js, Laravel, Livewire) dan Filament.</p>'
                .'<p>Terampil merancang basis data, mengintegrasikan sistem IoT, dan memahami infrastruktur jaringan. Etos kerja saya terbukti: <strong>membiayai seluruh studi secara mandiri</strong> lewat pekerjaan paruh waktu sebagai mitra transportasi online, sambil mempertahankan IPK 3.87.</p>',
            'stats' => [
                ['number' => '3.87', 'label' => 'IPK / 4.00'],
                ['number' => '4', 'label' => 'Pengalaman Kerja'],
                ['number' => 'SINTA 4', 'label' => 'Publikasi Ilmiah'],
            ],
            'soft_skills' => ['Manajemen Waktu', 'Problem Solving', 'Kemandirian Tinggi', 'Komunikasi Efektif', 'Kerjasama Tim'],
            'experience_title' => 'Jejak kerja.',
            'projects_title' => 'Yang sudah dibangun.',
            'skills_title' => 'Tools & karakter.',
            'education_title' => 'Latar akademik.',
            'contact_title' => 'Mari bekerja sama.',
            'contact_text' => 'Terbuka untuk peluang sebagai Web Developer. Hubungi saya lewat kanal di bawah.',
            'email' => 'rioekosaputro01@gmail.com',
            'linkedin_url' => 'https://www.linkedin.com/in/rio-eko-saputro-612997350',
            'footer_text' => '© 2026 RIO EKO SAPUTRO',
            'seo_title' => 'Rio Eko Saputro — Full-Stack Web Developer (Laravel & TALL Stack)',
            'seo_description' => 'Portfolio Rio Eko Saputro, Software Engineer di PT Norxel Teknologi Indonesia & Full-Stack Web Developer di Semarang. Spesialis Laravel, Filament, MySQL, dan TALL Stack.',
            'seo_keywords' => 'Rio Eko Saputro, Web Developer Semarang, Laravel Developer, Full-Stack Developer, Filament, TALL Stack, Fresh Graduate Teknik Informatika, Portfolio Programmer Indonesia',
        ]);
    }

    private function seedExperiences(): void
    {
        if (Experience::query()->exists()) {
            return;
        }

        $items = [
            ['MEI 2026 — SEKARANG', 'Software Engineer', 'PT Norxel Teknologi Indonesia — Semarang', [
                'Membangun dan mengembangkan Sistem Finance DEPOS untuk meningkatkan efisiensi pencatatan riwayat pembayaran, penagihan vendor, dan operasional mesin secara real-time.',
                'Mengembangkan menu Rekonsiliasi dengan fitur SLA Aging dan sistem pemantauan (monitoring) yang komprehensif.',
                'Membangun modul Akuntansi dengan rekonsiliasi otomatis untuk mencocokkan dan memvalidasi beberapa jenis laporan Excel.',
                'Mengintegrasikan sistem secara menyeluruh ke berbagai modul antar divisi (Finance AR/AP, Rekonsiliasi, Manajer, Akuntansi, Admin Projek) dengan solusi back-end berbasis ekosistem PHP.',
            ]],
            ['JAN 2022 — MEI 2026', 'Driver Partner (Self-Employed)', 'Gojek & Grab — Semarang', [
                'Mengelola waktu dan target harian secara mandiri untuk membiayai penuh operasional pendidikan tinggi.',
                'Menjaga performa layanan di bawah tekanan target dan kondisi lapangan yang dinamis (grit tinggi).',
                'Mengasah komunikasi interpersonal lewat interaksi harian dengan beragam profil pelanggan.',
            ]],
            ['AGU 2025 — SEP 2025', 'Web Developer Intern', 'Kejaksaan Negeri Sukoharjo (Project Research)', [
                'Mengembangkan sistem digital archive dengan Laravel Filament untuk manajemen dokumen kantor kejaksaan.',
                'Menganalisis kebutuhan data dan merancang database MySQL demi keamanan dan kemudahan akses arsip.',
                'Berkolaborasi dengan staf internal dalam pengujian sistem agar sesuai SOP kantor.',
            ]],
            ['APR 2025 — JUN 2025', 'Web Developer Intern', 'PT. Arif Group Indonesia (Magang) — Jakarta', [
                'Membangun website Company Profile dengan Laravel terintegrasi fitur CMS.',
                'Mengimplementasikan UI/UX responsif dengan HTML, CSS, dan Bootstrap.',
                'Mengoptimalkan performa load halaman dan efisiensi kueri database pada fitur CMS.',
            ]],
        ];

        foreach ($items as $i => [$period, $role, $organization, $highlights]) {
            Experience::create(compact('period', 'role', 'organization', 'highlights') + ['sort_order' => $i + 1]);
        }
    }

    private function seedProjects(): void
    {
        if (Project::query()->exists()) {
            return;
        }

        Project::create([
            'name' => 'Web Manajemen Kos',
            'label' => '2025 · TUGAS AKHIR',
            'description' => 'Sistem manajemen pembayaran kos berbasis Laravel & Filament, dibangun dengan metode Scrum. Hasil penelitiannya berhasil dipublikasikan ke artikel ilmiah.',
            'image' => $this->upload('kos.svg', 'projects'),
            'tags' => ['Laravel', 'Filament', 'MySQL', 'Scrum'],
            'badge' => '★ TERAKREDITASI SINTA 4',
            'sort_order' => 1,
        ]);

        Project::create([
            'name' => 'Web Arsip Kejaksaan Sukoharjo',
            'label' => '2025 · RISET',
            'description' => 'Platform pengarsipan digital untuk mengoptimalkan manajemen dokumen kantor kejaksaan, dengan perancangan database yang aman dan mudah diakses.',
            'image' => $this->upload('arsip.svg', 'projects'),
            'tags' => ['Laravel Filament', 'MySQL', 'Digital Archive'],
            'sort_order' => 2,
        ]);
    }

    private function seedSkills(): void
    {
        if (Skill::query()->exists()) {
            return;
        }

        $items = [
            ['PHP — Laravel & Filament', 'Inti', 92],
            ['MySQL & Perancangan Basis Data', 'Inti', 88],
            ['TALL Stack (Tailwind · Alpine · Livewire)', 'Mahir', 85],
            ['HTML / CSS / Bootstrap', 'Mahir', 86],
            ['MicroPython — ESP32 (IoT)', 'Menengah', 70],
            ['Cisco Networking — IP Routing', 'Menengah', 68],
        ];

        foreach ($items as $i => [$name, $level, $percentage]) {
            Skill::create(compact('name', 'level', 'percentage') + ['sort_order' => $i + 1]);
        }
    }

    private function seedEducation(): void
    {
        if (Education::query()->exists()) {
            return;
        }

        Education::create([
            'institution' => 'Universitas Semarang',
            'period' => 'FEB 2022 — FEB 2026 · SEMARANG, INDONESIA',
            'gpa' => '3.87',
            'gpa_scale' => '4.00',
            'description' => '<p>Bachelor of Computer Science in Informatics Engineering.</p>'
                .'<p><strong>Studi relevan:</strong> Rekayasa Perangkat Lunak, Basis Data, Jaringan Komputer, Pemrograman Web.</p>'
                .'<p><strong>Tugas Akhir:</strong> Implementasi Metode Scrum pada Aplikasi Web Manajemen Pembayaran Kos berbasis Laravel &amp; Filament.</p>',
            'sort_order' => 1,
        ]);
    }

    private function seedCertificates(): void
    {
        if (Certificate::query()->exists()) {
            return;
        }

        $items = [
            ['Peneliti SINATTI (Nasional) — fokus IoT, Web, Mikrokontroler', 'RISET'],
            ['Cisco Certification — Routing IP & infrastruktur jaringan', 'CISCO'],
            ['W3Schools Certification — HTML, CSS, Bootstrap', 'WEB'],
            ['TOEFL — kecakapan bahasa Inggris (Universitas Semarang)', 'BAHASA'],
        ];

        foreach ($items as $i => [$title, $category]) {
            Certificate::create(compact('title', 'category') + ['sort_order' => $i + 1]);
        }
    }

    /** Salin gambar awal ke disk konten (lokal atau Supabase Storage). */
    private function upload(string $file, string $directory): string
    {
        $path = "{$directory}/{$file}";
        $disk = Storage::disk(config('filesystems.content_disk'));

        $stored = $disk->put($path, file_get_contents(database_path("seeders/assets/{$file}")), [
            'visibility' => 'public',
            'ContentType' => str_ends_with($file, '.svg') ? 'image/svg+xml' : 'image/jpeg',
        ]);

        if (! $stored) {
            throw new RuntimeException("Gagal mengunggah {$file}. Periksa pengaturan storage di .env.");
        }

        return $path;
    }
}
