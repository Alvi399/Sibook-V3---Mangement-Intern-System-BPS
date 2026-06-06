<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PermohonanMagangResource\Pages;
use App\Models\PermohonanMagang;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;

class PermohonanMagangResource extends Resource
{
    protected static ?string $model = PermohonanMagang::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Permohonan Magang';
    protected static ?string $pluralModelLabel = 'Permohonan Magang';
    protected static ?string $modelLabel = 'Permohonan Magang';
    protected static ?int $navigationSort = 3;

    // ─── Navigation badge: shows count of Pending applications ─────────────────
    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', 'Pending')->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::where('status', 'Pending')->count() > 0 ? 'warning' : null;
    }

    // ─── Form (view-only in practice; admin edits status via actions) ──────────
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Identitas Pemohon')
                ->schema([
                    Forms\Components\TextInput::make('nama')
                        ->label('Nama Lengkap')
                        ->disabled()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('asal_universitas')
                        ->label('Asal Universitas / Institusi')
                        ->disabled()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('program_studi')
                        ->label('Program Studi / Jurusan')
                        ->disabled()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('no_whatsapp')
                        ->label('Nomor WhatsApp')
                        ->disabled()
                        ->maxLength(20),

                    Forms\Components\TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->disabled()
                        ->maxLength(255),
                ])
                ->columns(2),

            Forms\Components\Section::make('Rencana Magang')
                ->schema([
                    Forms\Components\DatePicker::make('tanggal_mulai')
                        ->label('Rencana Mulai Magang')
                        ->disabled(),

                    Forms\Components\DatePicker::make('tanggal_selesai')
                        ->label('Rencana Selesai Magang')
                        ->disabled(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Dokumen Lampiran')
                ->schema([
                    Forms\Components\TextInput::make('link_cv')
                        ->label('Link CV / Portofolio')
                        ->url()
                        ->disabled()
                        ->suffixIcon('heroicon-o-arrow-top-right-on-square'),

                    Forms\Components\TextInput::make('link_proposal')
                        ->label('Link Proposal Magang')
                        ->url()
                        ->disabled()
                        ->suffixIcon('heroicon-o-arrow-top-right-on-square'),
                ])
                ->columns(2),

            Forms\Components\Section::make('Status Permohonan')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'Pending'  => 'Pending',
                            'Approved' => 'Approved',
                            'Rejected' => 'Rejected',
                        ])
                        ->required(),
                ]),
        ]);
    }

    // ─── Table ─────────────────────────────────────────────────────────────────
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Pemohon')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('asal_universitas')
                    ->label('Universitas / Institusi')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('program_studi')
                    ->label('Program Studi')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('no_whatsapp')
                    ->label('No. WhatsApp')
                    ->copyable()
                    ->icon('heroicon-o-phone'),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->copyable()
                    ->icon('heroicon-o-envelope'),

                Tables\Columns\TextColumn::make('tanggal_mulai')
                    ->label('Mulai Magang')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal_selesai')
                    ->label('Selesai Magang')
                    ->date('d M Y')
                    ->sortable(),

                // Status badge
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pending'  => 'warning',
                        'Approved' => 'success',
                        'Rejected' => 'danger',
                        default    => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tgl. Daftar')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Permohonan')
                    ->options([
                        'Pending'  => 'Pending',
                        'Approved' => 'Approved',
                        'Rejected' => 'Rejected',
                    ]),
            ])
            ->actions([
                // ── View detail with links ──────────────────────────────────
                Action::make('detail')
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->modalHeading('Detail Permohonan Magang')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->modalContent(fn (PermohonanMagang $record) => view(
                        'filament.custom.detail_permohonan_magang',
                        compact('record')
                    )),

                // ── Approve ────────────────────────────────────────────────
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approve Permohonan Magang')
                    ->modalDescription(fn (PermohonanMagang $record) =>
                        "Apakah Anda yakin ingin menyetujui permohonan dari {$record->nama}? Status akan berubah menjadi Approved."
                    )
                    ->modalSubmitActionLabel('Ya, Approve')
                    ->visible(fn (PermohonanMagang $record) => $record->status !== 'Approved')
                    ->action(function (PermohonanMagang $record) {
                        $record->update(['status' => 'Approved']);

                        Notification::make()
                            ->title('Permohonan Disetujui')
                            ->success()
                            ->body("Permohonan magang dari {$record->nama} telah disetujui.")
                            ->send();
                    }),

                // ── Reject ─────────────────────────────────────────────────
                Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Tolak Permohonan Magang')
                    ->modalDescription(fn (PermohonanMagang $record) =>
                        "Apakah Anda yakin ingin menolak permohonan dari {$record->nama}? Status akan berubah menjadi Rejected."
                    )
                    ->modalSubmitActionLabel('Ya, Tolak')
                    ->visible(fn (PermohonanMagang $record) => $record->status !== 'Rejected')
                    ->action(function (PermohonanMagang $record) {
                        $record->update(['status' => 'Rejected']);

                        Notification::make()
                            ->title('Permohonan Ditolak')
                            ->danger()
                            ->body("Permohonan magang dari {$record->nama} telah ditolak.")
                            ->send();
                    }),

                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // ── Bulk Approve ────────────────────────────────────────
                    Tables\Actions\BulkAction::make('approve_bulk')
                        ->label('Approve Terpilih')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Approve Permohonan Terpilih')
                        ->modalDescription('Semua permohonan yang dipilih akan disetujui.')
                        ->action(function ($records) {
                            $records->each->update(['status' => 'Approved']);

                            Notification::make()
                                ->title('Permohonan Disetujui')
                                ->success()
                                ->body(count($records) . ' permohonan telah disetujui.')
                                ->send();
                        }),

                    // ── Bulk Reject ─────────────────────────────────────────
                    Tables\Actions\BulkAction::make('reject_bulk')
                        ->label('Tolak Terpilih')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Tolak Permohonan Terpilih')
                        ->modalDescription('Semua permohonan yang dipilih akan ditolak.')
                        ->action(function ($records) {
                            $records->each->update(['status' => 'Rejected']);

                            Notification::make()
                                ->title('Permohonan Ditolak')
                                ->danger()
                                ->body(count($records) . ' permohonan telah ditolak.')
                                ->send();
                        }),

                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Belum Ada Permohonan Magang')
            ->emptyStateDescription('Permohonan magang dari calon peserta akan muncul di sini.')
            ->emptyStateIcon('heroicon-o-clipboard-document-list');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPermohonanMagangs::route('/'),
            'create' => Pages\CreatePermohonanMagang::route('/create'),
            'edit'   => Pages\EditPermohonanMagang::route('/{record}/edit'),
        ];
    }
}
