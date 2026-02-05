<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'institute_id'];

    public function institute()
    {
        return $this->belongsTo(Institute::class);
    }
}
