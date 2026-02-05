<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'institute_id',
        'specialty_id',
        'level_id',
        'title',
        'date',
        'academic_year',
        'certificate_type',
        'notes'
    ];

    public function institute()
    {
        return $this->belongsTo(Institute::class);
    }

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function components()
    {
        return $this->hasMany(ExamComponent::class);
    }

    public function sessions()
    {
        return $this->hasMany(ExamSession::class);
    }

    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class);
    }
}
