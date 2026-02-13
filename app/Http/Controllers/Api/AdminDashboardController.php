<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class AdminDashboardController extends Controller
{
    protected DashboardService $service;

    public function __construct(DashboardService $service)
    {
        $this->service = $service;
    }

    public function index(): JsonResponse
    {
        return response()->json(
            $this->service->adminDashboard()
        );
    }

    public function referralTree(int $customerId): JsonResponse
    {
        return response()->json(
            $this->service->referralTree($customerId)
        );
    }
}
