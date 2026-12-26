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

    public function score(): ?int
    {
        $m = $this->metrics()->latest('id')->first();

        if (! $m) {
            return null;
        }

        $penalite = max(0, $m->cpu - 50) * 0.6
                  + max(0, $m->ram - 60) * 0.8
                  + max(0, $m->disk - 70);

        return (int) max(0, round(100 - $penalite));
    }
}