<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Collection;

class RekapMahasiswaExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = collect($data);
    }

    public function collection(): Collection
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Universitas',
            'Divisi',
            'Jenis Kelamin',
            'Tanggal Masuk',
            'Tanggal Keluar',
            'Sisa Hari',
            'Status',
            'Total Presensi',
            'Total Logbook',
            'Total Izin'
        ];
    }

    public function map($row): array
    {
        return [
            $row['name'] ?? '-',
            $row['universitas'] ?? '-',
            $row['divisi'] ?? '-',
            $row['jenis_kelamin'] ?? '-',
            $row['tanggal_masuk'] ?? '-',
            $row['tanggal_keluar'] ?? '-',
            $row['sisa_hari'] ?? '0',
            $row['status'] ?? '-',
            $row['total_presensi'] ?? '0',
            $row['total_logbook'] ?? '0',
            $row['total_izin'] ?? '0',
        ];
    }
}
