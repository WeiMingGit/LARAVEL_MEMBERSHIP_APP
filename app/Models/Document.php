<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'file_path',
        'mime_type',
        'file_size',
        'documentable_id',
        'documentable_type',
    ];

    // Relationships
    public function documentable()
    {
        return $this->morphTo();
    }
}
