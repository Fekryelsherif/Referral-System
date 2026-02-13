<?php

namespace App\Contracts\Repositories;

use App\Contracts\Base\RepositoryInterface;
use App\Models\User;

interface EmployeeRepositoryInterface extends RepositoryInterface
{
    public function findEmployees();
    public function getEmployeeCustomers(int $employeeId);
}
