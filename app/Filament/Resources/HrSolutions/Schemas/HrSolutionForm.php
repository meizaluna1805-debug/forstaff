<?php

namespace App\Filament\Resources\HrSolutions\Schemas;

use App\Models\HrSolution;
use App\Support\IconLibrary;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\Rule;

class HrSolutionForm
{
    public static function normalizeIconData(array $data): array
    {
        unset($data['icon_source'], $data['icon_search']);

        if (filled($data['icon_path'] ?? null)) {
            $data['icon_key'] = null;
        } else {
            $data['icon_path'] = null;
        }

        return $data;
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns([
                'default' => 1,
                'lg' => 3,
            ])
            ->components([
                Group::make()
                    ->columns(1)
                    ->columnSpan([
                        'default' => 1,
                        'lg' => 2,
                    ])
                    ->schema([
                        Section::make('Solution Information')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->columns(1)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Title')
                                    ->placeholder('e.g. Penilaian Kinerja')
                                    ->required()
                                    ->maxLength(100)
                                    ->live(debounce: 400),
                            ]),

                        Section::make('Description')
                            ->icon(Heroicon::OutlinedBars3BottomLeft)
                            ->columns(1)
                            ->schema([
                                Textarea::make('description')
                                    ->label('Description')
                                    ->hiddenLabel()
                                    ->placeholder('Write a short description...')
                                    ->rows(3)
                                    ->maxLength(5000)
                                    ->afterStateHydrated(
                                        function (
                                            Textarea $component,
                                            ?string $state
                                        ): void {
                                            if (
                                                $state !== null
                                                && $state !== strip_tags($state)
                                            ) {
                                                $component->state(
                                                    html_entity_decode(
                                                        strip_tags($state),
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    )
                                                );
                                            }
                                        }
                                    )
                                    ->helperText(
                                        'Optional. Add a short description.'
                                    ),
                            ]),

                        Section::make('Solution Icon')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->columns(1)
                            ->schema([
                                ToggleButtons::make('icon_source')
                                    ->label('Icon source')
                                    ->hiddenLabel()
                                    ->options([
                                        'library' => 'Choose Icon',
                                        'upload' => 'Upload Custom Icon',
                                    ])
                                    ->columns(2)
                                    ->default('library')
                                    ->required()
                                    ->rule(
                                        Rule::in(['library', 'upload'])
                                    )
                                    ->live()
                                    ->dehydrated(false)
                                    ->extraAttributes([
                                        'class' => 'fs-icon-source',
                                    ])
                                    ->afterStateHydrated(
                                        function (
                                            ToggleButtons $component,
                                            ?HrSolution $record
                                        ): void {
                                            $component->state(
                                                filled($record?->icon_path)
                                                    ? 'upload'
                                                    : 'library'
                                            );
                                        }
                                    )
                                    ->afterStateUpdated(
                                        function (
                                            string $state,
                                            Set $set
                                        ): void {
                                            $set('icon_search', '');

                                            if ($state === 'library') {
                                                $set('icon_path', null);
                                                $set('icon_key', 'users');
                                            } else {
                                                $set('icon_key', null);
                                            }
                                        }
                                    ),

                                TextInput::make('icon_search')
                                    ->label('Search icons')
                                    ->hiddenLabel()
                                    ->placeholder('Search icons...')
                                    ->prefixIcon(
                                        Heroicon::OutlinedMagnifyingGlass
                                    )
                                    ->maxLength(100)
                                    ->live(debounce: 350)
                                    ->dehydrated(false)
                                    ->visible(
                                        fn (Get $get): bool =>
                                            $get('icon_source') === 'library'
                                    ),

                                ToggleButtons::make('icon_key')
                                    ->label('Icon')
                                    ->hiddenLabel()
                                    ->options(
                                        fn (Get $get): array =>
                                            IconLibrary::visibleOptions(
                                                $get('icon_search'),
                                                $get('icon_key'),
                                            )
                                    )
                                    ->icons(IconLibrary::icons())
                                    ->columns([
                                        'default' => 3,
                                        'md' => 4,
                                        'xl' => 6,
                                    ])
                                    ->default('users')
                                    ->required(
                                        fn (Get $get): bool =>
                                            $get('icon_source') === 'library'
                                    )
                                    ->rule(
                                        Rule::in(
                                            array_keys(IconLibrary::icons())
                                        )
                                    )
                                    ->live()
                                    ->dehydratedWhenHidden()
                                    ->visible(
                                        fn (Get $get): bool =>
                                            $get('icon_source') === 'library'
                                    )
                                    ->extraAttributes([
                                        'class' => 'fs-icon-picker',
                                    ])
                                    ->helperText(
                                        'Choose an icon. Search the collection for more options.'
                                    ),

                                FileUpload::make('icon_path')
                                    ->label('Custom icon')
                                    ->hiddenLabel()
                                    ->image()
                                    ->acceptedFileTypes([
                                        'image/png',
                                        'image/webp',
                                    ])
                                    ->disk('public')
                                    ->directory('hr-solutions')
                                    ->visibility('public')
                                    ->maxSize(2048)
                                    ->imagePreviewHeight('160')
                                    ->live()
                                    ->required(
                                        fn (Get $get): bool =>
                                            $get('icon_source') === 'upload'
                                    )
                                    ->dehydratedWhenHidden()
                                    ->visible(
                                        fn (Get $get): bool =>
                                            $get('icon_source') === 'upload'
                                    )
                                    ->extraAttributes([
                                        'class' => 'fs-image-upload',
                                    ])
                                    ->placeholder(
                                        '<span class="fs-upload-symbol" aria-hidden="true">'
                                        . svg('heroicon-o-cloud-arrow-up')->toHtml()
                                        . '</span>'
                                        . '<span class="fs-upload-title">'
                                        . 'Drag &amp; drop your icon here'
                                        . '</span>'
                                        . '<span>or '
                                        . '<span class="filepond--label-action" tabindex="0" role="button">'
                                        . 'click to browse'
                                        . '</span></span>'
                                        . '<span class="fs-upload-formats">'
                                        . 'PNG or WEBP, maximum 2 MB'
                                        . '</span>'
                                    )
                                    ->helperText(
                                        'A square icon with a transparent background works best.'
                                    ),
                            ]),
                    ]),

                Group::make()
                    ->columns(1)
                    ->columnSpan([
                        'default' => 1,
                        'lg' => 1,
                    ])
                    ->schema([
                        Section::make('Display Settings')
                            ->icon(Heroicon::OutlinedCog6Tooth)
                            ->columns(1)
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->inline(false)
                                    ->default(true)
                                    ->helperText(
                                        'Display this solution on the Home page.'
                                    ),

                                TextInput::make('sort_order')
                                    ->label('Display Order')
                                    ->integer()
                                    ->minValue(0)
                                    ->maxValue(4294967295)
                                    ->default(0)
                                    ->required()
                                    ->helperText(
                                        'Lower numbers appear first.'
                                    ),
                            ]),

                        Section::make('Card Preview')
                            ->icon(Heroicon::OutlinedEye)
                            ->columns(1)
                            ->schema([
                                View::make(
                                    'filament.home.hr-solutions.card-preview'
                                ),
                            ]),
                    ]),
            ]);
    }
}