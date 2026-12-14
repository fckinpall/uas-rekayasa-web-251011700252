<?php

namespace Database\Seeders;

use App\Models\Perabot;
use Illuminate\Database\Seeder;

class PerabotSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'id_perabot'   => 'PRB-001',
                'gambar'       => null,
                'nama_perabot' => 'Rak Masa Lalu',
                'bahan'        => 'Kayu Jati Pilih Kasih',
                'ukuran'       => '90 x 30 x 160 cm',
                'harga'        => 2850000,
            ],
            [
                'id_perabot'   => 'PRB-002',
                'gambar'       => null,
                'nama_perabot' => 'Kursi Duduk',
                'bahan'        => 'Aluminium Hasil Cium',
                'ukuran'       => '72 x 68 x 78 cm',
                'harga'        => 1150000,
            ],
            [
                'id_perabot'   => 'PRB-003',
                'gambar'       => null,
                'nama_perabot' => 'Sofa Demokrasi',
                'bahan'        => 'Kayu Solid dan Mental Rapuh',
                'ukuran'       => '200 x 85 x 90 cm',
                'harga'        => 2100000,
            ],
            [
                'id_perabot'   => 'PRB-004',
                'gambar'       => null,
                'nama_perabot' => 'Kursi Anti Gamon',
                'bahan'        => 'Besi Anti Ghosting',
                'ukuran'       => '80 x 35 x 175 cm',
                'harga'        => 950000,
            ],
        ];

        foreach ($items as $item) {
            Perabot::updateOrCreate(
                ['id_perabot' => $item['id_perabot']],
                $item
            );
        }
    }
}