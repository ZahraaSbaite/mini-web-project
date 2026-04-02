<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display all courses (public page accessible to everyone)
     */
    public function index()
    {
        // Get all courses with their teacher relationship
        $courses = Course::with('teacher.user')->get();

        return view('courses.index', compact('courses'));
    }
}
