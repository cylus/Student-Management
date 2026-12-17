@extends('layouts.app')
@section('title', 'Add Course')
@section('content')
<h4>Add a New Course & Assign a Teacher</h4>
<form action="{{route('courses.store')}}" method="post">
    @csrf
    <div>
        <label for="course_name">Course Name:</label>
        <input type="text" name="course_name" required>
    </div>
    <div>
        <label for="teacher_id">Assign a Teacher</label>
        <select name="teacher_id" required>
            <option value="">Select a Teacher....</option>
            @foreach($teachers as $teacher)
            <option value="{{$teacher->id}}">{{$teacher->name}}</option>
            @endforeach
        </select>
    </div>
    <button type="submit">Save Course</button>
</form>
@endsection