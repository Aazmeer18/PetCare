<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pet; // Pet model import

class Document extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = [
        'pet_id',
        'category',
        'description',
        'file_path',
        'name',    // added
        'type',    // added
    ];

    // Table name (optional, agar table ka naam default Laravel naming follow karta ho)
    protected $table = 'documents';

    // Relationship: document belongs to a pet
    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id');
    }
}
