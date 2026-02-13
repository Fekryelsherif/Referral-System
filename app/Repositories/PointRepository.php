<?php

namespace App\Repositories;

use App\Contracts\Repositories\PointRepositoryInterface;
use App\Models\CustomerPoint;
use RuntimeException;

class PointRepository extends BaseRepository implements PointRepositoryInterface
{
    public function __construct(CustomerPoint $point)
    {
        parent::__construct($point);
    }

     public function incrementTotalPoints(int $customerId, int $points): void
    {
        $updated = $this->model
            ->where('customer_id', $customerId)
            ->increment('total_points', $points);

        if ($updated === 0) {
            throw new RuntimeException('فشل تحديث نقاط العميل');
        }
    }
}