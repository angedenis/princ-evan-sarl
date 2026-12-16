<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UpdateLastSeen
{
    /**
     * Update authenticated user's last_seen timestamp on each request.
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()) {
            try {
                $user = $request->user();
                // update user last_seen
                if (method_exists($user, 'forceFill')) {
                    $user->forceFill(['last_seen' => now()])->save();
                }

                // also update presta.last_seen when user is associated to a prestataire
                $codpresta = $user->user_codpresta ?? $user->user_codpresta ?? null;
                if (!empty($codpresta)) {
                    try {
                        DB::table('presta')->where('codpresta', $codpresta)->update(['last_seen' => now()]);
                    } catch (\Throwable $e) {
                        // ignore
                    }
                }
            } catch (\Throwable $e) {
                // Do not break request flow on error; log can be added.
            }
        }

        return $next($request);
    }
}
