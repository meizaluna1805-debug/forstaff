<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\HrSolutions\HrSolutionResource;
use App\Models\HrSolution;
use App\Support\IconLibrary;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestContent extends TableWidget
{
    protected static ?int $sort = -5;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Konten Terbaru')
            ->extraAttributes([
                'class' => 'fs-latest-content',
            ])
            ->query(HrSolution::query())
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Judul Konten')
                    ->extraAttributes([
                        'class' => 'fs-latest-title',
                    ])
                    ->wrap(),

                TextColumn::make('content_type')
                    ->label('Jenis')
                    ->getStateUsing(fn (): string => 'Solusi HR')
                    ->badge()
                    ->color('primary')
                    ->extraAttributes([
                        'class' => 'fs-latest-kind',
                    ]),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y, H:i'),
            ])
            ->headerActions([
                Action::make('viewAll')
                    ->label('Lihat Semua')
                    ->icon(Heroicon::OutlinedArrowRight)
                    ->iconPosition(IconPosition::After)
                    ->color('primary')
                    ->url(HrSolutionResource::getUrl('index'))
                    ->link(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat')
                    ->icon(Heroicon::OutlinedEye)
                    ->iconButton()
                    ->tooltip('Lihat detail konten')
                    ->color('primary')
                    ->extraAttributes([
                        'class' => 'fs-latest-action',
                    ])
                    ->modalHeading('Detail Solusi HR')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Judul Konten'),

                        TextEntry::make('description')
                            ->label('Deskripsi')
                            ->formatStateUsing(
                                fn (?string $state): string =>
                                    strip_tags($state ?? '')
                            )
                            ->placeholder('Belum ada deskripsi'),

                        IconEntry::make('icon_key')
                            ->label('Ikon')
                            ->icon(
                                fn (?string $state) =>
                                    IconLibrary::resolve($state)
                            )
                            ->color('primary')
                            ->visible(
                                fn (HrSolution $record): bool =>
                                    blank($record->icon_path)
                            ),

                        ImageEntry::make('icon_path')
                            ->label('Ikon Unggahan')
                            ->disk('public')
                            ->imageSize(80)
                            ->visible(
                                fn (HrSolution $record): bool =>
                                    filled($record->icon_path)
                            ),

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

                        TextEntry::make('sort_order')
                            ->label('Urutan Tampil'),

                        TextEntry::make('updated_at')
                            ->label('Terakhir Diperbarui')
                            ->dateTime('d M Y, H:i'),
                    ]),

                Action::make('edit')
                    ->label('Edit')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->iconButton()
                    ->tooltip('Edit konten')
                    ->color('primary')
                    ->extraAttributes([
                        'class' => 'fs-latest-action fs-latest-edit',
                    ])
                    ->url(
                        fn (HrSolution $record): string =>
                            HrSolutionResource::getUrl(
                                'edit',
                                ['record' => $record]
                            )
                    ),

                DeleteAction::make()
                    ->label('Hapus')
                    ->icon(Heroicon::OutlinedTrash)
                    ->iconButton()
                    ->tooltip('Hapus konten')
                    ->color('danger')
                    ->extraAttributes([
                        'class' => 'fs-latest-action fs-latest-delete',
                    ])
                    ->requiresConfirmation(),
            ])
            ->recordActionsColumnLabel('Aksi')
            ->paginated([5])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('Belum ada konten')
            ->emptyStateDescription(
                'Konten HR Solutions akan ditampilkan di sini.'
            );
    }
}