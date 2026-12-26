<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Metric extends Model
{
    protected $fillable = ['machine_id', 'cpu', 'ram', 'disk', 'processes'];

    protected $casts = ['processes' => 'array'];

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }
}