<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EtudiantMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'etudiant') {
            return $next($request);
        }

        abort(403, 'Accès réservé aux étudiants.');
    }
}

