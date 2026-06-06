<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PengumumanResource\Pages;
use App\Filament\Resources\PengumumanResource\RelationManagers;
use App\Models\Pengumuman;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PengumumanResource extends Resource
{
    protected static ?string $model = Pengumuman::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $navigationLabel = 'Pengumuman';
    protected static ?string $label = 'Pengumuman';

    // Menyembunyikan resource dari navigasi
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\Select::make('tingkat_urgensi')
                    ->label('Tingkat Urgensi')
                    ->required()
                    ->options([
                        'Umum' => 'Umum',
                        'Penting' => 'Penting',
                        'Sangat Penting' => 'Sangat Penting',
                    ]),
                Forms\Components\TextInput::make('judul_pengumuman')
                    ->label('Judul Pengumuman')
                    ->required()
                    ->maxLength(255),
                Forms\Components\DatePicker::make('untuk_tanggal')
                    ->label('Untuk Tanggal')
                    ->required()
                    ->default(now()),
                Forms\Components\Textarea::make('isi_pengumuman')
                    ->label('Isi Pengumuman')
                    ->required()
                    ->maxLength(65535),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\BadgeColumn::make('tingkat_urgensi')
                    ->label('Tingkat Urgensi')
                    ->colors([
                        'gray' => fn ($state) => $state === 'Umum',
                        'warning' => fn ($state) => $state === 'Penting',
                        'danger' => fn ($state) => $state === 'Sangat Penting',
                    ]),
                Tables\Columns\TextColumn::make('judul_pengumuman')->label('Judul Pengumuman'),
                Tables\Columns\TextColumn::make('untuk_tanggal')
                    ->label('Untuk Tanggal')
                    ->date(),
                Tables\Columns\TextColumn::make('created_at')
                    ->date()
                    ->label('Tanggal Dibuat'),
                Tables\Columns\BadgeColumn::make('status_pengumuman')
                    ->label('Status Pengumuman')
                    ->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Expired')
                    ->colors([
                        'success' => fn ($state) => $state,
                        'danger' => fn ($state) => !$state,
                    ]),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('toggleStatus')
                    ->label('Selesai')
                    ->icon('heroicon-o-document-check')
                    ->action(function ($record) {
                        $record->status_pengumuman = !$record->status_pengumuman;
                        $record->save();
                    })
                    ->color(fn ($record) => $record->status_pengumuman ? 'success' : 'success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status_pengumuman == 1),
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
            'index' => Pages\ListPengumumen::route('/'),
            'create' => Pages\CreatePengumuman::route('/create'),
            'edit' => Pages\EditPengumuman::route('/{record}/edit'),
        ];
    }
}
