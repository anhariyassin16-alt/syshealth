<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
    protected $fillable = ['name', 'ip_address', 'os', 'token'];

    public function metrics()
    {
        return $this->hasMany(Metric::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }
}