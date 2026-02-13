<?php

namespace App\Contracts\Repositories;

use App\Contracts\Base\RepositoryInterface;
use Illuminate\Support\Collection;

interface ReferralRepositoryInterface extends RepositoryInterface
{
    public function getAncestors(int $customerId): Collection;

    public function getDescendants(int $customerId): Collection;

    public function existsPath(int $ancestorId, int $descendantId): bool;
}