<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandlePhpCompatibility
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Désactiver les avertissements de dépréciation pour PHP 8.1+
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);

        // Augmenter les limites de temps d'exécution
        set_time_limit(300);
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        return $next($request);
    }
}
