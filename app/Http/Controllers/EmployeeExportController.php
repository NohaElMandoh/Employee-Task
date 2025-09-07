<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use PDF; // barryvdh/laravel-dompdf
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EmployeesExport;
class EmployeeExportController extends Controller
{
    public function exportPdf(Request $request)
    {
        $departmentId = $request->query('department_id');
    
        $employees = Employee::with('department')
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->get();
    
        $pdf = PDF::loadView('exports.employees', compact('employees'));
    
        return $pdf->download('employees.pdf');
    }
    
    public function exportExcel(Request $request)
    {
        $departmentId = $request->query('department_id');
    
        return Excel::download(new EmployeesExport($departmentId), 'employees.xlsx');
    }
    
}
