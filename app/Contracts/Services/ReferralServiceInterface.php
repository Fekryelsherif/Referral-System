<?php

namespace App\Contracts\Services;

use App\Contracts\Base\ServiceInterface;

interface ReferralServiceInterface extends ServiceInterface
{
    public function attachReferral(
        int $referrerCustomerId,
        int $newCustomerId
    ): void;
}