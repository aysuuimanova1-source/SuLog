<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileItem extends Model
{
    protected $fillable = [
        'folder_id',
        'title',
        'original_name',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'tags',
        'version',
        'access_type',
        'share_token',
        'is_shared',
    ];

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function logs()
    {
        return $this->hasMany(FileLog::class);
    }
}