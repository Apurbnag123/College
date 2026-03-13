<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use App\Models\User;
use App\Models\Course;
use App\Models\Teacher;


class TeacherController extends Controller
{
    //List all teachers
    public function index()
    {
        $teachers = User::where('role', 'teacher')->paginate(10);
        return view('admin.teachers.index', compact('teachers'));
    }

    //show create form
    public function create()
    {
        return view('admin.teachers.create');
    }

    //show new teacher
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required',
            'password' => 'nullable|min:6|confirmed',
            'designation' => 'required',
            'department' => 'required'
        ]);
        //user table me login create
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'teacher'
        ]);
        //teacher table me details save
        Teacher::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'designation' => $request->designation,
            'department' => $request->department
        ]);
        return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated successfully');

    }

    //show edit form
    public function edit($id)
    {
        $teacher = User::findOrFail($id);
        return view('admin.teachers.edit', compact('teacher'));
    }

    //update teacher
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required',
            'password' => 'nullable|min:6|confirmed',
            'designation' => 'required',
            'department' => 'required'
        ]);
        //user table me login create
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'teacher'
        ]);
        //teacher table me details save
        Teacher::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'designation' => $request->designation,
            'department' => $request->department
        ]);
        return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated successfully');

    }
        //Delete teacher
        public function destroy(Teacher $teacher)
        {
            $teacher->delete();
            return redirect()->route('admin.teachers.index')->with('success', 'Teacher deleted successfully');
        }
    }

