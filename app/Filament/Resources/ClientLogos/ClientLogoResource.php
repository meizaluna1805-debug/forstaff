<?php

namespace App\Filament\Resources\ClientLogos;

use App\Filament\Resources\ClientLogos\Pages\ManageClientLogos;
use App\Models\ClientLogo;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class ClientLogoResource extends Resource
{
    protected static ?string $model = ClientLogo::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Home';

    protected static ?string $navigationLabel = 'Logo Klien';

    protected static ?string $modelLabel = 'Logo Klien';

    protected static ?string $pluralModelLabel = 'Logo Klien';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $slug = 'client-logos';

    protected static ?int $navigationSort = -5;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('name')
                    ->label('Nama Perusahaan')
                    ->placeholder('Contoh: Bali District')
                    ->required()
                    ->maxLength(100)
                    ->unique(ignoreRecord: true),

                FileUpload::make('logo_path')
                    ->label('Unggah Logo')
                    ->image()
                    ->acceptedFileTypes([
                        'image/png',
                        'image/jpeg',
                        'image/webp',
                    ])
                    ->disk('public')
                    ->directory('client-logos')
                    ->visibility('public')
                    ->preventFilePathTampering()
                    ->imagePreviewHeight('120')
                    ->maxSize(2048)
                    ->required()
                    ->helperText(
                        'PNG, JPG, atau WebP, maksimal 2 MB. '
                        . 'Logo berlatar transparan disarankan.'
                    ),

                TextInput::make('sort_order')
                    ->label('Urutan Tampil')
                    ->integer()
                    ->minValue(0)
                    ->maxValue(4294967295)
                    ->required()
                    ->default(
                        fn (): int =>
                            ((int) ClientLogo::query()->max('sort_order')) + 1
                    )
                    ->helperText('Angka lebih kecil tampil lebih dulu.'),

                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true)
                    ->helperText(
                        'Logo aktif ditampilkan di halaman Home.'
                    ),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextEntry::make('name')
                    ->label('Nama Perusahaan'),

                ImageEntry::make('logo_path')
                    ->label('Logo')
                    ->disk('public')
                    ->visibility('public')
                    ->imageSize(120)
                    ->extraImgAttributes([
                        'style' => 'object-fit: contain;',
                    ]),

                TextEntry::make('sort_order')
                    ->label('Urutan Tampil'),

                TextEntry::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn (bool $state): string =>
                            $state ? 'Aktif' : 'Nonaktif'
                    )
                    ->color(
                        fn (bool $state): string =>
                            $state ? 'success' : 'gray'
                    ),

                TextEntry::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y, H:i'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo_path')
                    ->label('Logo')
                    ->disk('public')
                    ->visibility('public')
                    ->imageWidth(90)
                    ->imageHeight(40)
                    ->extraImgAttributes([
                        'style' => 'object-fit: contain;',
                    ]),

                TextColumn::make('name')
                    ->label('Nama Perusahaan')
                    ->searchable()
                    ->wrap(),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),

                TextColumn::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn (bool $state): string =>
                            $state ? 'Aktif' : 'Nonaktif'
                    )
                    ->color(
                        fn (bool $state): string =>
                            $state ? 'success' : 'gray'
                    ),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('Semua status')
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat')
                    ->icon(Heroicon::OutlinedEye)
                    ->iconButton()
                    ->tooltip('Lihat detail logo')
                    ->color('primary')
                    ->extraAttributes([
                        'class' => 'fs-latest-action fs-latest-edit',
                    ])
                    ->modalHeading('Detail Logo Klien')
                    ->modalCancelActionLabel('Tutup'),

                EditAction::make()
                    ->label('Edit')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->iconButton()
                    ->tooltip('Edit logo')
                    ->color('primary')
                    ->extraAttributes([
                        'class' => 'fs-latest-action fs-latest-edit',
                    ])
                    ->modalHeading('Edit Logo Klien')
                    ->modalSubmitActionLabel('Simpan perubahan')
                    ->modalCancelActionLabel('Batal')
                    ->successNotificationTitle(
                        'Logo klien berhasil diperbarui'
                    ),

                DeleteAction::make()
                    ->label('Hapus')
                    ->icon(Heroicon::OutlinedTrash)
                    ->iconButton()
                    ->tooltip('Hapus logo')
                    ->color('danger')
                    ->extraAttributes([
                        'class' => 'fs-latest-action fs-latest-delete',
                    ])
                    ->requiresConfirmation()
                    ->modalHeading('Hapus logo klien?')
                    ->modalDescription(
                        'Logo ini akan dihapus dari daftar '
                        . 'dan tidak ditampilkan di halaman Home.'
                    )
                    ->modalSubmitActionLabel('Hapus')
                    ->modalCancelActionLabel('Batal')
                    ->successNotificationTitle(
                        'Logo klien berhasil dihapus'
                    ),
            ])
            ->recordActionsColumnLabel('Aksi')
            ->searchPlaceholder('Cari perusahaan...')
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->emptyStateHeading('Belum ada logo klien')
            ->emptyStateDescription(
                'Klik Tambah Logo untuk menambahkan perusahaan.'
            );
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageClientLogos::route('/'),
        ];
    }
}