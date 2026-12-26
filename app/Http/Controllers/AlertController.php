<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index(Request $request)
    {
        $filtre = $request->query('filtre');

        $alerts = Alert::with('machine')
            ->when($filtre === 'actives', fn ($q) => $q->where('resolved', false))
            ->when($filtre === 'resolues', fn ($q) => $q->where('resolved', true))
            ->latest()
            ->take(50)
            ->get();

        return view('alerts.index', compact('alerts', 'filtre'));
    }

    public function resolve(Alert $alert)
    {
        $alert->update(['resolved' => true]);

        return back();
    }
}