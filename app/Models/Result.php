<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = [
        'student_id',
        'uploaded_by',
        'subject_id',
        'examination_id',
        'uploaded_by',
        'marks',
        'grade',
        'remarks',
   ];
   public function student(){
    return $this->belongsTo(Student::class);
   }
   public function subject(){
    return $this->belongsTo(Subject::class);
   }
   public function examination(){
    return $this->belongsTo(Examination::class);
   }
   public function uploader(){
    return $this->belongsTo(User::class, 'uploaded_by');
   }

}
