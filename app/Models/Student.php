<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['student_code', 'name', 'birth_date', 'class'];

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function prediction()
    {
        return $this->hasOne(Prediction::class);
    }
}
