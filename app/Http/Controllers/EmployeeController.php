<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    // Show all employees
    public function index()
    {
        $employees = Employee::all(); // Fetch all employees
        return view('pages.index', compact('employees'));
    }

    // Store new employee
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'dob'   => 'required|date',
            'phone' => 'required|string|max:20',
        ]);

        Employee::create([
            'emp_name'  => $request->name,
            'dob'       => $request->dob,
            'emp_phone' => $request->phone,
        ]);

        return redirect()->back()->with('success', 'Employee added successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('pages.edit', compact('employee'));
    }
     
    // Update employee
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'dob'   => 'required|date',
            'phone' => 'required|string|max:20',
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update([
            'emp_name'  => $request->name,
            'dob'       => $request->dob,
            'emp_phone' => $request->phone,
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    // Delete employee
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->back()->with('success', 'Employee deleted successfully.');
    }
}
