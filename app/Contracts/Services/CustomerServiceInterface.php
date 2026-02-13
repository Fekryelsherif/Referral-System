<?php

namespace App\Contracts\Services;
use App\Contracts\Base\ServiceInterface;

interface CustomerServiceInterface extends ServiceInterface
{
    // customer summary
    public function customerSummary(int $customer_id): array;

}
