<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EmployeesExport implements FromCollection, WithHeadings
{
    protected $departmentId;

    public function __construct($departmentId = null)
    {
        $this->departmentId = $departmentId;
    }

    public function collection()
    {
        return Employee::with('department')
            ->when($this->departmentId, fn($q) => $q->where('department_id', $this->departmentId))
            ->get()
            ->map(function ($emp) {
                return [
                    'ID' => $emp->id,
                    'Name' => $emp->name,
                    'Email' => $emp->email,
                    'Salary' => $emp->salary,
                    'Department' => $emp->department->name ?? '',
                ];
            });
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Email', 'Salary', 'Department'];
    }
}
