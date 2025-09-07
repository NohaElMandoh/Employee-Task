<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PDF; // dompdf
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeExportController extends Controller
{
    public function exportCsv(Request $request): StreamedResponse
    {
        $departmentId = $request->query('department_id');

        $employees = Employee::with('department')
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->get();

        Log::info('CSV export', ['count' => $employees->count()]);

        $filename = 'employees.csv';

        $response = new StreamedResponse(function() use ($employees) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Name', 'Email', 'Salary', 'Department']);

            foreach ($employees as $emp) {
                fputcsv($handle, [
                    $emp->id,
                    $emp->name,
                    $emp->email,
                    $emp->salary,
                    $emp->department->name ?? ''
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="'.$filename.'"');

        return $response;
    }

    // PDF Export
    public function exportPdf(Request $request)
    {
        $departmentId = $request->query('department_id');

        $employees = Employee::with('department')
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->get();

        Log::info('PDF export', ['count' => $employees->count()]);

        $pdf = PDF::loadView('exports.employees', compact('employees'));

        return $pdf->download('employees.pdf');
    }
}
