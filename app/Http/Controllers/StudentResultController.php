<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentResultController extends Controller
{
    public function download(Request $request){
        $user = $request->user();
        $student = $user->student;

        abort_unless($student, 404);

        $results = $student->results()
        ->with(['subject', 'examination'])
        ->orderBy('examination_id')
        ->orderBy('subject_id')
        ->get();

        abort_if($results->isEmpty(), 404, 'No Exam Results Found'
        
        );

        $groupedResults = $results->groupBy(function($result){
            return $result->examination->exam_name 
            .'_'
            . $result->examination->academic_year;
        });

        $pdf = Pdf::loadView(
            'student.results.pdf',
            [
                'student'=>$student,
                'user' => $user,
                'groupedResults' => $groupedResults,
                'printedAt' => now(),
            ]
        )->setPaper('a4', 'portrait');

        return $pdf->download(
            'results-'.$user->id .'.pdf'
        );


    }
}
