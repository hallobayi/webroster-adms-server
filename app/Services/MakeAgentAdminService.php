<?php

namespace App\Services;

use App\Models\Agente;
use App\Models\Device;
use Illuminate\Support\Facades\Log;

/**
 * Grant or revoke device administrator rights for an agent.
 *
 * Two halves that must stay together: the stored is_device_admin flag (so later
 * roster pushes keep the privilege instead of writing Pri=0 again) and the
 * USERINFO command on every terminal of the agent's office (so the change
 * actually reaches the device).
 *
 * The flag is written first on purpose. If a terminal is offline its command
 * waits in the queue, and a populate() that runs in the meantime still sends
 * the right Pri — whereas writing the flag afterwards would leave that window
 * open.
 *
 * @author XMindware
 */
class MakeAgentAdminService
{
    /**
     * @return array{devices: int, commands: int}
     */
    public function forAgent(Agente $agente, bool $admin = true): array
    {
        $agente->forceFill(['is_device_admin' => $admin])->save();

        $devices = Device::where('idempresa', $agente->idempresa)
            ->where('idoficina', $agente->idoficina)
            ->get();

        $commands = 0;

        foreach ($devices as $device) {
            $commands += $device->makeAdmin($agente, $admin);
        }

        Log::info('MakeAgentAdminService: privilege queued', [
            'idempresa' => $agente->idempresa,
            'idoficina' => $agente->idoficina,
            'idagente' => $agente->idagente,
            'admin' => $admin,
            'devices' => $devices->count(),
            'commands' => $commands,
        ]);

        return ['devices' => $devices->count(), 'commands' => $commands];
    }
}
