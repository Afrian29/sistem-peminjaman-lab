<?php

namespace App\Imports;

use App\Models\JadwalTetap;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class JadwalTetapImport implements ToModel, WithHeadingRow
{
    public int $berhasil = 0;
    public int $dilewati = 0;

    public function model(array $row): Model|null
    {
        $jamMulai   = $this->parseTime($row['jam_mulai']);
        $jamSelesai = $this->parseTime($row['jam_selesai']);

        $bentrok = JadwalTetap::where('lab_id', $row['lab_id'])
            ->where('hari', $row['hari'])
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->exists();

        if ($bentrok) {
            $this->dilewati++;
            return null;
        }

        $this->berhasil++;
        return new JadwalTetap([
            'mata_kuliah' => $row['mata_kuliah'], 
            'hari'        => $row['hari'],
            'jam_mulai'   => $this->parseTime($row['jam_mulai']),
            'jam_selesai' => $this->parseTime($row['jam_selesai']),
            'lab_id'      => $row['lab_id'],
            'dosen_pengampu' => $row['dosen_pengampu'],
            'kelas_prodi' => $row['kelas_prodi'],
            'angkatan' => $row['angkatan'],
        ]);
    }
    private function parseTime($value): string
    {
        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format('H:i:s');
        }
        return trim((string) $value);
    }
}
