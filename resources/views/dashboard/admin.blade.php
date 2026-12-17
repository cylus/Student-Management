@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<div>
    <h3>Welcome to the Admin Dashboard</h3>
    <div>
<h4>Course Assignments</h4>
<a href="{{route('courses.create')}}">Add Courses and Assign Teachers</a>
    </div>

<div>
    <h4>List of Courses</h4>
    <ol>
        @foreach($courses as $course)
        <li>{{$course}}</li>
        @endforeach
    </ol>
</div>








    <div>
        <ol>
            <li>Change Students Role to Teacher</li>
            <li>Add Courses and Assign a Teacher</li>
            <li>Timetable Development</li>
            <li>Fee payment</li>
            <li>FAQ</li>
            <li>Report (Export)</li>
        </ol>
    </div>
</div>
@endsection