<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FeatureSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | FITUR UTAMA
        |--------------------------------------------------------------------------
        */

        $mainFeatures = [
            [
                'slug' => 'staff-management',
                'title' => 'Manajemen Staff',
                'icon_key' => 'users',
                'image' => 'Manage Staff.webp',
                'description' => 'Kelola data karyawan secara terpusat, mulai dari informasi staff, posisi, kontrak, hingga status keaktifan.',
                'points' => [
                    'Tambah dan kelola data staff',
                    'Import data staff',
                    'Download data staff',
                    'Informasi posisi karyawan',
                    'Informasi periode kontrak kerja',
                    'Pantau status dan pembaruan data staff',
                ],
            ],
            [
                'slug' => 'attendance',
                'title' => 'Absensi',
                'icon_key' => 'calendar-days',
                'image' => 'Absensi.webp',
                'description' => 'Pantau data kehadiran karyawan dengan informasi jam kerja, keterlambatan, dan status presensi yang terstruktur.',
                'points' => [
                    'Riwayat tanggal kerja karyawan',
                    'Pencatatan jam masuk',
                    'Pencatatan jam pulang',
                    'Informasi keterlambatan',
                    'Rekap total jam kerja',
                    'Status kehadiran dan akumulasi presensi',
                ],
            ],
            [
                'slug' => 'leave',
                'title' => 'Cuti & Izin',
                'icon_key' => 'calendar-date-range',
                'image' => 'Pengajuan Cuti.webp',
                'description' => 'Kelola proses cuti dan izin mulai dari data pengajuan, approval, kuota, hingga status pengajuan karyawan.',
                'points' => [
                    'Data pengajuan cuti dan izin',
                    'Approval cuti dan izin',
                    'Pengelolaan kuota cuti dan izin',
                    'Pengaturan jenis cuti dan izin',
                    'Informasi periode dan durasi cuti',
                    'Pantau status pengajuan',
                ],
            ],
            [
                'slug' => 'overtime',
                'title' => 'Lembur',
                'icon_key' => 'clock',
                'image' => 'Pengajuan Lembur.webp',
                'description' => 'Kelola lembur karyawan secara lebih terstruktur, termasuk approval, upah per jam, estimasi upah, dan pembayaran.',
                'points' => [
                    'Pengelolaan data lembur',
                    'Approval pengajuan lembur',
                    'Pengaturan upah lembur per jam',
                    'Perhitungan estimasi upah',
                    'Pantau status dan pembayaran lembur',
                    'Unduh data lembur',
                ],
            ],
            [
                'slug' => 'reimburse',
                'title' => 'Reimburse',
                'icon_key' => 'document-plus',
                'image' => 'Pengajuan Reimburse.webp',
                'description' => 'Kelola pengajuan reimburse dengan informasi nominal, bukti, proses approval, dan status pembayaran dalam satu tampilan.',
                'points' => [
                    'Pengelolaan data reimburse',
                    'Approval pengajuan reimburse',
                    'Pencatatan nominal reimburse',
                    'Pemeriksaan bukti pengajuan',
                    'Pantau status pengajuan',
                    'Pantau status pembayaran',
                ],
            ],
            [
                'slug' => 'outside-duty',
                'title' => 'Tugas Keluar',
                'icon_key' => 'map-pin',
                'image' => 'Pengajuan Tugas Keluar.webp',
                'description' => 'Pantau aktivitas tugas keluar karyawan lengkap dengan tujuan, jarak tempuh, status proses, dan informasi pembayaran.',
                'points' => [
                    'Data tugas keluar karyawan',
                    'Informasi tanggal kegiatan',
                    'Pencatatan tujuan tugas keluar',
                    'Informasi jarak tempuh',
                    'Pantau status pengajuan',
                    'Informasi status pembayaran',
                ],
            ],
            [
                'slug' => 'payroll',
                'title' => 'Slip Gaji',
                'icon_key' => 'credit-card',
                'image' => 'Slip Gaji.webp',
                'description' => 'Kelola proses penggajian karyawan melalui data gaji, riwayat, template, status publikasi, dan informasi total gaji.',
                'points' => [
                    'Pembuatan data gaji baru',
                    'Daftar dan riwayat gaji',
                    'Pengelolaan template gaji',
                    'Preview template dalam PDF',
                    'Pantau status Publish dan Draft',
                    'Informasi total gaji setiap staff',
                ],
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | FITUR LAINNYA
        |--------------------------------------------------------------------------
        */

        $otherFeatures = [
            [
                'title' => 'Role & Permission',
                'icon_key' => 'shield-check',
                'description' => 'Atur role dan hak akses pengguna terhadap fitur Forstaff sesuai kebutuhan perusahaan.',
            ],
            [
                'title' => 'Employee Benefits',
                'icon_key' => 'gift',
                'description' => 'Kelola jenis benefit dan manfaat yang diterima masing-masing karyawan secara terpusat.',
            ],
            [
                'title' => 'Resignation Management',
                'icon_key' => 'arrow-right-on-rectangle',
                'description' => 'Kelola pengajuan resign, lihat detail pengajuan, serta lakukan proses penerimaan atau penolakan.',
            ],
            [
                'title' => 'Reward & Sanction',
                'icon_key' => 'trophy',
                'description' => 'Kelola data penghargaan dan sanksi sebagai bagian dari administrasi karyawan perusahaan.',
            ],
            [
                'title' => 'Company Policy & Workflow',
                'icon_key' => 'arrows-right-left',
                'description' => 'Kelola alur kerja serta aturan dan regulasi perusahaan secara lebih terorganisir.',
            ],
            [
                'title' => 'Announcements & News',
                'icon_key' => 'megaphone',
                'description' => 'Publikasikan pengumuman dan berita perusahaan kepada pengguna Forstaff melalui sistem.',
            ],
            [
                'title' => 'Employee Self-Service',
                'icon_key' => 'user-circle',
                'description' => 'Berikan akses kepada staff untuk mengelola informasi pribadi dan melihat data HR mereka sendiri.',
            ],
            [
                'title' => 'Activity Log & Monitoring',
                'icon_key' => 'clock',
                'description' => 'Pantau jejak aktivitas penggunaan sistem untuk membantu proses monitoring aktivitas pengguna.',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | SIMPAN FITUR UTAMA
        |--------------------------------------------------------------------------
        */

        foreach ($mainFeatures as $index => $feature) {
            if (Feature::where('slug', $feature['slug'])->exists()) {
                continue;
            }

            $source = public_path(
                'images/dashboard/' . $feature['image']
            );

            $imagePath = 'features/screenshots/'
                . $feature['slug'] . '.webp';

            if (!is_file($source)) {
                throw new \RuntimeException(
                    'Gambar tidak ditemukan: ' . $source
                );
            }

            if (!Storage::disk('public')->exists($imagePath)) {
                if (!Storage::disk('public')->put(
                    $imagePath,
                    file_get_contents($source)
                )) {
                    throw new \RuntimeException(
                        'Gagal menyimpan gambar: ' . $imagePath
                    );
                }
            }

            Feature::firstOrCreate(
                ['slug' => $feature['slug']],
                [
                    'title' => $feature['title'],
                    'type' => 'main',
                    'description' => $feature['description'],
                    'icon_key' => $feature['icon_key'],
                    'icon_path' => null,
                    'image_path' => $imagePath,
                    'points' => $feature['points'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN FITUR LAINNYA
        |--------------------------------------------------------------------------
        */

        foreach ($otherFeatures as $index => $feature) {
            Feature::firstOrCreate(
                ['slug' => Str::slug($feature['title'])],
                [
                    'title' => $feature['title'],
                    'type' => 'other',
                    'description' => $feature['description'],
                    'icon_key' => $feature['icon_key'],
                    'icon_path' => null,
                    'image_path' => null,
                    'points' => null,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}