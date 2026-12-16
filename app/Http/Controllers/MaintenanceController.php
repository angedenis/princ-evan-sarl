<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class MaintenanceController extends Controller
{
    /**
     * Run maintenance actions: clear caches/routes/views and kill MySQL processes.
     */
    public function run(Request $request)
    {
        $results = [];

        // Run required Artisan maintenance commands
        foreach (['cache:clear', 'route:clear', 'view:clear', 'config:clear', 'optimize:clear'] as $command) {
            try {
                Artisan::call($command);
                $results[] = "Artisan {$command}: OK";
            } catch (\Throwable $e) {
                $results[] = "Artisan {$command}: ERROR — " . $e->getMessage();
            }
        }

        // Kill MySQL processes (best-effort)
        $killedCount = 0;
        $killErrors = [];
        try {
            $currentConnectionId = null;
            try {
                $row = DB::select('SELECT CONNECTION_ID() AS id');
                if (!empty($row)) {
                    $currentConnectionId = (int)($row[0]->id ?? $row[0]->ID ?? $row[0]->Id ?? 0);
                }
            } catch (\Throwable $e) {
                // ignore
            }

            $processes = DB::select('SHOW FULL PROCESSLIST');
            foreach ($processes as $process) {
                // Normalize fields (driver-dependent casing)
                $id = $process->Id ?? $process->ID ?? $process->id ?? null;
                $user = $process->User ?? $process->user ?? null;
                $command = $process->Command ?? $process->command ?? null;
                $info = $process->Info ?? $process->info ?? null;

                if ($id === null) {
                    continue;
                }

                $id = (int) $id;

                // Skip current connection, system user, and harmless sleepers
                if ($currentConnectionId && $id === $currentConnectionId) {
                    continue;
                }
                if ($user === 'system user') {
                    continue;
                }
                if ($command === 'Sleep' && $info === null) {
                    continue;
                }

                try {
                    DB::statement("KILL {$id}");
                    $killedCount++;
                } catch (\Throwable $e) {
                    $killErrors[] = "KILL {$id} failed: " . $e->getMessage();
                }
            }

            $results[] = "MySQL processlist: killed {$killedCount}";
            if (!empty($killErrors)) {
                $results[] = 'Errors: ' . implode(' | ', $killErrors);
            }
        } catch (\Throwable $e) {
            $results[] = 'Processlist error: ' . $e->getMessage();
        }

        // If AJAX, return JSON payload for SweetAlert/Toast
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'killed' => $killedCount,
                'results' => $results,
            ]);
        }

        $page_data = [];
        $page_data['bandeau'] = "Résultat maintenance";
        $page_data['results'] = $results;
        $page_data['killed'] = $killedCount;

        return view('maintenance.result', $page_data);
    }
}


