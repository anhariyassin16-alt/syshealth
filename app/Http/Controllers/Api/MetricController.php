<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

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
            'apps' => 'nullable|array|max:20',
            'apps.*' => 'string|max:100',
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
                $machine->alerts()->updateOrCreate(
                    ['type' => $type, 'resolved' => false],
                    [
                        'message' => strtoupper($type) . ' élevé : ' . $data[$type] . '%',
                        'diagnostic' => $diagnostic,
                    ]
                );
            }
        }

        $score = $machine->score();

        // Un seul email toutes les 30 minutes par machine
        if ($score <= 30 && Cache::add('mail-score-' . $machine->id, true, now()->addMinutes(30))) {
            rescue(fn () => Mail::raw(
                "Attention : {$machine->name} ({$machine->ip_address}) a un score de santé de {$score}/100.",
                fn ($message) => $message->to(User::pluck('email')->all())->subject('SysHealth : état critique')
            ));
        }

        return response()->json(['status' => 'ok']);
    }
}