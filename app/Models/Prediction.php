<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'predicted_category_id', 'model_id', 'confidence', 'input_grades', 'input_indicators'
    ];

    protected $casts = [
        'input_grades' => 'array',
        'input_indicators' => 'array',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function predictionCategory()
    {
        return $this->belongsTo(PredictionCategory::class, 'predicted_category_id');
    }

    public function model()
    {
        return $this->belongsTo(MlModel::class, 'model_id');
    }

    public function predictionResults()
    {
        return $this->hasMany(PredictionResult::class);
    }
}
