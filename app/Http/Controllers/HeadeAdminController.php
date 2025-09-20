<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HeadeAdminController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'en_attente' => $user->inscriptions()->where('status', 'en_attente')->count(),
            'validee' => $user->inscriptions()->where('status', 'validee')->count(),
            'rejetee' => $user->inscriptions()->where('status', 'rejetee')->count(),
            'total' => $user->inscriptions()->count()
        ];

        return view('etudiant.heade', compact('stats'));
    }
}
