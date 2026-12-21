<?php

namespace App\Filament\Resources\Features\Schemas;

use App\Support\IconLibrary;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class FeatureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns([
                'default' => 1,
                'lg' => 3,
            ])
            ->components([

                Group::make()
                    ->columnSpan([
                        'default' => 1,
                        'lg' => 2,
                    ])
                    ->schema([

                        Section::make('Feature Information')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([

                                TextInput::make('title')
                                    ->label('Title')
                                    ->required()
                                    ->maxLength(150)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(
                                        function (
                                            Get $get,
                                            Set $set,
                                            ?string $state,
                                            string $operation
                                        ): void {
                                            if (
                                                $operation === 'create'
                                                && blank($get('slug'))
                                            ) {
                                                $set(
                                                    'slug',
                                                    Str::slug($state ?? '')
                                                );
                                            }
                                        }
                                    ),

                                TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                                    ->helperText(
                                        'Unique identity used on the website.'
                                    ),

                                Textarea::make('description')
                                    ->label('Description')
                                    ->required()
                                    ->rows(4)
                                    ->maxLength(5000),

                            ]),

                        Section::make('Feature Screenshot')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([

                                FileUpload::make('image_path')
                                    ->label('Screenshot')
                                    ->image()
                                    ->acceptedFileTypes([
                                        'image/png',
                                        'image/jpeg',
                                        'image/webp',
                                    ])
                                    ->disk('public')
                                    ->directory('features/screenshots')
                                    ->visibility('public')
                                    ->maxSize(5120)
                                    ->imagePreviewHeight('250')
                                    ->required()
                                    ->helperText(
                                        'PNG, JPG or WEBP, maximum 5 MB.'
                                    ),

                            ]),

                        Section::make('Feature Points')
                            ->icon(Heroicon::OutlinedListBullet)
                            ->schema([

                                Repeater::make('points')
                                    ->label('Feature Points')
                                    ->simple(
                                        TextInput::make('point')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('Enter feature point')
                                    )
                                    ->defaultItems(1)
                                    ->minItems(1)
                                    ->maxItems(20)
                                    ->reorderable()
                                    ->addActionLabel('Add Point')
                                    ->columnSpanFull(),

                            ]),

                    ]),

                Group::make()
                    ->columnSpan([
                        'default' => 1,
                        'lg' => 1,
                    ])
                    ->schema([

                        Section::make('Display Settings')
                            ->icon(Heroicon::OutlinedCog6Tooth)
                            ->schema([

                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true)
                                    ->helperText(
                                        'Display this feature on the website.'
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

                        Section::make('Feature Icon')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([

                                Select::make('icon_key')
                                    ->label('Choose Icon')
                                    ->options(IconLibrary::options())
                                    ->searchable()
                                    ->default('users')
                                    ->required(),

                                FileUpload::make('icon_path')
                                    ->label('Upload Custom Icon')
                                    ->image()
                                    ->acceptedFileTypes([
                                        'image/png',
                                        'image/webp',
                                    ])
                                    ->disk('public')
                                    ->directory('features/icons')
                                    ->visibility('public')
                                    ->maxSize(2048)
                                    ->imagePreviewHeight('120')
                                    ->helperText(
                                        'Optional. Custom icon takes priority.'
                                    ),

                            ]),

                    ]),

            ]);
    }
}