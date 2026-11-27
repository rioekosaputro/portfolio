<?php

namespace App\Filament\Resources\Skills\Pages;

use App\Filament\Resources\Skills\SkillResource;
use App\Models\Skill;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageSkills extends ManageRecords
{
    protected static string $resource = SkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                // data baru ditaruh paling bawah
                ->mutateDataUsing(fn (array $data): array => $data + ['sort_order' => (int) Skill::max('sort_order') + 1]),
        ];
    }
}
