<?php

namespace Modules\SENAAPICOLA\Entities;

use Illuminate\Database\Eloquent\Model;

class Hive extends Model
{
    protected $table = 'hives';
    protected $fillable = ['name', 'apiary_id'];

    public function apiary()
    {
        return $this->belongsTo(Apiary::class);
    }
}
