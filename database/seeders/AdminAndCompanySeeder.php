<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminAndCompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin Manual (Password wajib di-Hash)
        User::updateOrCreate(
            ['email' => 'admin@nusantaratech.co.id'],
            [
                'name' => 'Administrator ITBP',
                'password' => Hash::make('admin123'),
            ]
        );

        // 2. Data Awal Profil Perusahaan
        CompanyProfile::updateOrCreate(
            ['id' => 1],
            [
                'company_name' => 'PT Nusantara Tech',
                'tagline' => 'Strategic IT Business Partner & Digital Transformation Catalyst',
                'about' => 'PT Nusantara Tech merupakan unit strategis IT Business Partner (ITBP) yang menjembatani kebutuhan bisnis seluruh divisi perusahaan dengan solusi teknologi informasi yang modern, terukur, dan berkelanjutan.',
                'vision' => 'Menjadi mitra strategis transformasi digital terdepan yang mendorong efisiensi dan inovasi bisnis perusahaan.',
                'mission' => "1. Menyelaraskan inisiatif IT dengan strategi bisnis korporat.\n2. Mengelola portofolio proyek digital secara transparan dan akuntabel.\n3. Mengakselerasi adopsi teknologi cloud, data analytics, dan keamanan siber.",
                'address' => 'Menara Nusantara Lt. 12, Jl. Jenderal Sudirman Kav. 45, Jakarta Selatan',
                'email' => 'itbp@nusantaratech.co.id',
                'phone' => '(021) 555-0199',
                'logo' => null,
            ]
        );

        // 3. Data Awal Artikel / Berita
        Article::updateOrCreate(
            ['title' => 'Peran Strategis IT Business Partner dalam Akselerasi Transformasi Digital 2026'],
            [
                'category' => 'Strategi IT',
                'content' => 'Di era digital saat ini, divisi IT tidak lagi sekadar menjadi unit pendukung teknis, melainkan mitra strategis bisnis. Melalui tata kelola portofolio proyek yang terintegrasi, ITBP memastikan setiap investasi teknologi memberikan dampak nyata bagi produktivitas perusahaan.',
                'image' => null,
                'author' => 'Administrator ITBP',
                'published_at' => '2026-11-15',
            ]
        );

        Article::updateOrCreate(
            ['title' => 'Implementasi Cloud Hybrid & Keamanan Siber di Lingkungan Enterprise'],
            [
                'category' => 'Infrastruktur & Security',
                'content' => 'Migrasi infrastruktur ke arsitektur cloud hybrid membutuhkan perencanaan keamanan berlapis termasuk penerapan akses terkelola dan audit berkala.',
                'image' => null,
                'author' => 'Administrator ITBP',
                'published_at' => '2026-11-22',
            ]
        );

        // 4. Data Awal Galeri
        Gallery::updateOrCreate(
            ['title' => 'Workshop Alignment & Kick-Off Inisiatif Digital Q4'],
            [
                'description' => 'Koordinasi lintas divisi antara tim IT Business Partner dengan unit bisnis terkait roadmap proyek.',
                'image' => 'galleries/sample-workshop.jpg',
                'activity_date' => '2026-11-10',
            ]
        );

        Gallery::updateOrCreate(
            ['title' => 'Review Arsitektur Data Center & Monitoring Jaringan'],
            [
                'description' => 'Sesi evaluasi infrastruktur server bersama tim Digital Infrastructure.',
                'image' => 'galleries/sample-datacenter.jpg',
                'activity_date' => '2026-11-18',
            ]
        );
    }
}