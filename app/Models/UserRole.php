<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    protected $table = 'user_roles';

    protected $guarded = [];

    protected $casts = [
        'permissions' => 'array',
    ];

    public $timestamps = true;

    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }
}
