<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use Illuminate\Http\Request;

class MetricController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'token' => 'required',
            'cpu' => 'required|numeric|between:0,100',
            'ram' => 'required|numeric|between:0,100',
            'disk' => 'required|numeric|between:0,100',
            'processes' => 'nullable|array|max:5',
            'processes.*.name' => 'required|string|max:100',
            'processes.*.ram' => 'required|integer|min:0',
        ]);

        $machine = Machine::where('token', $data['token'])->firstOrFail();
        $machine->metrics()->create($data);

        $rules = [
            'cpu' => [90, 'Fermez les processus qui consomment beaucoup.'],
            'ram' => [85, 'Fermez les applications inutiles ou ajoutez de la RAM.'],
            'disk' => [90, 'Supprimez les fichiers temporaires et inutiles.'],
        ];

        foreach ($rules as $type => [$seuil, $diagnostic]) {
            if ($data[$type] > $seuil) {
                $machine->alerts()->firstOrCreate(
                    ['type' => $type, 'resolved' => false],
                    [
                        'message' => strtoupper($type) . ' élevé : ' . $data[$type] . '%',
                        'diagnostic' => $diagnostic,
                    ]
                );
            }
        }

        return response()->json(['status' => 'ok']);
    }
}