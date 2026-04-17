<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Muscul extends Model
{
    protected $fillable = ['nom'];

    public function exercicis()
    {
        return $this->hasMany(Exercici::class);
    }
}