<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Collection;

class RekapPresensiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $data;
    protected $mahasiswaName;

    public function __construct(array $data, ?string $mahasiswaName = null)
    {
        $this->data = collect($data);
        $this->mahasiswaName = $mahasiswaName ?? 'Data Presensi';
    }

    public function collection(): Collection
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Nama Mahasiswa',
            'Tanggal',
            'Hari',
            'Jam Datang',
            'Jam Pulang',
            'Status Datang',
            'Status Pulang'
        ];
    }

    public function map($row): array
    {
        return [
            $this->mahasiswaName,
            $row['tanggal'] ?? '-',
            $row['hari'] ?? '-',
            $row['jam_datang'] ?? '-',
            $row['jam_pulang'] ?? '-',
            $row['status_datang'] ?? '-',
            $row['status_pulang'] ?? '-'
        ];
    }
}
