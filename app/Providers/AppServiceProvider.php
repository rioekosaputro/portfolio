<?php

namespace App\Providers;

use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\ServiceProvider;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        /*
         * JANGAN panggil setVisibility() pada Supabase Storage: ACL tidak didukung,
         * dan permintaannya diperlakukan sebagai upload kosong (file jadi 0 byte).
         * Bawaan Filament memanggilnya setelah setiap upload, jadi cara simpannya
         * diganti di sini. File tetap bisa dibaca publik karena bucket-nya Public.
         */
        FileUpload::configureUsing(function (FileUpload $upload): void {
            $upload->saveUploadedFileUsing(
                fn (BaseFileUpload $component, TemporaryUploadedFile $file): ?string => $file->exists()
                    ? $file->storeAs(
                        $component->getDirectory(),
                        $component->getUploadedFileNameForStorage($file),
                        ['disk' => $component->getDiskName(), 'mimetype' => $file->getMimeType()],
                    )
                    : null,
            );
        });
    }
}
