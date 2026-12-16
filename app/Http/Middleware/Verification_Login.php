<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cookie;

class Verification_Login
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('etat_bon_numerique_public/*')) {
            return $next($request);
        }
        if ($request->is('impression_bon_biologie_imagerie_public/*')) {
            return $next($request);
        }
        if ($request->is('impression_prise_en_charge_public/*')) {
            return $next($request);
        }
        $rester_connecter = Cookie::get('rester_connecter');
        // $rester_connecter = $request->cookie('rester_connecter');
        // dd($rester_connecter); exit;
        if((session()->get('userdata'))||(@$rester_connecter))
        {
            return $next($request);
        }
        return redirect('/connexion')->withErrors(['Veuillez vous connecter.']);
    }
}
