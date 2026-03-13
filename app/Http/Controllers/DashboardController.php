<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Staff;
use App\Models\Fee;
use App\Models\Course;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        \Log::error('DashboardController index: user role', ['id' => $user->id ?? null, 'role' => $user->role ?? null]);

        if ($user->role == 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role == 'student') {
            $student = $user->student;

            // If student record is not linked via user_id, attempt to find by email.
            if (!$student) {
                $student = Student::where('email', $user->email)->first();

                if ($student) {
                    $student->user_id = $user->id;
                    $student->save();
                }
            }

            if (!$student) {
                return redirect('/');
            }

            $fees = Fee::where('student_id', $student->id)->get();
            $totalFees = $fees->sum('amount');
            $paidFees = $fees->where('status', 'submitted')->sum('amount');
            $pendingFees = $fees->where('status', 'pending')->sum('amount');
            $course = $student->course;

            return view('admin.students.dashboard', compact('student', 'fees', 'course', 'totalFees', 'paidFees', 'pendingFees'));
        } elseif ($user->role == 'teacher') {
            $teacher = $user->teacher;

            // If teacher record is not linked via user_id, attempt to find by email.
            if (!$teacher) {
                $teacher = Teacher::where('email', $user->email)->first();

                if ($teacher) {
                    $teacher->user_id = $user->id;
                    $teacher->save();
                }
            }

            if (!$teacher) {
                return redirect('/');
            }

            // Note: Add your teacher-specific metrics here (classes, attendance, etc.)
            return view('teacher.dashboard', compact('teacher'));
        } elseif ($user->role == 'staff') {
            $staff = $user->staff;

            // If staff record is not linked via user_id, attempt to find by email.
            if (!$staff) {
                $staff = Staff::where('email', $user->email)->first();

                if ($staff) {
                    $staff->user_id = $user->id;
                    $staff->save();
                }
            }

            if (!$staff) {
                return redirect('/');
            }

            // Note: Add your staff-specific metrics here (tasks, notifications, etc.)
            return view('staff.dashboard', compact('staff'));
        }

        return redirect('/');
    }
}