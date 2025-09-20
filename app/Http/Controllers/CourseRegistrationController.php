<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseRegistration;

class CourseRegistrationController extends Controller
{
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

