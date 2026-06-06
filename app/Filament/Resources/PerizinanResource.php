<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PerizinanResource\Pages;
use App\Filament\Resources\PerizinanResource\RelationManagers;
use App\Models\Perizinan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\Action;

class PerizinanResource extends Resource
{
    protected static ?string $model = Perizinan::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'Perizinan';
    protected static ?string $label = 'Perizinan Ketidakhadiran';

    public static function form(Form $form): Form
    {
        return $form->schema([
            //
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([Tables\Columns\TextColumn::make('mahasiswa.name')->label('Nama Mahasiswa')->searchable()->sortable(), Tables\Columns\TextColumn::make('mahasiswa.asal_universitas')->label('Asal Universitas')->searchable()->sortable(), Tables\Columns\TextColumn::make('tanggal_izin')->label('Tanggal Izin')->date()->sortable(), Tables\Columns\TextColumn::make('keterangan_izin')->label('Keterangan Izin')->sortable()])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Action::make('lihat_gambar')
                    ->icon('heroicon-o-eye')
                    ->label('Bukti Izin')
                    ->modalHeading('Bukti Izin Ketidakhadiran')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->modalContent(function ($record) {
                        $imageUrl = asset('storage/' . $record->bukti);
                        return view('filament.custom.detail_bukti', compact('imageUrl'));
                    })
                    ->color('warning'),
            ])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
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
            'index' => Pages\ListPerizinans::route('/'),
            'create' => Pages\CreatePerizinan::route('/create'),
            'edit' => Pages\EditPerizinan::route('/{record}/edit'),
        ];
    }
}
