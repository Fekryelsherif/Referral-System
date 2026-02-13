<?php

namespace App\Contracts\Services;

use App\Contracts\Base\ServiceInterface;

interface EmployeeServiceInterface extends ServiceInterface
{
    // public function assignCustomerToEmployee(
    //     int $customerId,
    //     int $employeeUserId
    // ): void;

    public function employeeSummary(int $employeeId): array;
}
