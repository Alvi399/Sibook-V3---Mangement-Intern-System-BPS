<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LogbookResource\Pages;
use App\Models\Logbook;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;

class LogbookResource extends Resource
{
    protected static ?string $model = Logbook::class;

    protected static ?string $navigationIcon = 'heroicon-o-bookmark-square';
    protected static ?string $navigationLabel = 'Logbook';
    protected static ?string $label = 'Logbook Mahasiswa Magang';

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
                Tables\Columns\TextColumn::make('mahasiswa.name')
                    ->label('Nama Mahasiswa')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('jenis_kegiatan')
                    ->label('Divisi / Kegiatan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Humas'      => 'info',
                        'Distribusi' => 'warning',
                        'IPDS'       => 'success',
                        'Nerwilis'   => 'primary',
                        'Sosial'     => 'danger',
                        'Produksi'   => 'gray',
                        default      => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal_pengerjaan')
                    ->label('Tanggal Pengerjaan')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('deskripsi_kegiatan')
                    ->label('Deskripsi Kegiatan')
                    ->limit(60)
                    ->tooltip(fn ($state) => $state),

                Tables\Columns\TextColumn::make('gsbpm')
                    ->label('GSBPM')
                    ->badge()
                    ->color('primary')
                    ->formatStateUsing(fn ($state) => $state ?? '-'),

                // BUG4 FIX: BadgeColumn is deprecated; use TextColumn->badge()
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Selesai'       => 'success',
                        'Belum Selesai' => 'warning',
                        default         => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('jenis_kegiatan')
                    ->label('Divisi / Kegiatan')
                    ->options([
                        'Humas'      => 'Humas',
                        'Distribusi' => 'Distribusi',
                        'IPDS'       => 'IPDS',
                        'Nerwilis'   => 'Nerwilis',
                        'Sosial'     => 'Sosial',
                        'Produksi'   => 'Produksi',
                    ]),

                SelectFilter::make('status')
                    ->label('Status Logbook')
                    ->options([
                        'Selesai'       => 'Selesai',
                        'Belum Selesai' => 'Belum Selesai',
                    ]),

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

                // BUG6 FIX: use tanggal_pengerjaan, not created_at
                Filter::make('tanggal_pengerjaan')
                    ->label('Tanggal Pengerjaan')
                    ->form([
                        DatePicker::make('from')->label('Dari Tanggal'),
                        DatePicker::make('to')->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, $data) {
                        $query
                            ->when($data['from'], fn ($q) =>
                                $q->where('tanggal_pengerjaan', '>=', $data['from'])
                            )
                            ->when($data['to'], fn ($q) =>
                                $q->where('tanggal_pengerjaan', '<=', $data['to'])
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('tanggal_pengerjaan', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListLogbooks::route('/'),
            'create' => Pages\CreateLogbook::route('/create'),
            'edit'   => Pages\EditLogbook::route('/{record}/edit'),
        ];
    }
}
