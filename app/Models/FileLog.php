<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileLog extends Model
{
    protected $fillable = [
        'file_item_id',
        'action',
        'description',
    ];

    public function file()
    {
        return $this->belongsTo(FileItem::class, 'file_item_id');
    }
}