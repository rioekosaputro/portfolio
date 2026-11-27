<?php

namespace App\Filament\Resources\Educations;

use App\Filament\Resources\Educations\Pages\ManageEducations;
use App\Models\Education;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EducationResource extends Resource
{
    protected static ?string $model = Education::class;

    protected static ?string $slug = 'educations';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'Pendidikan';

    protected static ?string $modelLabel = 'pendidikan';

    protected static ?string $pluralModelLabel = 'Pendidikan';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'institution';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('institution')->label('Institusi')->required()->maxLength(255),
                TextInput::make('period')->label('Periode & lokasi')->maxLength(255),
                TextInput::make('gpa')->label('IPK / nilai')->maxLength(20),
                TextInput::make('gpa_scale')->label('Skala nilai')->placeholder('4.00')->maxLength(20),
                RichEditor::make('description')
                    ->label('Deskripsi')
                    ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList', 'undo', 'redo']),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('institution')->label('Institusi')->searchable(),
                TextColumn::make('period')->label('Periode'),
                TextColumn::make('gpa')->label('IPK'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageEducations::route('/'),
        ];
    }
}
