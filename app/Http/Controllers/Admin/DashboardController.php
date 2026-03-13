<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;
use App\Models\Course;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if (!$user || $user->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        $totalStudents = Student::count();
        $totalTeachers = User::where('role','teacher')->count();
        $totalStaff = User::where('role','staff')->count();
        $totalCourses = Course::count();
        $latestStudents = Student::latest()->take(5)->get();
        $coursesWithCount = Course::withCount('students')->get();

        return view('admin.dashboard',
            compact(
                'totalStudents',
                'totalTeachers',
                'totalStaff',
                'totalCourses',
                'latestStudents',
                'coursesWithCount'
        ));
    }
}
