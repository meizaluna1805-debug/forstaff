<?php

namespace App\Filament\Resources\Features\Tables;

use App\Models\Feature;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class FeaturesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('image_path')
                    ->label('Preview')
                    ->disk('public')
                    ->width(100)
                    ->height(60),

                TextColumn::make('title')
                    ->label('Title')
                    ->description(
                        fn (Feature $record): string =>
                            Str::limit($record->description, 90)
                    )
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('sort_order')
                    ->label('Display Order')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                TextColumn::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn (bool $state): string =>
                            $state ? 'Active' : 'Inactive'
                    )
                    ->color(
                        fn (bool $state): string =>
                            $state ? 'success' : 'gray'
                    ),

            ])

            ->filters([

                TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('All statuses')
                    ->trueLabel('Active')
                    ->falseLabel('Inactive'),

            ])

            ->recordActions([

                ViewAction::make()
                    ->label('View')
                    ->icon(Heroicon::OutlinedEye)
                    ->iconButton()
                    ->tooltip('View')
                    ->color('primary')
                    ->modalHeading('Feature Details'),

                EditAction::make()
                    ->label('Edit')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->iconButton()
                    ->tooltip('Edit / Update')
                    ->color('primary'),

                DeleteAction::make()
                    ->label('Delete')
                    ->icon(Heroicon::OutlinedTrash)
                    ->iconButton()
                    ->tooltip('Delete')
                    ->color('danger')
                    ->requiresConfirmation(),

            ])

            ->recordActionsColumnLabel('Actions')
            ->recordUrl(null)
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->emptyStateHeading('No Features')
            ->emptyStateDescription(
                'Create your first feature to start managing this section.'
            );
    }
}