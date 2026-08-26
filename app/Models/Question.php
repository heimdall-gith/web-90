<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'question', 'category', 'indicator', 'order'];

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
