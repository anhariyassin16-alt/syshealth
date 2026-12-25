<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MachineController extends Controller
{
    public function index()
    {
        $machines = Machine::latest()->get();

        foreach ($machines as $machine) {
            $machine->last = $machine->metrics()->latest('id')->first();
            $machine->openAlerts = $machine->alerts()->where('resolved', false)->get();
            $machine->online = $machine->last && $machine->last->created_at->gt(now()->subSeconds(30));
        }

        $stats = [
            'total' => $machines->count(),
            'online' => $machines->where('online', true)->count(),
            'alerts' => $machines->sum(fn ($m) => $m->openAlerts->count()),
        ];

        return view('machines.index', compact('machines', 'stats'));
    }

    public function create()
    {
        return view('machines.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'ip_address' => 'required|ip',
            'os' => 'nullable|max:100',
        ]);
        $data['token'] = Str::random(40);
        Machine::create($data);

        return redirect()->route('machines.index');
    }

    public function show(Machine $machine)
    {
        $metrics = $machine->metrics()->latest('id')->take(30)->get()->reverse()->values();

        return view('machines.show', compact('machine', 'metrics'));
    }

    public function destroy(Machine $machine)
    {
        $machine->delete();

        return redirect()->route('machines.index');
    }
}