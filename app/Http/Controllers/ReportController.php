<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    public function __invoke(Machine $machine)
    {
        $metric = $machine->metrics()->latest('id')->first();
        $alerts = $machine->alerts()->latest()->take(15)->get();

        return Pdf::loadView('machines.report', compact('machine', 'metric', 'alerts'))
            ->download('rapport-' . Str::slug($machine->name) . '.pdf');
    }
}