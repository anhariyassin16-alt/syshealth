<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Metric extends Model
{
    protected $fillable = ['machine_id', 'cpu', 'ram', 'disk', 'processes', 'apps'];

    protected $casts = ['processes' => 'array', 'apps' => 'array'];

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }
}