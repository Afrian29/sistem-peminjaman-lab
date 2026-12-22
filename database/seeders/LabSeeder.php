<?php

namespace Database\Seeders;

use App\Enums\LabStatus;
use App\Models\Lab;
use Illuminate\Database\Seeder;

class LabSeeder extends Seeder
{
    public function run(): void
    {
        $fasilitasStandar = implode(', ', [
            'Komputer',
            'Proyektor',
            'Papan Tulis',
        ]);

        $labs = [
            [
                'kode_lab' => 'LTI-01',
                'nama_lab' => 'LAB 1 BASIS DATA',
                'kapasitas' => 30,
                'lokasi' => 'Lantai 2',
                'status' => LabStatus::Tersedia,
                'fasilitas' => $fasilitasStandar,
            ],
            [
                'kode_lab' => 'LTI-02',
                'nama_lab' => 'LAB 2 PEMROGRAMAN DASAR',
                'kapasitas' => 30,
                'lokasi' => 'Lantai 2',
                'status' => LabStatus::Tersedia,
                'fasilitas' => $fasilitasStandar,
            ],
            [
                'kode_lab' => 'LTI-03',
                'nama_lab' => 'LAB 3 PEMROGRAMAN LANJUTAN',
                'kapasitas' => 30,
                'lokasi' => 'Lantai 2',
                'status' => LabStatus::Tersedia,
                'fasilitas' => $fasilitasStandar,
            ],
            [
                'kode_lab' => 'LTI-04',
                'nama_lab' => 'LAB 4 JARINGAN KOMPUTER',
                'kapasitas' => 30,
                'lokasi' => 'Lantai 3',
                'status' => LabStatus::Tersedia,
                'fasilitas' => $fasilitasStandar,
            ],
            [
                'kode_lab' => 'LTI-05',
                'nama_lab' => 'LAB 5 MULTIMEDIA',
                'kapasitas' => 30,
                'lokasi' => 'Lantai 3',
                'status' => LabStatus::Tersedia,
                'fasilitas' => $fasilitasStandar,
            ],
        ];

        foreach ($labs as $lab) {
            Lab::updateOrCreate(
                ['kode_lab' => $lab['kode_lab']],
                $lab
            );
        }
    }
}