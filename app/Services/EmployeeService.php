<?php

namespace App\Services;

use App\Contracts\Services\EmployeeServiceInterface;
use App\Contracts\Repositories\{
    EmployeeRepositoryInterface,
    CustomerRepositoryInterface,
    PointRepositoryInterface
};
use RuntimeException;

class EmployeeService implements EmployeeServiceInterface
{
    protected EmployeeRepositoryInterface $employeeRepository;
    protected CustomerRepositoryInterface $customerRepository;
    protected PointRepositoryInterface $pointRepository;

    public function __construct(
        EmployeeRepositoryInterface $employeeRepository,
        CustomerRepositoryInterface $customerRepository,
        PointRepositoryInterface $pointRepository
    ) {
        $this->employeeRepository = $employeeRepository;
        $this->customerRepository = $customerRepository;
        $this->pointRepository = $pointRepository;
    }

    public function employeeSummary(int $employeeId): array
    {
        $customers = $this->customerRepository->getByEmployee($employeeId);

        if ($customers->isEmpty()) {
            throw new RuntimeException('لا يوجد عملاء تابعين لهذا الموظف');
        }

        $totalPoints = $customers
            ->pluck('point.total_points')
            ->sum();

        return [
            'customers count' => $customers->count(),
            'total points' => $totalPoints,
        ];
    }
}
