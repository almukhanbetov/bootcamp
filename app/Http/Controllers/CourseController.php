<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{

    public function home() {
      
        $featured = Course::where('is_active',true)->limit(6)->get();
        return view('home', compact('featured'));
    }

    public function index() {
        dd("afsfafa");
        // return view('courses.index', [
        //     'courses' => Course::where('is_active',true)->get()
        // ]);
    }

    public function show(Course $course) {
        dd("afsfafa");
        // return view('courses.show', [
        //     'course' => $course,
        //     'lessons' => $course->lessons
        // ]);
    }
}
