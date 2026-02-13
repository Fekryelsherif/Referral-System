<?php

namespace App\Contracts\Repositories;

use App\Contracts\Base\RepositoryInterface;

interface ReferralPointRuleRepositoryInterface extends RepositoryInterface
{
    public function getByLevel(int $level);
}
