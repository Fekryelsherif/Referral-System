<?php

namespace App\Repositories;

use App\Contracts\Repositories\ReferralPointRuleRepositoryInterface;
use App\Models\ReferralPointRule;

class ReferralPointRuleRepository extends BaseRepository implements ReferralPointRuleRepositoryInterface
{
    public function __construct(ReferralPointRule $rule)
    {
        parent::__construct($rule);
    }

    public function getByLevel(?int $level)
    {
        return $this->model
            ->where('level', $level)
            ->first();
    }
}