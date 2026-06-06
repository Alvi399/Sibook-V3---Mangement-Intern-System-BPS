<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PresensiManualResource\Pages;
use App\Models\PresensiManual;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;

class PresensiManualResource extends Resource
{
    protected static ?string $model = PresensiManual::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationLabel = 'Presensi Manual';

    protected static ?string $pluralModelLabel = 'Presensi Manual';

    protected static ?string $modelLabel = 'Presensi Manual';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jam_datang')
                    ->label('Jam Presentasi Datang')
                    ->formatStateUsing(fn ($record) => $record->jam_datang ? $record->created_at->format('d M Y') . ', ' . substr($record->jam_datang, 0, 5) : '-'),
                Tables\Columns\ImageColumn::make('bukti_datang')
                    ->label('Foto Datang')
                    ->disk('public')
                    ->circular()
                    ->state(fn ($record) => ($record->bukti_datang && \Illuminate\Support\Facades\Storage::disk('public')->exists($record->bukti_datang)) ? $record->bukti_datang : null)
                    ->defaultImageUrl(fn ($record) => "https://ui-avatars.com/api/?name=" . urlencode($record->user->name ?? 'User') . "&color=7F9CF5&background=EBF4FF"),
                Tables\Columns\TextColumn::make('jam_pulang')
                    ->label('Jam Presentasi Pulang')
                    ->formatStateUsing(fn ($record) => $record->jam_pulang ? $record->created_at->format('d M Y') . ', ' . substr($record->jam_pulang, 0, 5) : '-'),
                Tables\Columns\ImageColumn::make('bukti_pulang')
                    ->label('Foto Pulang')
                    ->disk('public')
                    ->circular()
                    ->state(fn ($record) => ($record->bukti_pulang && \Illuminate\Support\Facades\Storage::disk('public')->exists($record->bukti_pulang)) ? $record->bukti_pulang : null)
                    ->defaultImageUrl(fn ($record) => "https://ui-avatars.com/api/?name=" . urlencode($record->user->name ?? 'User') . "&color=A8B5A2&background=FDF8F0"),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                Action::make('viewLocation')
                    ->label('Lokasi Presensi Datang')
                    ->icon('heroicon-o-map-pin')
                    ->color('info')
                    ->modalHeading('Lokasi Presensi Datang')
                    ->modalContent(fn ($record) => view('filament.modals.location-map', [
                        'longitude' => $record->long_datang,
                        'latitude' => $record->lat_datang,
                        'user' => $record->user,
                        'jam' => $record->jam_datang,
                    ]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->visible(fn ($record) => $record->lat_datang && $record->long_datang && $record->jam_datang),
                
                Action::make('viewPhotoDatang')
                    ->label('Foto Datang')
                    ->icon('heroicon-o-camera')
                    ->color('info')
                    ->modalHeading('Foto Presensi Datang')
                    ->modalContent(fn ($record) => view('filament.modals.photo-viewer', [
                        'photo' => $record->bukti_datang,
                        'user' => $record->user,
                        'jam' => $record->jam_datang,
                    ]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->visible(fn ($record) => $record->bukti_datang),

                Action::make('viewLocationPulang')
                    ->label('Lokasi Presensi Pulang')
                    ->icon('heroicon-o-map-pin')
                    ->color('success')
                    ->modalHeading('Lokasi Presensi Pulang')
                    ->modalContent(fn ($record) => view('filament.modals.location-map', [
                        'latitude' => $record->lat_pulang,
                        'longitude' => $record->long_pulang,
                        'user' => $record->user,
                        'jam' => $record->jam_pulang,
                    ]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->visible(fn ($record) => $record->lat_pulang && $record->long_pulang && $record->jam_pulang),
                
                Action::make('viewPhotoPulang')
                    ->label('Foto Pulang')
                    ->icon('heroicon-o-camera')
                    ->color('success')
                    ->modalHeading('Foto Presensi Pulang')
                    ->modalContent(fn ($record) => view('filament.modals.photo-viewer', [
                        'photo' => $record->bukti_pulang,
                        'user' => $record->user,
                        'jam' => $record->jam_pulang,
                    ]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->visible(fn ($record) => $record->bukti_pulang),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPresensiManuals::route('/'),
            'create' => Pages\CreatePresensiManual::route('/create'),
            'edit' => Pages\EditPresensiManual::route('/{record}/edit'),
        ];
    }
}
