<?php

use App\Http\Controllers\Api\EmployeeExportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeApiController;

Route::apiResource('employees', EmployeeApiController::class);

Route::get('employees/export/csv', [EmployeeExportController::class, 'exportCsv']);
Route::get('employees/export/pdf', [EmployeeExportController::class, 'exportPdf']);