<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use App\Models\AttachmentFile;

class FileHelper
{
    /**
     * Upload one file and attach to model
     */
    public static function upload($file, $model, $folder = 'uploads')
    {
        if (!$file || !$model) {
            return null;
        }

        $type = strtolower(class_basename($model)); // e.g. product, user
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs("public/{$folder}/{$type}/{$model->id}", $filename);

        return $model->attachments()->create([
            'filename' => $filename,
            'path' => $path,
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);
    }

    /**
     * Upload multiple files at once
     */
    public static function uploadMultiple($files, $model, $folder = 'uploads')
    {
        $attachments = [];
        foreach ($files as $file) {
            $attachments[] = self::upload($file, $model, $folder);
        }
        return $attachments;
    }

    /**
     * Delete a file record and remove from storage
     */
    public static function delete(AttachmentFile $attachment)
    {
        Storage::delete($attachment->path);
        return $attachment->delete();
    }
}
