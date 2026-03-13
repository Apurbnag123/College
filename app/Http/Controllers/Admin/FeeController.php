<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fee;
use App\Models\Student;
use App\Models\Course;


class FeeController extends Controller
{
     // List all fees
    public function index()
    {
        $fees = Fee::with('student')->get();
        return view('admin.fees.index', compact('fees'));
    }

    // Show create form
    public function create()
    {
        $students = student::all();
    return view('admin.fees.create', compact('students'));
    }

    // Store new fee
    public function store(Request $request)
{
    $request->validate([
        'student_id' => 'required',
        'amount' => 'required|numeric',
        'semester' => 'required',
        'session' => 'required',
        'status' => 'required'
    ]);

    Fee::create([
        'student_id' => $request->student_id,
        'amount' => $request->amount,
        'semester' =>$request->semester,
        'session' =>$request->session,
        'status' => $request->status,
    ]);

    return redirect()->route('fees.index')
        ->with('success', 'Fees Added Successfully');
}

    // Show edit form
    public function edit($id)
    {
        $fee = Fee::findOrFail($id);
        $students = Student::all();
        return view('admin.fees.edit', compact('fee','students'));
    }

    // Update fee
   public function update(Request $request, $id)
{
    $fee = Fee::findOrFail($id);

    $fee->update([
        'student_id' => $request->student_id,
        'amount' => $request->amount,
        'semester' => $request->semester,
        'session' => $request->session,
        'status' => $request->status,
    ]);

    return redirect()->route('fees.index')->with('success', 'Fee updated successfully');
}

    // Delete fee
    public function destroy($id)
    {
        $fee = Fee::findOrFail($id);
        $fee->delete();
        return redirect()->route('fees.index')->with('success','Fees deleted successfully');
    }
}
