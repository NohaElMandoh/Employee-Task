<?php


use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeExportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('employees.index');
});

Route::resource('employees', EmployeeController::class);

Route::resource('departments', DepartmentController::class);
// Export PDF
Route::get('/employees/export/pdf', [EmployeeExportController::class, 'exportPdf'])
    ->name('employees.export.pdf');

// Export Excel
Route::get('/employees/export/excel', [EmployeeExportController::class, 'exportExcel'])
    ->name('employees.export.excel');