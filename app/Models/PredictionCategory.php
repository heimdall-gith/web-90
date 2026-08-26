<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PredictionCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function predictions()
    {
        return $this->hasMany(Prediction::class, 'predicted_category_id');
    }

    public function predictionResults()
    {
        return $this->hasMany(PredictionResult::class, 'category_id');
    }
}
