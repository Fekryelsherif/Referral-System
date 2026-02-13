<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Contracts\Services\PointServiceInterface;
use App\Contracts\Repositories\{
    ReferralRepositoryInterface,
    PointRepositoryInterface
};
use App\Models\{
    ReferralPointRule,
    PointLog,
    CustomerPoint
};
use RuntimeException;

class PointService implements PointServiceInterface
{
    protected ReferralRepositoryInterface $referralRepository;
    protected PointRepositoryInterface $pointRepository;

    public function __construct(
        ReferralRepositoryInterface $referralRepository,
        PointRepositoryInterface $pointRepository
    ) {
        $this->referralRepository = $referralRepository;
        $this->pointRepository = $pointRepository;
    }

    public function distributePoints(int $sourceCustomerId): void
    {
        DB::transaction(function () use ($sourceCustomerId) {

            $paths = $this->referralRepository->getAncestors($sourceCustomerId);

            if ($paths->isEmpty()) {
                return;
            }

            foreach ($paths as $path) {

                $points = $this->resolvePointsForLevel($path->level);

                if ($points <= 0) {
                    continue;
                }

                $this->ensureCustomerPointExists($path->ancestor_id);

                $this->pointRepository
                    ->incrementTotalPoints($path->ancestor_id, $points);

                PointLog::create([
                    'customer_id'        => $path->ancestor_id,
                    'source_customer_id' => $sourceCustomerId,
                    'level'              => $path->level,
                    'points'             => $points,
                ]);
            }
        });
    }

    protected function resolvePointsForLevel(int $level): int
    {
        $rule = ReferralPointRule::where('level', $level)->first();

        if ($rule) {
            return $rule->points;
        }

        $fallback = ReferralPointRule::whereNull('level')->first();

        return $fallback ? $fallback->points : 0;
    }

    protected function ensureCustomerPointExists(int $customerId): void
    {
        CustomerPoint::firstOrCreate(
            ['customer_id' => $customerId],
            ['total_points' => 0]
        );
    }
}