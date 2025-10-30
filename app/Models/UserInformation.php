<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserInformation extends Model
{
    public function profileImage()
    {
        return $this->morphMany(AttachmentFile::class, 'attachable');
    }
}
