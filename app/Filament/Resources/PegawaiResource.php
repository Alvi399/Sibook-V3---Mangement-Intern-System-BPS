<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PegawaiResource\Pages;
use App\Filament\Resources\PegawaiResource\RelationManagers;
use App\Models\Pegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PegawaiResource extends Resource
{
    protected static ?string $model = Pegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?string $navigationLabel = 'Pegawai';
    protected static ?string $label = 'Data Pegawai';

    // Method untuk menyembunyikan resource dari navigasi
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    // Method untuk membatasi akses ke halaman resource
    public static function canAccess(): bool
    {
        return auth()->user()->role === 'admin';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\TextInput::make('nama')
                    ->label('Nama Pegawai')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('team_divisi')
                    ->options([
                        'Umum' => 'Umum',
                        'Humas, dan Pojok Statistik, SDI' => 'Humas, dan Pojok Statistik, SDI',
                        'Diseminasi, Pengolahan Data, Jaringan' => 'Diseminasi, Pengolahan Data, Jaringan',
                        'Susenas dan Sakerduk, Ketahanan Sosial dan Desa Cantik' => 'Susenas dan Sakerduk, Ketahanan Sosial dan Desa Cantik',
                        'Pertanian, Industri dan PEK' => 'Pertanian, Industri dan PEK',
                        'Distribusi Jasa' => 'Distribusi Jasa',
                        'Harga' => 'Harga',
                        'Neraca Produksi dan Konsumsi, Analisis' => 'Neraca Produksi dan Konsumsi, Analisis',
                        'SAKIP, ZI, IPS' => 'SAKIP, ZI, IPS'
                    ]),
                Forms\Components\Select::make('jabatan')
                    ->options([
                        'Kepala Pimpinan' => 'Kepala Pimpinan',
                        'Ketua Team' => 'Ketua Team',
                        'Pegawai' => 'Pegawai',
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')->label('Nama Pegawai'),
                Tables\Columns\TextColumn::make('team_divisi')->label('Team/Divisi'),
                Tables\Columns\TextColumn::make('jabatan')->label('Jabatan'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListPegawais::route('/'),
            'create' => Pages\CreatePegawai::route('/create'),
            'edit' => Pages\EditPegawai::route('/{record}/edit'),
        ];
    }
}
