<?php

namespace App\Filament\Resources\HrSolutions;

use App\Filament\Resources\HrSolutions\Pages\CreateHrSolution;
use App\Filament\Resources\HrSolutions\Pages\EditHrSolution;
use App\Filament\Resources\HrSolutions\Pages\ListHrSolutions;
use App\Filament\Resources\HrSolutions\Schemas\HrSolutionForm;
use App\Filament\Resources\HrSolutions\Tables\HrSolutionsTable;
use App\Models\HrSolution;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class HrSolutionResource extends Resource
{
    protected static ?string $model = HrSolution::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Home';

    protected static ?string $navigationLabel = 'HR Solutions';

    protected static ?string $modelLabel = 'HR Solution';

    protected static ?string $pluralModelLabel = 'HR Solutions';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return HrSolutionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HrSolutionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHrSolutions::route('/'),
            'create' => CreateHrSolution::route('/create'),
            'edit' => EditHrSolution::route('/{record}/edit'),
        ];
    }
}