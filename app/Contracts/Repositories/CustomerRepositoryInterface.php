<?php

namespace App\Contracts\Repositories;

use App\Contracts\Base\RepositoryInterface;
use App\Models\Customer;

interface CustomerRepositoryInterface extends RepositoryInterface
{
    public function findByReferralCode(string $code): ?Customer;

    public function findCustomersByEmployeeId(int $employeeId);

    public function getByEmployee(int $employeeId);

    public function getCustomers(int $customerId);
}
