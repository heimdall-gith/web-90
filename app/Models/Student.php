<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['student_code', 'name', 'birth_date', 'class', 'questionnaire_completed', 'data_confirmed'];

    protected $casts = [
        'questionnaire_completed' => 'boolean',
        'data_confirmed' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($student) {
            if (empty($student->student_code)) {
                $student->student_code = self::generateStudentCode();
            }
        });
    }

    public static function generateStudentCode(): string
    {
        return DB::transaction(function () {
            $lastStudent = self::lockForUpdate()->orderBy('id', 'desc')->first();
            $nextNumber = $lastStudent ? ((int)str_replace('STD-', '', $lastStudent->student_code)) + 1 : 1;
            return 'STD-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        });
    }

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
