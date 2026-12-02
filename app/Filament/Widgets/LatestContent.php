<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\HrSolutions\HrSolutionResource;
use App\Models\HrSolution;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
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
            ->query(HrSolution::query())
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Judul Konten')
                    ->wrap(),

                TextColumn::make('content_type')
                    ->label('Jenis')
                    ->getStateUsing(fn (): string => 'Solusi HR')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y, H:i'),
            ])
            ->headerActions([
                Action::make('viewAll')
                    ->label('Lihat Semua')
                    ->url(HrSolutionResource::getUrl('index'))
                    ->link(),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label('Edit')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->iconButton()
                    ->tooltip('Edit konten')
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