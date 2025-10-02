<?php

namespace Modules\SENAAPICOLA\Entities;

use Illuminate\Database\Eloquent\Model;

class ProductionExit extends Model
{
    protected $table = 'production_exit';

    protected $fillable = [
        'date',
        'quantity',
        'product',
        'action',
        'destination_or_origin'
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
