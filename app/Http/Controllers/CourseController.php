<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('category', 'professeur')->get();
        return view('Admin.courses.index', compact('courses'));
    }

    public function create()
    {
        $categories = Category::all();
        $professeurs = User::where('role', 'professeur')->get();

        return view('Admin.courses.create', compact('categories', 'professeurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
            'hours' => 'nullable|integer',
            'image' => 'nullable|image',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'status' => 'required|in:en_attente,encours,fin',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('courses', 'public');
        }

        Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'hours' => $request->hours,
            'image' => $imagePath,
            'category_id' => $request->category_id,
            'user_id' => $request->user_id,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.courses.index')->with('success', 'Cours ajouté avec succès.');
    }

    public function show(Course $course)
    {
        return view('Admin.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $categories = Category::all();
        $professeurs = User::where('role', 'professeur')->get();
        return view('Admin.courses.edit', compact('course', 'categories', 'professeurs'));
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
            'hours' => 'nullable|integer',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'status' => 'required|in:en_attente,encours,fin',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('courses', 'public');
            $course->image = $imagePath;
        }

        $course->update($request->except('image'));

        return redirect()->route('admin.courses.index')->with('success', 'Cours mis à jour.');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses.index')->with('success', 'Cours supprimé.');
    }
}

