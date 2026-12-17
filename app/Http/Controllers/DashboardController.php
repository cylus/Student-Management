<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        return match ($request->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.dashboard'),
            'student' => redirect()->route('student.dashboard'),
            default => abort(403, 'Not in user Roles'),
        };
    }

    public function admin(): View
    {
        return view('dashboard.admin');
    }

    public function teacher(): View
    {
        return view('dashboard.teacher');
    }

    public function student(Request $request): View
    {
        $student = $request->user()->student;
        $results = $student
            ? $student->results()->with(['subject', 'examination'])->get()->groupBy(fn ($result) => $result->examination->exam_name.' - '.$result->examination->academic_year)
            : collect();

        return view('dashboard.student', compact('results'));
    }
}
