<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AttachmentFile extends Model
{
    protected $fillable = [
        'filename', 'path', 'mime', 'size',
    ];

    public function attachable()
    {
        return $this->morphTo();
    }

    public function url()
    {
        return Storage::url($this->path);
    }
}
