@extends('layouts.app')
@section('title', 'Student Dashboard')
@section('content')
<div class="max-w-6xl mx-auto p-6">
    <h2 class="text-2xl font-bold mb-5">My Examination Results</h2>

    @if ($results->isEmpty())
        <div class="p-4 bg-blue-50 text-blue-800 rounded">No results have been published for your account yet.</div>
    @else
        @foreach ($results as $examName => $examResults)
            <div class="bg-white shadow rounded-lg p-4 mb-6">
                <h3 class="text-lg font-semibold mb-3">{{ $examName }}</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                        <thead><tr class="bg-gray-100"><th class="text-left p-2 border">Subject</th><th class="text-left p-2 border">Marks</th><th class="text-left p-2 border">Grade</th><th class="text-left p-2 border">Remarks</th></tr></thead>
                        <tbody>
                            @foreach ($examResults as $result)
                                <tr>
                                    <td class="p-2 border">{{ $result->subject->subject_name }} ({{ $result->subject->subject_code }})</td>
                                    <td class="p-2 border">{{ number_format((float) $result->marks, 2) }}</td>
                                    <td class="p-2 border font-semibold">{{ $result->grade }}</td>
                                    <td class="p-2 border">{{ $result->remarks ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
         <h2 class="text-2xl font-bold mb-5">Printing Exam Results</h2>
    @endif
    @if ($results->isNotEmpty())
    <a href="{{route('student.results.pdf')}}" target="_blank">Download Results</a>
    @endif
</div>
@endsection
