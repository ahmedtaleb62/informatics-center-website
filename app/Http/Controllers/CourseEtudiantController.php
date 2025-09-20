<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseRegistration;

class CourseEtudiantController extends Controller
{
    // ✅ Liste des cours enregistrés
    public function index()
    {
        $inscriptions = auth()->user()->cours_suivis()->with('course.category', 'course.professeur')->get();
        return view('etudiant.courses.index', compact('inscriptions'));
    }

    // ✅ Détail d’un cours inscrit
    public function show($id)
    {
        $inscription = auth()->user()->cours_suivis()->where('id', $id)->with('course')->firstOrFail();
        return view('etudiant.courses.show', compact('inscription'));
    }

    // ✅ Désinscription
    public function destroy($id)
    {
        $inscription = auth()->user()->cours_suivis()->where('id', $id)->firstOrFail();
        $inscription->delete();

        return redirect()->route('etudiant.index')->with('success', 'Vous avez été désinscrit du cours.');
    }
}


