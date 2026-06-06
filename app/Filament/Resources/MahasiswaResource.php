<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MahasiswaResource\Pages;
use App\Filament\Resources\MahasiswaResource\RelationManagers;
use App\Models\User;
use App\Models\Logbook;
use App\Models\Presensi;
use App\Models\Perizinan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Hash;
use Filament\Notifications\Notification;
use Barryvdh\DomPDF\Facade\Pdf;

class MahasiswaResource extends Resource
{
    protected static ?string $model = User::class;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('is_approved', true)->where('role', 'magang');
    }

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static ?string $navigationLabel = 'Mahasiswa Magang';
    protected static ?int $navigationSort = 2;
    protected static ?string $label = 'Data Mahasiswa Magang';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Mahasiswa')
                ->disabled()
                ->maxLength(255),
            Forms\Components\TextInput::make('no_whatsapp')
                ->label('No WhatsApp')
                ->disabled()
                ->maxLength(15),
            Forms\Components\TextInput::make('email')
                ->label('Email')
                ->disabled()
                ->email()
                ->maxLength(255),
            Forms\Components\TextInput::make('asal_universitas')
                ->label('Asal Universitas')
                ->disabled()
                ->maxLength(255),
            Forms\Components\Select::make('tim_divisi')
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
            Forms\Components\DatePicker::make('tanggal_masuk')
                ->label('Tanggal Masuk')
                ->disabled()
                ->default(now()),
            Forms\Components\DatePicker::make('tanggal_keluar')
                ->label('Tanggal Keluar')
                ->disabled()
                ->default(now()->addMonths(3)),
            Forms\Components\TextInput::make('total_hari_kerja')
                ->label('Total Hari Kerja Aktif')
                ->default(0)
                ->disabled(),
            // gunakan dengan radio button untuk status
            Forms\Components\Select::make('status')
                ->label('Status Magang')
                ->options([
                    'Aktif' => 'Aktif',
                    'Selesai' => 'Selesai',
                ])
                ->default('Aktif')
                ->required()
                ->reactive()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama Mahasiswa')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('no_whatsapp')->label('No WhatsApp')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->label('Email')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('asal_universitas')->label('Asal Universitas')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tim_divisi')->label('Tim / Divisi')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode')
                    ->getStateUsing(function ($record) {
                        $tanggalMasuk = \Carbon\Carbon::parse($record->tanggal_masuk)->translatedFormat('d F Y');
                        $tanggalKeluar = \Carbon\Carbon::parse($record->tanggal_keluar)->translatedFormat('d F Y');
                        return $tanggalMasuk . ' - ' . $tanggalKeluar;
                    }),
                Tables\Columns\TextColumn::make('total_hari_kerja')
                    ->label('Total Hari Kerja')
                    ->getStateUsing(function ($record) {
                        return $record->total_hari_kerja . ' hari';
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status Magang')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Aktif'   => 'info',
                        'Selesai' => 'success',
                        default   => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Action::make('Ganti Password')
                    ->icon('heroicon-o-key')
                    ->color('info')
                    ->form([Forms\Components\TextInput::make('password')->label('Password Baru')->password()->required()->minLength(6), Forms\Components\TextInput::make('password_confirmation')->label('Konfirmasi Password')->password()->required()->same('password')])
                    ->action(function (array $data, User $record): void {
                        $record->update([
                            'password' => Hash::make($data['password']),
                        ]);
                        Notification::make()->title('Password berhasil diperbarui')->success()->send();
                    })
                    ->modalHeading('Ganti Password')
                    ->requiresConfirmation(),
                //ditambah bilal
                Action::make('Laporan')
                    ->label('Laporan')
                    ->icon('heroicon-o-document-text')
                    ->url(fn ($record) => route('laporan.mahasiswa', $record->id))
                    ->openUrlInNewTab(),
                // Action::make('Laporan Mahasiswa')
                //     ->icon('heroicon-o-document')
                //     ->action(function ($record) {
                //         $logbookMhs = Logbook::where('user_id', $record->id)->get();
                //         $presensiMhs = Presensi::where('user_id', $record->id)->get();
                //         $presensiDatangOntime = Presensi::where('user_id', $record->id)->where('status_datang', 'Ontime')->get();
                //         $presensiDatangTerlambat = Presensi::where('user_id', $record->id)->where('status_datang', 'Terlambat')->get();
                //         $presensiPulangOntime = Presensi::where('user_id', $record->id)->where('status_pulang', 'Ontime')->get();
                //         $presensiPulangAwal = Presensi::where('user_id', $record->id)->where('status_pulang', 'Pulang Awal')->get();
                //         $perizinans = Perizinan::where('user_id', $record->id)->get();
                //         $mahasiswa = User::where('id', $record->id)->first();

                //         $pdf = Pdf::loadView('userPage.pdf.laporan', ['mahasiswa' => $mahasiswa, 'logbookMhs' => $logbookMhs, 'presensiMhs' => $presensiMhs, 'presensiDatangOntime' => $presensiDatangOntime, 'presensiDatangTerlambat' => $presensiDatangTerlambat, 'presensiPulangOntime' => $presensiPulangOntime, 'presensiPulangAwal' => $presensiPulangAwal, 'perizinans' => $perizinans]);
                //         return response()->streamDownload(function () use ($pdf) {
                //             echo $pdf->output();
                //         }, 'laporan_magang_' . $record->name . '.pdf');
                //     }),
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
            'index' => Pages\ListMahasiswas::route('/'),
            'create' => Pages\CreateMahasiswa::route('/create'),
            'edit' => Pages\EditMahasiswa::route('/{record}/edit'),
        ];
    }
}
