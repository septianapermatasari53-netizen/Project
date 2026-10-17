<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'name' => 'Sistem Portal Layanan Pelanggan',
                'business_unit' => 'Divisi Enterprise Service',
                'budget' => 250000000,
                'start_date' => '2026-01-15',
                'status' => 'In Progress',
                'description' => 'Pengembangan portal terpadu untuk pengelolaan tiket dan permintaan layanan pelanggan.',
                'image' => 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'name' => 'Aplikasi Monitoring Jaringan & Infrastruktur',
                'business_unit' => 'Divisi Digital Infrastructure',
                'budget' => 400000000,
                'start_date' => '2026-02-01',
                'status' => 'Planning',
                'description' => 'Sistem monitoring real-time untuk pemantauan performa node server dan perangkat jaringan.',
                'image' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'name' => 'Redesain Aplikasi Mobile Internal',
                'business_unit' => 'Divisi Human Capital',
                'budget' => 180000000,
                'start_date' => '2026-02-10',
                'status' => 'In Progress',
                'description' => 'Pembaruan UI/UX aplikasi presensi, absensi, dan klaim karyawan berbasis Android & iOS.',
                'image' => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'name' => 'Integrasi Payment Gateway Corporate',
                'business_unit' => 'Divisi Keuangan & Akuntansi',
                'budget' => 150000000,
                'start_date' => '2026-03-01',
                'status' => 'Completed',
                'description' => 'Modul verifikasi pembayaran otomatis terkoneksi dengan berbagai perbankan.',
                'image' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'name' => 'Dashboard Data Analytics Executive',
                'business_unit' => 'Divisi Perencanaan Strategis',
                'budget' => 320000000,
                'start_date' => '2026-03-15',
                'status' => 'In Progress',
                'description' => 'Visualisasi data business intelligence untuk laporan dan keputusan manajemen eksekutif.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'name' => 'Migrasi Database Cloud Enterprise',
                'business_unit' => 'Divisi IT Architecture',
                'budget' => 500000000,
                'start_date' => '2026-04-01',
                'status' => 'Planning',
                'description' => 'Modernisasi arsitektur server on-premise menuju sistem cloud hybrid scalable.',
                'image' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'name' => 'Sistem Manajemen Inventaris Aset',
                'business_unit' => 'Divisi Supply Chain',
                'budget' => 210000000,
                'start_date' => '2026-04-10',
                'status' => 'Completed',
                'description' => 'Digitalisasi pelacakan dan manajemen siklus hidup perangkat hardware di seluruh wilayah.',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'name' => 'Automation Testing Framework',
                'business_unit' => 'Divisi Quality Assurance',
                'budget' => 120000000,
                'start_date' => '2026-05-01',
                'status' => 'In Progress',
                'description' => 'Otomatisasi skenario pengujian aplikasi web dan API internal secara berkala.',
                'image' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'name' => 'Platform E-Learning Karyawan',
                'business_unit' => 'Divisi Human Capital',
                'budget' => 175000000,
                'start_date' => '2026-05-20',
                'status' => 'Planning',
                'description' => 'Portal pembelajaran daring internal untuk sertifikasi dan peningkatan kapabilitas tim IT.',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'name' => 'Peningkatan Keamanan Cyber Security',
                'business_unit' => 'Divisi Information Security',
                'budget' => 450000000,
                'start_date' => '2026-06-01',
                'status' => 'In Progress',
                'description' => 'Penerapan autentikasi Multi-Factor (MFA) dan pengujian penetrasi keamanan berkala.',
                'image' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=400&q=80'
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}