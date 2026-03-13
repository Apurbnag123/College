<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use App\Models\User;
use App\Models\Course;
use App\Models\Teacher;
use App\Models\Staff;

class StaffController extends Controller
{

    // Staff List
    public function index()
    {
        $staffs = Staff::all();
        return view('admin.staff.index', compact('staffs'));
    }

    // Create Form
    public function create()
    {
        return view('admin.staff.create');
    }

    // Store Staff
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'designation' => 'required'
        ]);

        // user create
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff'
        ]);

        // staff create
        Staff::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'designation' => $request->designation
        ]);

        return redirect()->route('admin.staff.index')->with('success', 'Staff Added Successfully');
    }

    // Edit Form
    public function edit($id)
    {
        $staff = Staff::findOrFail($id);
        return view('admin.staff.edit', compact('staff'));
    }

    // Update Staff
    public function update(Request $request, $id)
    {

        $staff = Staff::findOrFail($id);

       $staff->name = $request->name;
       $staff->email = $request->email;
       $staff->phone = $request->phone;
       $staff->designation = $request->designation;
       $staff->save();

        return redirect()->route('admin.staff.index')->with('success', 'Staff Updated Successfully');
    }

    // Delete Staff
    public function destroy(Staff $staff)
    {

        $staff->user->delete();
        $staff->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Staff Deleted Successfully');
    }

}

