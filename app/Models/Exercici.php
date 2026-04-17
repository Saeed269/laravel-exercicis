<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercici extends Model
{
    protected $fillable = [
        'user_id',
        'muscul_id',
        'nom',
        'descripcio',
        'series',
        'repeticions',
    ];

    public function muscul()
    {
        return $this->belongsTo(Muscul::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}