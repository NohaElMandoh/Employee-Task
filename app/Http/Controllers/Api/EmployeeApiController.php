<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EmployeeResource;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::with('department')->paginate(10);

        return EmployeeResource::collection($employees);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|regex:/^[^@]+@[^@]+\.[com]+$/|unique:employees,email',
            'salary' => 'required|numeric',
            'department_id' => 'required|exists:departments,id',
        ]);

        $employee = Employee::create($validated);
        return new EmployeeResource($employee);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $employee = Employee::find($id);
    
        if (!$employee) {
            return response()->json([
                'message' => 'Employee not found'
            ], 404);
        }
    
        return  new EmployeeResource($employee);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $employee = Employee::find($id);
    
        if (!$employee) {
            return response()->json([
                'message' => 'Employee not found'
            ], 404);
        }
    
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:employees,email,' . $employee->id,
            'salary' => 'sometimes|required|numeric',
            'department_id' => 'sometimes|required|exists:departments,id',
        ]);

        $employee->update($validated);

        return new EmployeeResource($employee);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $employee = Employee::find($id);
    
        if (!$employee) {
            return response()->json([
                'message' => 'Employee not found'
            ], 404);
        }
    
        $employee->delete();
    
        return response()->json([
            'message' => 'Employee deleted successfully'
        ], 200);
    }
    
}
