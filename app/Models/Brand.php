<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    public function logo()
    {
        return $this->morphMany(AttachmentFile::class, 'attachable');
    }
}
