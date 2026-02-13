<?php

namespace App\Services;

use App\Repositories\DashboardRepository;
use RuntimeException;

class DashboardService
{
    protected DashboardRepository $repository;

    public function __construct(DashboardRepository $repository)
    {
        $this->repository = $repository;
    }

    public function adminDashboard(): array
    {
        return [
            'general_stats' => $this->repository->adminStats(),
            'top_customers' => $this->repository->topCustomers(),
        ];
    }

    public function referralTree(int $customerId)
    {
        $tree = $this->repository->referralTree($customerId);

        if ($tree->isEmpty()) {
            throw new RuntimeException('لا توجد إحالات لهذا العميل');
        }

        return $tree;
    }

    public function employeeDashboard(int $employeeId): array
    {
        return [
            'stats' => $this->repository->employeeStats($employeeId),
            'points_log' => $this->repository->employeeLogs($employeeId),
        ];
    }
}
