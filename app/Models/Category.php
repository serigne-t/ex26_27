<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
    ];

    //Relaciones entre tablas
    public function users()
    {
        return $this->hasMany(User::class);  // 1:N
    }
}
