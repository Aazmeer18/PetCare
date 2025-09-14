<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\HealthRecord;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id','name','species','breed','age','gender','medical_history'
    ];

    public function owner(){
        return $this->belongsTo(User::class,'owner_id');
    }

    public function healthRecords(){
        return $this->hasMany(HealthRecord::class);
    }
        public function appointments()
    {
        return $this->hasMany(Appointment::class, 'pet_id');
    }
}
