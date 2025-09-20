<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class LastController extends Controller
{
    public function index()
    {
        $lastCourses = Course::latest()->take(6)->get();
        return view('Frontend.laste', compact('lastCourses'));
    }
}

