<?php

namespace App\Repositories;

use App\Contracts\Repositories\CustomerRepositoryInterface;
use App\Models\Customer;

class CustomerRepository extends BaseRepository implements CustomerRepositoryInterface
{
    public function __construct(Customer $customer)
    {
        parent::__construct($customer);
    }

    public function findByReferralCode(string $code): ?Customer
    {
        return $this->model->where('referral_code', $code)->first();
    }

    public function findCustomersByEmployeeId(int $employeeId)
    {
        return $this->model->where('employee_id', $employeeId)->get();
    }

    public function getByEmployee(int $employeeId)
    {
        return $this->model
            ->where('employee_id', $employeeId)
            ->get();
    }

    public function getCustomers(int $customerId)
    {
        return $this->model
            ->where('id', $customerId)
            ->with('customers')
            ->firstOrFail();
    }

}
