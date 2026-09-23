<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingDataset extends Model
{
    use HasFactory;

    protected $fillable = [
        'prediction_category_id',
        'bahasa_indonesia',
        'bahasa_inggris',
        'biologi',
        'ekonomi',
        'fisika',
        'geografi',
        'kimia',
        'matematika',
        'pkn',
        'sejarah',
        'sosiologi',
        'interest_features',
        'talent_features',
        'interest_total',
        'interest_average',
        'talent_total',
        'talent_average',
        'source',
        'status',
        'notes',
    ];

    protected $casts = [
        'bahasa_indonesia' => 'decimal:2',
        'bahasa_inggris'   => 'decimal:2',
        'biologi'          => 'decimal:2',
        'ekonomi'          => 'decimal:2',
        'fisika'           => 'decimal:2',
        'geografi'         => 'decimal:2',
        'kimia'            => 'decimal:2',
        'matematika'       => 'decimal:2',
        'pkn'              => 'decimal:2',
        'sejarah'          => 'decimal:2',
        'sosiologi'        => 'decimal:2',
        'interest_features' => 'array',
        'talent_features'   => 'array',
        'interest_total'   => 'decimal:2',
        'interest_average' => 'decimal:2',
        'talent_total'     => 'decimal:2',
        'talent_average'   => 'decimal:2',
    ];

    public function predictionCategory()
    {
        return $this->belongsTo(PredictionCategory::class);
    }

    public function isReady(): bool
    {
        $grades = [
            'bahasa_indonesia', 'bahasa_inggris', 'biologi', 'ekonomi',
            'fisika', 'geografi', 'kimia', 'matematika', 'pkn', 'sejarah', 'sosiologi',
        ];
        foreach ($grades as $g) {
            if ($this->{$g} === null) return false;
        }
        return $this->interest_total !== null
            && $this->interest_average !== null
            && $this->talent_total !== null
            && $this->talent_average !== null
            && $this->prediction_category_id !== null;
    }

    const STATUSES = ['draft', 'validated', 'ready'];
    const SOURCES  = ['historical_school', 'external_dataset', 'manual_entry'];
}
