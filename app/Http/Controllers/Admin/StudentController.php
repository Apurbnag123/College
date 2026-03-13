<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use App\Models\Course;
use App\Models\User;
use App\Models\Fee;

class StudentController extends Controller
{

    public function dashboard(){

        $user = auth()->user();

        $student = Student::where('name',$user->name)->first();

        if(!$student){
            abort(404,'Student not found');
        }

        $fees = Fee::where('student_id',$student->id)->get();

        $totalFees = $fees->sum('amount');

        $paidFees = $fees->where('status','submitted')->sum('amount');

        $pendingFees = $fees->where('status','pending')->sum('amount');

        return view('admin.students.dashboard',compact(
            'student',
            'fees',
            'totalFees',
            'paidFees',
            'pendingFees'
        ));

    }
    public function index(Request $request)
    {
        $query = Student::query();
        //serach by name
        if($request->filled('search')){
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        //filter by course
        if($request->filled('course')){
            $query->where('course_id', $request->course);
        }
        $students = $query->latest()->paginate(5);
        $courses = Course::all();
        return view('admin.students.index', compact('students','courses'));
    }
    public function create()
    {
        $courses = Course::all();
        return view('admin.students.create', compact('courses'));
    }
    public function store(Request $request)
    {
        //User Account Create
        $user = user::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('123456'),
            'role' => 'student'
        ]);
// student details save
        Student::create([
            'user_id' => $user->id,
            'admission_no' =>$request->admission_no,
            'roll_no' =>$request->roll_no,
            'name' =>$request->name,
            'email' =>$request->email,
            'phone' =>$request->phone,
            'father_name' =>$request->father_name,
            'mother_name' =>$request->mother_name,
            'dob' =>$request->dob,
            'gender' =>$request->gender,
            'course_id' =>$request->course_id,
            'semester' =>$request->semester,
            'session' =>$request->session,
            'address' =>$request->address,
        ]);
        return redirect()->route('admin.students.index');
    }


    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.students.edit', compact('student'));
    }
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());
        return redirect()->route('admin.students.index')
            ->with('success','Student Update Successfully');
    }
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        return
            redirect()->route('admin.students.index')
            ->with('success','Student Deleted Successfully');
    }
    }

