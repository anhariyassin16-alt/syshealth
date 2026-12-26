<?php

namespace App\Http\Controllers;

use App\Models\Machine;

class PingController extends Controller
{
    public function __invoke(Machine $machine)
    {
        $output = (string) shell_exec('ping -n 1 -w 1000 ' . escapeshellarg($machine->ip_address));
        $ok = str_contains($output, 'TTL=') || str_contains($machine->ip_address, ':') && str_contains($output, 'ms');

        return back()->with('ping', $ok ? 'Machine joignable sur le réseau' : 'Machine injoignable');
    }
}