@extends('layouts.app')
@section('content')

<div>
    <h3>Import Exam Results</h3>
    <div>
        <a href="route('teacher.result.index')">Results Page</a>
        {{--Uploa form--}}
        <form action="{{'teacher.result.upload'}}" method="post">
            @csrf 
            <label for="subject">Subject</label>
        <select name="subject_id" id=""  required>
            @foreach($subjects as $subject)
            <option value="{{$subject->id}}">{{$subject->name}}</option>
            @endforeach
        </select>
        <label for="examination">Examination</label>
        <select name="exam_id" id=""  required>
            @foreach($examination as $exam)
            <option value="{{$exam->id}}">{{$exam->name}}</option>
            @endforeach
        </select>
        <label for="excel">Excel</label>
        <input type="file" name="file" accept=".xlsx, .xls, .csv" required>

            <button type="submit">Add Results</button>
        </form>
    </div>
</div>