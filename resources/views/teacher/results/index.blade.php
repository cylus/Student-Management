@extends('layouts.app')

@section('title', 'Import Student Results')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow">
    <h2 class="text-xl font-bold mb-2">Import Student Results</h2>
    <p class="text-sm text-gray-600 mb-5">Upload an Excel file. Each row is matched to a student account using the student's email address.</p>

    @if (session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if (session('import_errors'))
        <div class="mb-4 p-3 rounded bg-yellow-100 text-yellow-900">
            <strong>Some rows were skipped:</strong>
            <ul class="list-disc pl-5">@foreach (session('import_errors') as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('results.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label for="subject_id" class="block font-medium mb-1">Subject</label>
            <select id="subject_id" name="subject_id" required class="w-full border-gray-300 rounded-md">
                <option value="">Select subject</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>{{ $subject->subject_code }} - {{ $subject->subject_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="examination_id" class="block font-medium mb-1">Examination</label>
            <select id="examination_id" name="examination_id" required class="w-full border-gray-300 rounded-md">
                <option value="">Select examination</option>
                @foreach ($examinations as $exam)
                    <option value="{{ $exam->id }}" @selected(old('examination_id') == $exam->id)>{{ $exam->exam_name }} - {{ $exam->academic_year }} ({{ $exam->semister }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="file" class="block font-medium mb-1">Excel file</label>
            <input id="file" type="file" name="file" accept=".xlsx,.xls,.csv" required class="w-full border rounded-md p-2">
            <p class="text-xs text-gray-500 mt-1">Maximum size: 10 MB. Required columns: student_email, marks. Optional: grade, remarks.</p>
        </div>
        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Import Results</button>
    </form>

    <div class="mt-6 p-4 bg-gray-50 rounded">
        <h3 class="font-semibold mb-2">Excel headings example</h3>
        <code class="text-sm">student_email | marks | grade | remarks</code>
        <p class="text-sm mt-2">Example row: student@example.com | 78 | B | Good</p>
    </div>
</div>
@endsection
