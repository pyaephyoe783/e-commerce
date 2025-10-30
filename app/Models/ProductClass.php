<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductClass extends Model
{
    public function images()
    {
        return $this->morphMany(AttachmentFile::class, 'attachable');
    }
}
