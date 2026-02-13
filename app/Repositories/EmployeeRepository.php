<?php

namespace App\Repositories;

use App\Contracts\Repositories\EmployeeRepositoryInterface;
use App\Models\User;

class EmployeeRepository extends BaseRepository implements EmployeeRepositoryInterface
{
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    public function findEmployees()
    {
        return $this->model->where('role', 'employee')->get();
    }

    public function getEmployeeCustomers(int $employeeId)
    {
        return $this->model
            ->where('id', $employeeId)
            ->with('customers')
            ->firstOrFail();
    }
}
