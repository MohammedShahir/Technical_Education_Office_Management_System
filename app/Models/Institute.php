<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Institute extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'notes', 'type'];

    public function specialties()
    {
        return $this->hasMany(Specialty::class);
    }
}
