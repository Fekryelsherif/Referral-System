<?php

namespace App\Contracts\Services;

use App\Contracts\Base\ServiceInterface;

interface PointServiceInterface extends ServiceInterface
{
    public function distributePoints(int $sourceCustomerId): void;
}