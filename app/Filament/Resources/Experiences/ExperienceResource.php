<?php

namespace App\Filament\Resources\Experiences;

use App\Filament\Resources\Experiences\Pages\ManageExperiences;
use App\Models\Experience;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExperienceResource extends Resource
{
    protected static ?string $model = Experience::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $navigationLabel = 'Pengalaman';

    protected static ?string $modelLabel = 'pengalaman';

    protected static ?string $pluralModelLabel = 'Pengalaman';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'role';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('role')->label('Posisi')->required()->maxLength(255),
                TextInput::make('organization')->label('Perusahaan / Instansi')->required()->maxLength(255),
                TextInput::make('period')->label('Periode')->placeholder('MEI 2026 — SEKARANG')->required()->maxLength(255),
                Repeater::make('highlights')
                    ->label('Poin pekerjaan')
                    ->simple(Textarea::make('highlight')->rows(2)->required())
                    ->addActionLabel('Tambah poin'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('role')->label('Posisi')->searchable(),
                TextColumn::make('organization')->label('Perusahaan')->wrap(),
                TextColumn::make('period')->label('Periode'),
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
            'index' => ManageExperiences::route('/'),
        ];
    }
}
