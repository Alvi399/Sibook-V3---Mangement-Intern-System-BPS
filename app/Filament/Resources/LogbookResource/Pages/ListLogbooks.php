<?php

namespace App\Filament\Resources\LogbookResource\Pages;

use App\Filament\Resources\LogbookResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListLogbooks extends ListRecords
{
    protected static string $resource = LogbookResource::class;

    protected function getTableQuery(): ?Builder
    {
        $query = parent::getTableQuery();

        $dateFrom = request()->query('date_from');
        $dateTo = request()->query('date_to');
        $status = request()->query('status');

        if ($dateFrom && $dateTo) {
            $query->whereBetween('created_at', [
                \Carbon\Carbon::parse($dateFrom)->startOfDay(),
                \Carbon\Carbon::parse($dateTo)->endOfDay(),
            ]);
        }

        if ($status) {
            $query->where('status', $status);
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
