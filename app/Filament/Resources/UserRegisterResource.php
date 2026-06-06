<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserRegisterResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UserRegisterResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-plus';

    protected static ?string $navigationLabel = 'User Register';

    protected static ?string $pluralModelLabel = 'User Register';

    protected static ?string $modelLabel = 'User Register';

    // Filter hanya user yang belum di-approve
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('is_approved', false)->where('role', 'magang');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi User')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('username')
                            ->label('Username')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('no_whatsapp')
                            ->label('No. WhatsApp')
                            ->tel()
                            ->maxLength(20),

                        Forms\Components\TextInput::make('asal_universitas')
                            ->label('Asal Universitas')
                            ->maxLength(255),

                        Forms\Components\Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options([
                                'Laki-laki' => 'Laki-laki',
                                'Perempuan' => 'Perempuan',
                            ]),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('username')
                    ->label('Username')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->icon('heroicon-o-envelope'),

                Tables\Columns\TextColumn::make('no_whatsapp')
                    ->label('No. WhatsApp')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-o-phone'),

                Tables\Columns\TextColumn::make('asal_universitas')
                    ->label('Asal Universitas')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Laki-laki' => 'info',
                        'Perempuan' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'Laki-laki' => 'Laki-laki',
                        'Perempuan' => 'Perempuan',
                    ]),
            ])
            ->actions([
                // Action Approve
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approve User')
                    ->modalDescription('Apakah Anda yakin ingin menyetujui user ini?')
                    ->modalSubmitActionLabel('Ya, Approve')
                    ->action(function (User $record) {
                        $record->update(['is_approved' => true]);

                        Notification::make()
                            ->title('User Berhasil Di-approve')
                            ->success()
                            ->body("User {$record->name} telah disetujui.")
                            ->send();
                    })
                    ->after(function () {
                        // Redirect atau refresh setelah approve
                        redirect()->route('filament.admin.resources.user-registers.index');
                    }),

                // Action Reject
                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Reject User')
                    ->modalDescription('Apakah Anda yakin ingin menolak user ini? Data akan dihapus secara permanen.')
                    ->modalSubmitActionLabel('Ya, Reject & Hapus')
                    ->action(function (User $record) {
                        $userName = $record->name;
                        $record->delete();

                        Notification::make()
                            ->title('User Berhasil Ditolak')
                            ->danger()
                            ->body("User {$userName} telah ditolak dan dihapus.")
                            ->send();
                    }),

                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Bulk Approve
                    Tables\Actions\BulkAction::make('approve_bulk')
                        ->label('Approve Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Approve Multiple Users')
                        ->modalDescription('Apakah Anda yakin ingin menyetujui semua user yang dipilih?')
                        ->action(function ($records) {
                            $records->each->update(['is_approved' => true]);

                            Notification::make()
                                ->title('Users Berhasil Di-approve')
                                ->success()
                                ->body(count($records).' user telah disetujui.')
                                ->send();
                        }),

                    // Bulk Reject
                    Tables\Actions\BulkAction::make('reject_bulk')
                        ->label('Reject Selected')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Reject Multiple Users')
                        ->modalDescription('Apakah Anda yakin ingin menolak dan menghapus semua user yang dipilih?')
                        ->action(function ($records) {
                            $count = count($records);
                            $records->each->delete();

                            Notification::make()
                                ->title('Users Berhasil Ditolak')
                                ->danger()
                                ->body("{$count} user telah ditolak dan dihapus.")
                                ->send();
                        }),

                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Tidak Ada User yang Perlu Di-approve')
            ->emptyStateDescription('Semua user baru sudah di-approve atau tidak ada pendaftaran baru.')
            ->emptyStateIcon('heroicon-o-user-group');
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
            'index' => Pages\ListUserRegisters::route('/'),
            // 'create' => Pages\CreateUserRegister::route('/create'), // Disable create karena ini untuk approval saja
            // 'edit' => Pages\EditUserRegister::route('/{record}/edit'), // Disable edit, gunakan view saja
        ];
    }

    // Tambahkan badge di navigation untuk jumlah user pending
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('is_approved', false)->where('role', 'magang')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::where('is_approved', false)->where('role', 'magang')->count() > 0 ? 'warning' : null;
    }
}
