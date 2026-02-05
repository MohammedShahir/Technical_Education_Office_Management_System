<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'national_id',
        'email',
        'phone',
        'institute_id',
        'level_id',
        'specialty_id',
    ];

    public function institute()
    {
        return $this->belongsTo('App\\Models\\Institute');
    }

    public function level()
    {
        return $this->belongsTo('App\\Models\\Level');
    }

    public function specialty()
    {
        return $this->belongsTo('App\\Models\\Specialty');
    }
}
