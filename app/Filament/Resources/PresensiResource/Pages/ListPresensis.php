<?php

namespace App\Filament\Resources\PresensiResource\Pages;

use App\Filament\Resources\PresensiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListPresensis extends ListRecords
{
    protected static string $resource = PresensiResource::class;

    protected function getTableQuery(): ?Builder
    {
        $query = parent::getTableQuery();

        $dateFrom = request()->query('date_from');
        $dateTo = request()->query('date_to');
        $statusDatang = request()->query('status_datang');

        if ($dateFrom && $dateTo) {
            $query->whereBetween('created_at', [
                \Carbon\Carbon::parse($dateFrom)->startOfDay(),
                \Carbon\Carbon::parse($dateTo)->endOfDay(),
            ]);
        }

        if ($statusDatang) {
            $statusLower = strtolower($statusDatang);
            if (in_array($statusLower, ['telat', 'terlambat'])) {
                // Match both seeder 'telat' and real 'Terlambat'
                $query->whereIn(\Illuminate\Support\Facades\DB::raw('LOWER(status_datang)'), ['telat', 'terlambat']);
            } elseif (in_array($statusLower, ['ontime', 'tepat waktu'])) {
                $query->whereIn(\Illuminate\Support\Facades\DB::raw('LOWER(status_datang)'), ['ontime', 'tepat waktu']);
            } else {
                $query->where('status_datang', $statusDatang);
            }
        }

        return $query;
    }

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
