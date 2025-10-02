<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $table = 'people'; // porque la tabla es plural
    protected $fillable = [
        'name', // ajusta estos campos según tus columnas en "people"
        'document',
        'address',
        'phone',
    ];
}
