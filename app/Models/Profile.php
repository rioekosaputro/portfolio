<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Konten utama website. Hanya ada satu baris di tabel ini.
 */
class Profile extends Model
{
    protected $guarded = [];

    protected $casts = [
        'stats' => 'array',
        'soft_skills' => 'array',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? new static(['first_name' => config('app.name')]);
    }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function photoUrl(): ?string
    {
        return $this->photo
            ? Storage::disk(config('filesystems.content_disk'))->url($this->photo)
            : null;
    }
}
