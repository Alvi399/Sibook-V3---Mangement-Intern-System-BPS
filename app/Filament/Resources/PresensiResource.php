<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PresensiResource\Pages;
use App\Models\Presensi;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Illuminate\Support\Facades\DB;

class PresensiResource extends Resource
{
    protected static ?string $model = Presensi::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Presensi Magang';
    protected static ?string $label = 'Presensi Mahasiswa Magang';

    public static function form(Form $form): Form
    {
        return $form->schema([
            //
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('mahasiswa.name')
                    ->label('Nama Mahasiswa')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->date('d M Y')
                    ->label('Tanggal')
                    ->sortable(),

                TextColumn::make('jam_datang')
                    ->label('Jam Datang')
                    ->formatStateUsing(fn ($state) => $state ? substr($state, 0, 5) : '-'),

                TextColumn::make('jam_pulang')
                    ->label('Jam Pulang')
                    ->formatStateUsing(fn ($state) => $state ? substr($state, 0, 5) : '-'),

                // BUG3 FIX: Actual stored values = 'Tepat Waktu' | 'Terlambat'
                TextColumn::make('status_datang')
                    ->label('Status Datang')
                    ->badge()
                    ->color(fn (?string $state): string => match (true) {
                        in_array(strtolower($state ?? ''), ['tepat waktu', 'ontime']) => 'success',
                        in_array(strtolower($state ?? ''), ['terlambat', 'telat'])     => 'danger',
                        default                                                        => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state) => $state ?? '-'),

                // BUG3 FIX: Actual stored value = 'Pulang'
                TextColumn::make('status_pulang')
                    ->label('Status Pulang')
                    ->badge()
                    ->color(fn (?string $state): string => match (true) {
                        in_array(strtolower($state ?? ''), ['pulang', 'tepat waktu', 'ontime']) => 'success',
                        in_array(strtolower($state ?? ''), ['pulang awal'])                     => 'warning',
                        default                                                                 => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state) => $state ?? 'Belum Pulang'),
            ])
            ->filters([
                // Filter by mahasiswa
                Filter::make('user_id')
                    ->label('Mahasiswa')
                    ->form([
                        Select::make('user_id')
                            ->label('Pilih Mahasiswa')
                            ->options(
                                User::where('role', 'magang')
                                    ->where('is_approved', true)
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                            )
                            ->searchable(),
                    ])
                    ->query(fn ($query, $data) =>
                        $query->when($data['user_id'], fn ($q) =>
                            $q->where('user_id', $data['user_id'])
                        )
                    ),

                // Filter by date
                Filter::make('created_at')
                    ->label('Tanggal')
                    ->form([
                        DatePicker::make('created_at')->label('Pilih Tanggal'),
                    ])
                    ->query(fn ($query, $data) =>
                        $query->when($data['created_at'], fn ($q, $date) =>
                            $q->whereDate('created_at', $date)
                        )
                    ),

                // BUG3 FIX: filter options now match actual stored values
                Filter::make('status_datang')
                    ->label('Status Datang')
                    ->form([
                        Select::make('status_datang')
                            ->label('Status Datang')
                            ->options([
                                'Tepat Waktu' => 'Tepat Waktu',
                                'Terlambat'   => 'Terlambat',
                            ]),
                    ])
                    ->query(function ($query, $data) {
                        if (!empty($data['status_datang'])) {
                            if (strtolower($data['status_datang']) === 'tepat waktu') {
                                $query->whereIn(DB::raw('LOWER(status_datang)'), ['tepat waktu', 'ontime']);
                            } elseif (strtolower($data['status_datang']) === 'terlambat') {
                                $query->whereIn(DB::raw('LOWER(status_datang)'), ['terlambat', 'telat']);
                            } else {
                                $query->where('status_datang', $data['status_datang']);
                            }
                        }
                    }),

                Filter::make('status_pulang')
                    ->label('Status Pulang')
                    ->form([
                        Select::make('status_pulang')
                            ->label('Status Pulang')
                            ->options([
                                'Pulang'      => 'Pulang',
                                'Pulang Awal' => 'Pulang Awal',
                            ]),
                    ])
                    ->query(function ($query, $data) {
                        if (!empty($data['status_pulang'])) {
                            $query->where('status_pulang', $data['status_pulang']);
                        }
                    }),
            ])
            ->actions([
                // No edit — read-only view
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPresensis::route('/'),
            'create' => Pages\CreatePresensi::route('/create'),
            'edit'   => Pages\EditPresensi::route('/{record}/edit'),
        ];
    }
}
