<?php

namespace Modules\SENAAPICOLA\Entities;

use Illuminate\Database\Eloquent\Model;

class ProductionMonitoring extends Model
{
    protected $table = 'production_monitoring';

    protected $fillable = [
        'date',
        'apiary_id',
        'quantity',
        'product',
        'action',
        'destination_or_origin'
    ];

    public function apiary()
    {
        return $this->belongsTo(Apiary::class);
    }
}
