<?php

namespace App\Filament\Resources\HrSolutions\Tables;

use App\Models\HrSolution;
use App\Support\IconLibrary;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class HrSolutionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('visual')
                    ->label('Icon')
                    ->getStateUsing(
                        function (HrSolution $record): HtmlString {
                            $imageUrl = IconLibrary::imageUrl(
                                $record->icon_path
                            );

                            $content = $imageUrl
                                ? '<img src="' . e($imageUrl) . '" alt="" />'
                                : IconLibrary::svg($record->icon_key);

                            return new HtmlString(
                                '<span class="fs-table-icon" aria-hidden="true">'
                                . $content
                                . '</span>'
                            );
                        }
                    )
                    ->html(),

                TextColumn::make('name')
                    ->label('Title')
                    ->description(
                        fn (HrSolution $record): string => Str::limit(
                            strip_tags($record->description ?? ''),
                            90
                        )
                    )
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('sort_order')
                    ->label('Display Order')
                    ->sortable(),

                TextColumn::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn (bool $state): string => $state
                            ? 'Active'
                            : 'Inactive'
                    )
                    ->color(
                        fn (bool $state): string => $state
                            ? 'success'
                            : 'gray'
                    ),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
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
                    ->modalHeading('HR Solution Details')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Title'),

                        TextEntry::make('description')
                            ->label('Description')
                            ->formatStateUsing(
                                fn (?string $state): string => strip_tags(
                                    $state ?? ''
                                )
                            )
                            ->placeholder('No description'),

                        IconEntry::make('icon_key')
                            ->label('Icon')
                            ->icon(
                                fn (?string $state) => IconLibrary::resolve(
                                    $state
                                )
                            )
                            ->color('primary')
                            ->visible(
                                fn (HrSolution $record): bool => blank(
                                    $record->icon_path
                                )
                            ),

                        ImageEntry::make('icon_path')
                            ->label('Custom Icon')
                            ->disk('public')
                            ->imageSize(80)
                            ->visible(
                                fn (HrSolution $record): bool => filled(
                                    $record->icon_path
                                )
                            ),

                        TextEntry::make('is_active')
                            ->label('Status')
                            ->formatStateUsing(
                                fn (bool $state): string => $state
                                    ? 'Active'
                                    : 'Inactive'
                            ),

                        TextEntry::make('sort_order')
                            ->label('Display Order'),

                        TextEntry::make('updated_at')
                            ->label('Last Updated')
                            ->dateTime('d M Y, H:i'),
                    ]),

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
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->emptyStateHeading('No HR Solutions')
            ->emptyStateDescription(
                'Create your first solution card to start managing this section.'
            );
    }
}