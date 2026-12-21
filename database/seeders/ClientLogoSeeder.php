<?php

namespace Database\Seeders;

use App\Models\ClientLogo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ClientLogoSeeder extends Seeder
{
    public function run(): void
    {
        if (ClientLogo::query()->exists()) {
            $this->command?->info(
                'Logo klien sudah berisi data; data yang ada dipertahankan.'
            );

            return;
        }

        $logos = [
            ['Bali District', 'BALI-DISTRICT.webp'],
            ['Bercut', 'BERCUT.webp'],
            ['Chuyu', 'CHUYU.webp'],
            ['Getup', 'GETUP.webp'],
            ['Lingkar Medika', 'LINGKAR-MEDIKA.webp'],
            ['LPD', 'LPD.webp'],
            ['My Kind', 'MY-KIND.webp'],
            ['Oris Cake', 'ORIS-CAKE.webp'],
            ['Red Group', 'RED-GROUP.webp'],
            ['Rumah Sunat Bali', 'RUMAH_SUNAT.webp'],
            ['Treehub Social Space', 'TREEHUB.webp'],
            ['Univlox', 'UNIVLOX.webp'],
            ['Vifa Holiday', 'VIFA-HOLIDAY.webp'],
        ];

        foreach ($logos as [, $filename]) {
            $source = public_path('images/clients/' . $filename);

            if (! File::isFile($source)) {
                throw new RuntimeException(
                    'Logo awal tidak ditemukan: ' . $filename
                );
            }
        }

        $disk = Storage::disk('public');

        DB::transaction(function () use ($logos, $disk): void {
            foreach ($logos as $index => [$name, $filename]) {
                $destination = 'client-logos/' . $filename;

                if (! $disk->exists($destination)) {
                    $copied = $disk->put(
                        $destination,
                        File::get(public_path('images/clients/' . $filename))
                    );

                    if (! $copied) {
                        throw new RuntimeException(
                            'Gagal menyalin logo ke storage: ' . $filename
                        );
                    }
                }

                ClientLogo::create([
                    'name' => $name,
                    'logo_path' => $destination,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]);
            }
        });

        $this->command?->info(
            '13 logo klien dari Home berhasil dimasukkan.'
        );
    }
}