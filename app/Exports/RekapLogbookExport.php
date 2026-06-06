<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Collection;

class RekapLogbookExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $data;
    protected $mahasiswaName;

    public function __construct(array $data, ?string $mahasiswaName = null)
    {
        $this->data = collect($data);
        $this->mahasiswaName = $mahasiswaName ?? 'Data Logbook';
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
            'Fase GSBPM',
            'Deskripsi Kegiatan',
            'Jam Mulai',
            'Jam Selesai',
            'Status'
        ];
    }

    public function map($row): array
    {
        return [
            $this->mahasiswaName,
            $row['tanggal'] ?? '-',
            $row['hari'] ?? '-',
            $row['gsbpm'] ?? '-',
            $row['deskripsi'] ?? '-',
            $row['jam_mulai'] ?? '-',
            $row['jam_selesai'] ?? '-',
            $row['status'] ?? '-'
        ];
    }
}
