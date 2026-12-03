<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\HrSolutions\HrSolutionResource;
use App\Models\HrSolution;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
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