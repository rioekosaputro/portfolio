<?php

namespace App\Filament\Resources\Certificates\Pages;

use App\Filament\Resources\Certificates\CertificateResource;
use App\Models\Certificate;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCertificates extends ManageRecords
{
    protected static string $resource = CertificateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                // data baru ditaruh paling bawah
                ->mutateDataUsing(fn (array $data): array => $data + ['sort_order' => (int) Certificate::max('sort_order') + 1]),
        ];
    }
}
