<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Collection;

class RekapPerizinanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $data;
    protected $mahasiswaName;

    public function __construct(array $data, ?string $mahasiswaName = null)
    {
        $this->data = collect($data);
        $this->mahasiswaName = $mahasiswaName ?? 'Data Perizinan';
    }

    public function collection(): Collection
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Nama Mahasiswa',
            'Tanggal Izin',
            'Hari',
            'Keterangan',
            'Bukti (Tautan)',
            'Waktu Permintaan (Dibuat)'
        ];
    }

    public function map($row): array
    {
        return [
            $this->mahasiswaName,
            $row['tanggal'] ?? '-',
            $row['hari'] ?? '-',
            $row['keterangan'] ?? '-',
            $row['bukti'] ? url('storage/' . $row['bukti']) : '-',
            $row['created_at'] ?? '-'
        ];
    }
}
