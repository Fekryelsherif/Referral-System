<?php
namespace App\Services;

use App\Contracts\Repositories\CustomerRepositoryInterface;

use App\Contracts\Services\CustomerServiceInterface;

class CustomerService implements CustomerServiceInterface
{
    protected CustomerRepositoryInterface $customerRepository;

    public function __construct(
        CustomerRepositoryInterface $customerRepository
    ) {
        $this->customerRepository = $customerRepository;
    }

    // customer summary
    public function customerSummary(int $customer_id): array
    {
        $customer = $this->customerRepository->getCustomers($customer_id);

        $summary = [
            'id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'referral_code' => $customer->referral_code,
            'referred_customers_count' => $customer->customers->count(),
            'referred_customers' => $customer->customers->map(function ($referredCustomer) {
                return [
                    'id' => $referredCustomer->id,
                    'name' => $referredCustomer->name,
                    'email' => $referredCustomer->email,
                ];
            })->toArray(),

            'total_points' => $customer->point ? $customer->point->total_points : 0,
        ];

        return $summary;
    }
}
