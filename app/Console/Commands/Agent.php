<?php

namespace App\Console\Commands;

use App\Models\Machine;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class Agent extends Command
{
    protected $signature = 'agent';
    protected $description = 'Envoie CPU, RAM et disque au serveur';

    public function handle()
    {
        $machine = Machine::firstOrFail();

        while (true) {
            $cpu = (int) shell_exec('powershell -NoProfile -Command "[int](Get-CimInstance Win32_Processor | Measure-Object LoadPercentage -Average).Average"');
            $ram = (int) shell_exec('powershell -NoProfile -Command "$o = Get-CimInstance Win32_OperatingSystem; [int](100 - $o.FreePhysicalMemory * 100 / $o.TotalVisibleMemorySize)"');
            $disk = (int) round(100 - disk_free_space('C:') * 100 / disk_total_space('C:'));

            $response = Http::acceptJson()->post('http://127.0.0.1:8000/api/metrics', [
                'token' => $machine->token,
                'cpu' => $cpu,
                'ram' => $ram,
                'disk' => $disk,
            ]);

            $this->info("CPU $cpu% | RAM $ram% | Disque $disk% -> " . $response->status());

            sleep(10);
        }
    }
}