<?php

namespace App\Filament\Resources\HomeStatistics;

use App\Filament\Resources\HomeStatistics\Pages\ManageHomeStatistics;
use App\Models\HomeStatistic;
use App\Support\IconLibrary;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;
use UnitEnum;

class HomeStatisticResource extends Resource
{
    protected static ?string $model = HomeStatistic::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Home';

    protected static ?string $navigationLabel = 'Statistik';

    protected static ?string $modelLabel = 'Statistik';

    protected static ?string $pluralModelLabel = 'Statistik Beranda';

    protected static ?string $recordTitleAttribute = 'label';

    protected static ?string $slug = 'home-statistics';

    protected static ?int $navigationSort = -10;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('label')
                    ->label('Judul')
                    ->required()
                    ->maxLength(100),

                TextInput::make('value')
                    ->label('Nilai')
                    ->required()
                    ->maxLength(50)
                    ->helperText('Contoh: 500+, 50,000+, atau 99%.'),

                Textarea::make('description')
                    ->label('Keterangan')
                    ->rows(2)
                    ->maxLength(255)
                    ->columnSpanFull(),

                Select::make('icon_key')
                    ->label('Ikon')
                    ->options(IconLibrary::options())
                    ->searchable()
                    ->default('building-office')
                    ->required()
                    ->rule(
                        Rule::in(array_keys(IconLibrary::icons()))
                    ),

                TextInput::make('sort_order')
                    ->label('Urutan Tampil')
                    ->integer()
                    ->minValue(0)
                    ->maxValue(4294967295)
                    ->required()
                    ->default(
                        fn (): int =>
                            ((int) HomeStatistic::query()->max('sort_order')) + 1
                    )
                    ->helperText('Angka lebih kecil tampil lebih dulu.'),

                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true)
                    ->helperText('Tampilkan statistik di halaman Home.'),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('label')
                    ->label('Judul'),

                TextEntry::make('value')
                    ->label('Nilai'),

                TextEntry::make('description')
                    ->label('Keterangan')
                    ->placeholder('—')
                    ->columnSpanFull(),

                IconEntry::make('icon_key')
                    ->label('Ikon')
                    ->icon(
                        fn (?string $state) =>
                            IconLibrary::resolve($state)
                    )
                    ->color('primary'),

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
                TextColumn::make('label')
                    ->label('Judul')
                    ->searchable()
                    ->wrap(),

                TextColumn::make('value')
                    ->label('Nilai')
                    ->searchable(),

                TextColumn::make('description')
                    ->label('Keterangan')
                    ->placeholder('—')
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
                    ->tooltip('Lihat detail statistik')
                    ->color('primary')
                    ->extraAttributes([
                        'class' => 'fs-latest-action fs-latest-edit',
                    ])
                    ->modalHeading('Detail Statistik')
                    ->modalCancelActionLabel('Tutup'),

                EditAction::make()
                    ->label('Edit')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->iconButton()
                    ->tooltip('Edit statistik')
                    ->color('primary')
                    ->extraAttributes([
                        'class' => 'fs-latest-action fs-latest-edit',
                    ])
                    ->modalHeading('Edit Statistik')
                    ->modalSubmitActionLabel('Simpan perubahan')
                    ->modalCancelActionLabel('Batal')
                    ->successNotificationTitle(
                        'Statistik berhasil diperbarui'
                    ),

                DeleteAction::make()
                    ->label('Hapus')
                    ->icon(Heroicon::OutlinedTrash)
                    ->iconButton()
                    ->tooltip('Hapus statistik')
                    ->color('danger')
                    ->extraAttributes([
                        'class' => 'fs-latest-action fs-latest-delete',
                    ])
                    ->requiresConfirmation()
                    ->modalHeading('Hapus statistik?')
                    ->modalDescription(
                        'Yakin ingin menghapus statistik ini?'
                    )
                    ->modalSubmitActionLabel('Hapus')
                    ->modalCancelActionLabel('Batal')
                    ->successNotificationTitle(
                        'Statistik berhasil dihapus'
                    ),
            ])
            ->recordActionsColumnLabel('Aksi')
            ->searchPlaceholder('Cari statistik...')
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->emptyStateHeading('Belum ada statistik')
            ->emptyStateDescription(
                'Klik Tambah Statistik untuk membuat data pertama.'
            );
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageHomeStatistics::route('/'),
        ];
    }
}




