<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'type',
        'title',
        'content',
        'video_link'
    ];
}
