<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JadwalPresensiResource\Pages;
use App\Models\JadwalPresensi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JadwalPresensiResource extends Resource
{
    protected static ?string $model = JadwalPresensi::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationLabel = 'Jadwal Presensi';
    protected static ?string $navigationGroup = 'Presensi';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Rentang Tanggal')
                ->schema([
                    Forms\Components\DatePicker::make('tanggal_mulai')
                        ->label('Tanggal Mulai')
                        ->required(),
                    Forms\Components\DatePicker::make('tanggal_selesai')
                        ->label('Tanggal Selesai')
                        ->required()
                        ->afterOrEqual('tanggal_mulai'),
                ])->columns(2),

            Forms\Components\Section::make('Batas Waktu')
                ->description('Mahasiswa yang hadir setelah jam masuk dianggap Terlambat. Mahasiswa yang pulang sebelum jam pulang dianggap Pulang Cepat.')
                ->schema([
                    Forms\Components\TimePicker::make('jam_masuk_batas')
                        ->label('Batas Jam Masuk (Terlambat jika lewat)')
                        ->default('07:30')
                        ->seconds(false)
                        ->required(),
                    Forms\Components\TimePicker::make('jam_pulang_batas')
                        ->label('Batas Jam Pulang (Cepat jika sebelum ini)')
                        ->default('16:00')
                        ->seconds(false)
                        ->required(),
                ])->columns(2),

            Forms\Components\TextInput::make('keterangan')
                ->label('Keterangan (opsional)')
                ->placeholder('Contoh: Jadwal kerja normal, Jadwal lebaran, dll.')
                ->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('tanggal_mulai')
                ->label('Mulai')
                ->date('d M Y')
                ->sortable(),
            Tables\Columns\TextColumn::make('tanggal_selesai')
                ->label('Selesai')
                ->date('d M Y')
                ->sortable(),
            Tables\Columns\TextColumn::make('jam_masuk_batas')
                ->label('Batas Masuk')
                ->badge()
                ->color('warning'),
            Tables\Columns\TextColumn::make('jam_pulang_batas')
                ->label('Batas Pulang')
                ->badge()
                ->color('info'),
            Tables\Columns\TextColumn::make('keterangan')
                ->label('Keterangan')
                ->default('-')
                ->limit(40),
        ])
        ->defaultSort('tanggal_mulai', 'desc')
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

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListJadwalPresensis::route('/'),
            'create' => Pages\CreateJadwalPresensi::route('/create'),
            'edit'   => Pages\EditJadwalPresensi::route('/{record}/edit'),
        ];
    }
}
