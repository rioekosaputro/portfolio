<?php

namespace App\Filament\Resources\Projects;

use App\Filament\Resources\Projects\Pages\ManageProjects;
use App\Models\Project;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Proyek';

    protected static ?string $modelLabel = 'proyek';

    protected static ?string $pluralModelLabel = 'Proyek';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('name')->label('Nama proyek')->required()->maxLength(255),
                TextInput::make('label')->label('Label tahun / jenis')->placeholder('2025 · RISET')->maxLength(255),
                Textarea::make('description')->label('Deskripsi')->rows(4),
                FileUpload::make('image')
                    ->label('Gambar')
                    ->image()
                    ->disk(config('filesystems.content_disk'))
                    ->directory('projects')
                    ->visibility('public')
                    ->maxSize(4096)
                    ->helperText('Rasio ideal 16:10. Maksimal 4 MB.'),
                TagsInput::make('tags')->label('Teknologi')->placeholder('Ketik lalu Enter')->reorderable(),
                TextInput::make('badge')->label('Lencana (opsional)')->placeholder('★ TERAKREDITASI SINTA 4')->maxLength(255),
                TextInput::make('url')->label('Link proyek (opsional)')->url()->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Gambar')->disk(config('filesystems.content_disk'))->visibility('public'),
                TextColumn::make('name')->label('Nama proyek')->searchable(),
                TextColumn::make('label')->label('Label'),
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
            'index' => ManageProjects::route('/'),
        ];
    }
}
