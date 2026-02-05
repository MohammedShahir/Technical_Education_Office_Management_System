<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSession extends Model
{
    use HasFactory;

    protected $fillable = ['exam_id', 'session_name', 'start_date', 'end_date', 'location'];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
