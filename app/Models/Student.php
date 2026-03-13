<?php

namespace App\Models;
use App\Models\Course;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable =[
        'admission_no',
        'roll_no',
        'name',
        'email',
        'phone',
        'father_name',
        'mother_name',
        'dob',
        'gender',
        'course_id',
        'semester',
        'session',
        'address',
    ];

    public function course()
    {
        return
            $this->belongsTo(Course::class, 'course_id');
    }

    public function user()
    {
           return $this->belongsTo(User::class);
    }
}

