<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use App\Models\CourseRegistration;
use Illuminate\Http\Request;

class FrontendCoursesController extends Controller
{
    /**
     * Affiche la liste des formations
     */
    public function index()
    {
        $courses = Course::query()
            ->with(['category', 'user']) // Eager loading des relations
            ->where('status', '!=', 'fin') // Exclure les formations terminées
            ->orderBy('date_debut', 'asc') // Trier par date de début
            ->paginate(9); // 9 formations par page

        $categories = Category::has('courses')->get(); // Seulement les catégories avec formations

        return view('frontend.courses.index', [
            'courses' => $courses,
            'categories' => $categories
        ]);
    }

    /**
     * Affiche les détails d'une formation
     */
    public function show($id)
    {
        $course = Course::with(['category', 'user'])
            ->findOrFail($id);

        // Formations similaires (même catégorie)
        $relatedCourses = Course::where('category_id', $course->category_id)
            ->where('id', '!=', $course->id)
            ->where('status', '!=', 'fin')
            ->limit(3)
            ->get();

        return view('frontend.courses.show', [
            'course' => $course,
            'relatedCourses' => $relatedCourses
        ]);
    }

    /**
     * Filtre les formations
     */
    public function filter(Request $request)
    {
        $query = Course::query()
            ->with('category')
            ->where('status', '!=', 'fin');

        // Filtre par catégorie
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtre par prix max
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filtre par date
        if ($request->filled('date')) {
            $query->where('date_debut', '>=', now())
                  ->orderBy('date_debut', $request->date);
        }

        $courses = $query->paginate(9);

        return view('frontend.courses.partials.course-list', [
            'courses' => $courses
        ])->render();
    }

  public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string',
            'phone' => 'required|string',
            'payment_method' => 'required|in:bankily,sedade,masrivi,cash',
            'proof' => 'nullable|image|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('proof')) {
            $path = $request->file('proof')->store('proofs', 'public');
        }

        CourseRegistration::create([
            'user_id' => auth()->id(),
            'course_id' => $request->course_id,
            'name' => $request->name,
            'phone' => $request->phone,
            'payment_method' => $request->payment_method,
            'proof' => $path,
        ]);

        return redirect()->back()->with('success', 'Inscription enregistrée avec succès !');
    }



}
