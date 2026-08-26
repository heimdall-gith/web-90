<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MlModel extends Model
{
    use HasFactory;

    protected $table = 'models';

    protected $fillable = [
        'name', 'algorithm', 'version', 'accuracy', 'precision', 'recall', 'f1_score', 'model_file', 'is_active'
    ];

    public function predictions()
    {
        return $this->hasMany(Prediction::class, 'model_id');
    }
}
