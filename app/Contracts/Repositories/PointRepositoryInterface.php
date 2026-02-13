<?php

namespace App\Contracts\Repositories;

use App\Contracts\Base\RepositoryInterface;

interface PointRepositoryInterface extends RepositoryInterface
{
    public function incrementTotalPoints(int $customerId, int $points): void;
}