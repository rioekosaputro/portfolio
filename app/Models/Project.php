<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Project extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tags' => 'array',
    ];

    public function imageUrl(): ?string
    {
        return $this->image
            ? Storage::disk(config('filesystems.content_disk'))->url($this->image)
            : null;
    }
}
