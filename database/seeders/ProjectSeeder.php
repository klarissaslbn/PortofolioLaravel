<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            throw new \RuntimeException(
                'ProjectSeeder hanya boleh dijalankan di lingkungan lokal.'
            );
        }

        DB::transaction(function () {

            // Membuat atau mengambil kategori
            $web = Category::firstOrCreate([
                'name' => 'Web Development',
            ]);

            $mobile = Category::firstOrCreate([
                'name' => 'Mobile Development',
            ]);

            // Membuat atau mengambil skill
            $laravel = Skill::firstOrCreate(['name' => 'Laravel']);
            $php = Skill::firstOrCreate(['name' => 'PHP']);
            $mysql = Skill::firstOrCreate(['name' => 'MySQL']);
            $kotlin = Skill::firstOrCreate(['name' => 'Kotlin']);
            $figma = Skill::firstOrCreate(['name' => 'Figma']);
            $tailwind = Skill::firstOrCreate(['name' => 'Tailwind CSS']);

            // Data project untuk demonstrasi
            $projects = [
                [
                    'title' => 'Website Portfolio Mahasiswa',
                    'description' => 'Website untuk menampilkan profil, keterampilan, dan pengalaman mahasiswa.',
                    'status' => 'published',
                    'category_id' => $web->id,
                    'skills' => [$laravel->id, $php->id, $tailwind->id],
                ],
                [
                    'title' => 'Medical Record Mobile',
                    'description' => 'Aplikasi mobile untuk mengelola riwayat kesehatan dan pemeriksaan mandiri.',
                    'status' => 'published',
                    'category_id' => $mobile->id,
                    'skills' => [$kotlin->id, $figma->id],
                ],
                [
                    'title' => 'Website Pelaporan Satwa',
                    'description' => 'Website untuk membantu pelaporan kasus perdagangan satwa dilindungi.',
                    'status' => 'published',
                    'category_id' => $web->id,
                    'skills' => [$laravel->id, $mysql->id],
                ],
                [
                    'title' => 'Sistem Informasi Perpustakaan',
                    'description' => 'Sistem pengelolaan data buku, peminjaman, dan pengembalian buku.',
                    'status' => 'published',
                    'category_id' => $web->id,
                    'skills' => [$php->id, $mysql->id],
                ],
                [
                    'title' => 'Aplikasi Catatan Keuangan',
                    'description' => 'Aplikasi untuk mencatat pemasukan dan pengeluaran harian.',
                    'status' => 'published',
                    'category_id' => $mobile->id,
                    'skills' => [$kotlin->id],
                ],
                [
                    'title' => 'Website Pemesanan Makanan',
                    'description' => 'Website pemesanan makanan dengan fitur katalog dan transaksi.',
                    'status' => 'published',
                    'category_id' => $web->id,
                    'skills' => [$laravel->id, $mysql->id, $tailwind->id],
                ],
                [
                    'title' => 'Sistem Manajemen Inventaris',
                    'description' => 'Sistem pengelolaan stok barang dan pencatatan inventaris.',
                    'status' => 'published',
                    'category_id' => $web->id,
                    'skills' => [$laravel->id, $php->id],
                ],
                [
                    'title' => 'Aplikasi Jadwal Kuliah',
                    'description' => 'Aplikasi untuk mengatur jadwal perkuliahan dan pengingat tugas.',
                    'status' => 'published',
                    'category_id' => $mobile->id,
                    'skills' => [$kotlin->id, $figma->id],
                ],
                [
                    'title' => 'Website Company Profile',
                    'description' => 'Website informasi perusahaan, layanan, dan kontak.',
                    'status' => 'published',
                    'category_id' => $web->id,
                    'skills' => [$php->id, $tailwind->id],
                ],
                [
                    'title' => 'Dashboard Monitoring Project',
                    'description' => 'Dashboard untuk memantau perkembangan dan status project.',
                    'status' => 'published',
                    'category_id' => $web->id,
                    'skills' => [$laravel->id, $mysql->id],
                ],
                [
                    'title' => 'Aplikasi Pengingat Obat',
                    'description' => 'Aplikasi mobile untuk membantu pengguna mengingat jadwal minum obat.',
                    'status' => 'draft',
                    'category_id' => $mobile->id,
                    'skills' => [$kotlin->id, $figma->id],
                ],
                [
                    'title' => 'Website Manajemen Tugas',
                    'description' => 'Website untuk mengelola tugas individu dan kelompok.',
                    'status' => 'draft',
                    'category_id' => $web->id,
                    'skills' => [$laravel->id, $tailwind->id],
                ],
            ];

            // Menyimpan project tanpa mengubah data lama
            foreach ($projects as $data) {

                $exists = Project::withTrashed()
                    ->where('title', $data['title'])
                    ->exists();

                if ($exists) {
                    continue;
                }

                $project = Project::factory()->create([
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'status' => $data['status'],
                    'category_id' => $data['category_id'],
                    'thumbnail' => null,
                ]);

                // Menyimpan relasi project dengan skill
                $project->skills()->sync($data['skills']);
            }
        });

        // Membersihkan cache terkait
        Cache::forget('portfolio.skills');
        Cache::forget('dashboard.latest_projects');
        Cache::forget('api.categories');

        $this->command->info('Seeder project berhasil dijalankan.');
    }
}