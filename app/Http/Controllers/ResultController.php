<?php

namespace App\Http\Controllers;

use App\Imports\ResultsImport;
use App\Models\Examination;
use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class ResultController extends Controller
{
    public function index(): View
    {
        return view('teacher.results.index', [
            'subjects' => Subject::orderBy('subject_name')->get(),
            'examinations' => Examination::orderByDesc('id')->get(),
        ]);
    }

    public function upload(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'examination_id' => ['required', 'exists:examinations,id'],
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:10240'],
        ]);

        try {
            $import = new ResultsImport();
            Excel::import($import, $request->file('file'));
            $rows = $import->rows;

            if ($rows->isEmpty()) {
                return back()->withErrors(['file' => 'Excel file has no data rows.'])->withInput();
            }

            $createdOrUpdated = 0;
            $errors = [];

            DB::transaction(function () use ($rows, $validated, $request, &$createdOrUpdated, &$errors) {
                foreach ($rows as $index => $row) {
                    $line = $index + 2; // Row 1 contains headings.
                    $email = Str::lower(trim((string) ($row['student_email'] ?? $row['email'] ?? '')));
                    $marksValue = $row['marks'] ?? $row['mark'] ?? null;

                    if ($email === '' || !is_numeric($marksValue) || $marksValue < 0 || $marksValue > 100) {
                        $errors[] = "Row {$line}: provide a valid student_email and marks between 0 and 100.";
                        continue;
                    }

                    $user = User::where('email', $email)->where('role', 'student')->first();
                    if (!$user) {
                        $errors[] = "Row {$line}: no student account found for {$email}.";
                        continue;
                    }

                    $student = Student::firstOrCreate(
                        ['user_id' => $user->id],
                        ['student_name' => $user->name]
                    );

                    $marks = round((float) $marksValue, 2);
                    $grade = trim((string) ($row['grade'] ?? '')) ?: 'N/A';
                    $remarks = trim((string) ($row['remarks'] ?? '')) ?: null;

                    Result::updateOrCreate(
                        [
                            'student_id' => $student->id,
                            'subject_id' => $validated['subject_id'],
                            'examination_id' => $validated['examination_id'],
                        ],
                        [
                            'uploaded_by' => $request->user()->id,
                            'marks' => $marks,
                            'grade' => $grade,
                            'remarks' => $remarks,
                        ]
                    );
                    $createdOrUpdated++;
                }
            });

            $message = "{$createdOrUpdated} result row(s) imported or updated.";
            if ($errors) {
                return back()->with('success', $message)->with('import_errors', $errors);
            }

            return back()->with('success', $message);
        } catch (Throwable $e) {
            report($e);
            return back()->withErrors(['file' => 'Could not read the Excel file. Check its headings and format.'])->withInput();
        }
    }

}
