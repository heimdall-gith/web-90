<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PredictionResult extends Model
{
    use HasFactory;

    protected $fillable = ['prediction_id', 'category_id', 'confidence', 'rank'];

    public function prediction()
    {
        return $this->belongsTo(Prediction::class);
    }

    public function predictionCategory()
    {
        return $this->belongsTo(PredictionCategory::class, 'category_id');
    }
}
