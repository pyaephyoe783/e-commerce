<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function catIcon()
    {
        return $this->morphMany(AttachmentFile::class, 'attachable');
    }

}
