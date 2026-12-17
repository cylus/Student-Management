@extends('layouts.app')
@section('title', 'Teacher Dashboard')
@section('content')
<div>
    <h3>Teacher Dashboard</h3>
    <div>
<h4>Start a Live Video</h4>
<a href="{{route('youtube.start')}}">Anzisha Video</a>


    </div>
    

    <div class="mt-4">
        <a href="{{ route('result.index') }}" class="inline-block px-4 py-2 bg-blue-600 text-orange rounded">Import Student Results (Excel)</a>
    </div>

    <div>
        <ol>
            <li>See asigned course</li>
            <li>See students in the given Course</li>
            <li>Upload Results from Excel and display</li>
            <li>View Timetable</li>
            <li>View Attendence of Students</li>
            
        </ol>
    </div>
</div>
@endsection