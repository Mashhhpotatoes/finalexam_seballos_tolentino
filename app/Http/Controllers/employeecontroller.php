<?php

namespace App\Http\Controllers;
use Illuminate\Support\Fascades\DB;
use Response;
use Illuminate\Http\Request;
use App\Models\employee;

class employeecontroller extends Controller
{
    public function index()
    {   
        $employees = Employee::all();
        return view ('employee.index', compact('employees'));
    }

    public function create()
    {
        return view('employee.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|max:255|string',
            'middle_name' => 'required|max:255|string',
            'last_name' => 'required|max:255|string',
            'address' => 'required|max:255|string',
            'date_of_birth' => 'required|date',
            'contact_no' => 'required|max:20|string',
            'updated_at' => 'required|date',
            'created_at' => 'required|date',

        ]);

        Employee::create($request->all());
        return redirect()->route('employee.index')->with('success', 'Employee created successfully.');
    }

    public function edit(int $id)
    {
        $employees = Employee::find($id);
        return view('employee.edit', compact('employees')); 
    }

    public function update(Request $request, int $id) {
        $employees = Employee::find($id);
        $employees->update($request->all());
        return redirect()->route('employee.index');
    }

    public function destroy(int $id){
        $employees = Employee::find($id);
        $employees->delete();
        return redirect()->route('employee.index');
    }
}
