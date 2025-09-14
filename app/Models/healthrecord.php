<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthRecord extends Model
{
    use HasFactory;

    // Fillable fields
    protected $fillable = [
        'pet_id',
        'record_type',
        'title',
        'description',
        'date',
    ];

    // Relationship with Pet
    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }
}
