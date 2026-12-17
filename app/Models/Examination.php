<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Examination extends Model
{
    protected $fillable =[
        'exam_name',
        'academic_year',
        'semister',
        'exam_date',
    ];
    public function results(){
        return $this->hasMany(Result::class);
    }
}
