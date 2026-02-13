<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\EmployeeService;
use Illuminate\Http\JsonResponse;

class EmployeeController extends Controller
{
    protected EmployeeService $service;

    public function __construct(EmployeeService $service)
    {
        $this->service = $service;
    }

    public function summary(): JsonResponse
    {
        $employeeId = auth()->id();
        $summary = $this->service->employeeSummary($employeeId);

        return response()->json(['data' => $summary, 'message' => 'تم استرجاع البيانات بنجاح'],200);

    }
}
