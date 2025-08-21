<?php

namespace App\Models;
 
use MongoDB\Laravel\Eloquent\Model;

 
class Anime extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'animes';
    protected $casts = ['_id' => 'string'];
    protected $fillable = [
        'serie',
        'anio',
        'descripcion',
        'imagen',
    ];
}