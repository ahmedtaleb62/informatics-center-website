<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        $users = User::all();
        return view('Admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'phone' => 'required|string|unique:users,phone',
        'code' => 'required|string|min:4',
        'role' => 'required|string|in:admin,professeur,etudiant',
        'matiere' => 'nullable|string', // pas requis sauf si professeur
    ]);

    User::create([
        'name' => $request->name,
        'phone' => $request->phone,
        'code' => Hash::make($request->code),
        'role' => $request->role,
        'matiere' => $request->role === 'professeur' ? $request->matiere : null,
        'profile' => 'default.png',
    ]);

    return redirect()->route('admin.professeurs.index')->with('success', 'Utilisateur ajouté.');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $professeur = User::findOrFail($id);
        return view('Admin.users.show', compact('professeur'));
    }

    /**
     * Show the form for editing the specified resource.
     */
  /**
 * Show the form for editing the specified resource.
 */
public function edit(string $id)
{
    // Trouver le professeur ou renvoyer 404 si non trouvé
    $professeur = User::findOrFail($id);

    return view('admin.users.edit', compact('professeur'));
}

/**
 * Update the specified resource in storage.
 */
public function update(Request $request, string $id)
{
    // Validation des données
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'role' => 'required|in:professeur,etudiant,admin',
        'matiere' => 'nullable|string|max:255|required_if:role,professeur',
    ]);

    // Trouver le professeur
    $professeur = User::findOrFail($id);

    // Mise à jour des données
    $professeur->update([
        'name' => $validatedData['name'],
        'phone' => $validatedData['phone'],
        'role' => $validatedData['role'],
        'matiere' => $validatedData['role'] === 'professeur' ? $validatedData['matiere'] : null,
    ]);

    return redirect()->route('admin.professeurs.index')
                    ->with('success', 'Professeur mis à jour avec succès');
}

    /**
     * Remove the specified resource from storage.
     */
public function destroy(string $id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('admin.professeurs.index')->with('success', 'Utilisateur supprimé avec succès.');
}


}
