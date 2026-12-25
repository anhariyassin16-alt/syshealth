<?php

namespace App\Http\Controllers;

use App\Models\Alert;

class AlertController extends Controller
{
    public function resolve(Alert $alert)
    {
        $alert->update(['resolved' => true]);

        return back();
    }
}