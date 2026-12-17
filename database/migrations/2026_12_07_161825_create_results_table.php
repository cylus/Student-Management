<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
            ->constrained('students')
            ->cascadeOnDelete();

            $table->foreignId('subject_id')
            ->constrained('subjects')
            ->cascadeOnDelete();

            $table->foreignId('examination_id')
            ->constrained('examinations')
            ->cascadeOnDelete();

            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();

            $table->decimal('marks',5, 2);

            $table->string('grade', 5);

            $table->string('remarks')->nullable();


            $table->timestamps();
            $table->unique([
                'student_id', 'subject_id', 'examination_id'
            ],
            'unique_student_subject_exam'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};
