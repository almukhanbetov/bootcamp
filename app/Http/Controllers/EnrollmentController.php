<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index() {
        return view('my-courses', [
            'courses' => auth()->user()->enrollments()->with('course')->get()
        ]);
    }
}
