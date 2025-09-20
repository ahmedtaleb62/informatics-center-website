<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseRegistration;

class CourseRegistrationAdminController extends Controller
{
    // Affiche tous les enregistrements (inscriptions)
    public function index()
    {
        $registrations = CourseRegistration::with('user', 'course')->latest()->get();
        return view('admin.registrations.index', compact('registrations'));
    }

    // Affiche les détails d'une inscription
    public function show($id)
    {
        $registration = CourseRegistration::with('user', 'course')->findOrFail($id);
        return view('admin.registrations.show', compact('registration'));
    }

    // (optionnel) Supprimer une inscription
    public function destroy($id)
    {
        $registration = CourseRegistration::findOrFail($id);
        $registration->delete();

        return redirect()->route('admin.registrations.index')->with('success', 'Inscription supprimée.');
    }


    public function validateInscription(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:validee,rejetee,en_attente',
    ]);

    $registration = CourseRegistration::findOrFail($id);
    $registration->status = $request->status;
    $registration->save();

    return redirect()->route('admin.registrations.index')->with('success', 'Le statut de l’inscription a été mis à jour.');
}

}

