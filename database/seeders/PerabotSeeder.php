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
                'gambar'       => 'rak.jpeg',
                'nama_perabot' => 'Rak Masa Lalu',
                'bahan'        => 'Kayu Jati Pilih Kasih',
                'ukuran'       => '90 x 30 x 160 cm',
                'harga'        => 2850000,
            ],
            [
                'id_perabot'   => 'PRB-002',
                'gambar'       => 'kursi.jpeg',
                'nama_perabot' => 'Kursi Duduk',
                'bahan'        => 'Aluminium Hasil Cium',
                'ukuran'       => '72 x 68 x 78 cm',
                'harga'        => 1150000,
            ],
            [
                'id_perabot'   => 'PRB-003',
                'gambar'       => 'sofa.jpeg',
                'nama_perabot' => 'Sofa Demokrasi',
                'bahan'        => 'Kayu Solid dan Mental Rapuh',
                'ukuran'       => '200 x 85 x 90 cm',
                'harga'        => 2100000,
            ],
            [
                'id_perabot'   => 'PRB-004',
                'gambar'       => 'gam.jpeg',
                'nama_perabot' => 'Kursi Anti Gamon',
                'bahan'        => 'Besi Anti Ghosting',
                'ukuran'       => '80 x 35 x 175 cm',
                'harga'        => 950000,
            ],
            [
                'id_perabot'   => 'PRB-005',
                'gambar'       => 'cermin.jpeg',
                'nama_perabot' => 'Cermin Tau Diri',
                'bahan'        => 'Sifat Manusia',
                'ukuran'       => '60 x 25 x 75 cm',
                'harga'        => 872358,
            ],
            [
                'id_perabot'   => 'PRB-006',
                'gambar'       => 'laci.jpeg',
                'nama_perabot' => 'Laci Kematian',
                'bahan'        => 'Amal Buruk dan Dosa',
                'ukuran'       => '46 x 20 x 30 cm',
                'harga'        => 150000,
            ],
            [
                'id_perabot'   => 'PRB-007',
                'gambar'       => 'meja.jpeg',
                'nama_perabot' => 'Meja Pipis',
                'bahan'        => 'Semen',
                'ukuran'       => '120 x 60 x 75 cm',
                'harga'        => 1800000,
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