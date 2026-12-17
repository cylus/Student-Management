<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;

class CourseController extends Controller
{
    public function index()
     {
        $courses = Course::pluck('course_name');
        return view('dashboard.admin', compact('courses'));
     }

    public function create(){
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.courses.create', compact('teachers'));

    }
    public function store(Request $request){
        $request->validate([
            'course_name' =>'required',
            'teacher_id' => 'required|exists:users,id',
        ]);
        Course::create($request->all());
        return back()->with('success', "Kozi imeongezwa na Mwalimu wake");
    }
}
