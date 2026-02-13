<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Contracts\Services\ReferralServiceInterface;
use App\Contracts\Repositories\{
    ReferralRepositoryInterface,
    CustomerRepositoryInterface
};
use InvalidArgumentException;

class ReferralService implements ReferralServiceInterface
{
    protected ReferralRepositoryInterface $referralRepository;
    protected CustomerRepositoryInterface $customerRepository;

    public function __construct(
        ReferralRepositoryInterface $referralRepository,
        CustomerRepositoryInterface $customerRepository
    ) {
        $this->referralRepository = $referralRepository;
        $this->customerRepository = $customerRepository;
    }

    /**
     * Attach a new customer under a referrer
     */
    public function attachReferral(
        int $referrerCustomerId,
        int $newCustomerId
    ): void {
        if ($referrerCustomerId === $newCustomerId) {
            throw new InvalidArgumentException('لا يمكن للعميل أن يكون نفسه.');
        }

        DB::transaction(function () use ($referrerCustomerId, $newCustomerId) {


            if ($this->referralRepository->existsPath($newCustomerId, $referrerCustomerId)) {
                throw new InvalidArgumentException('الدعوة الدائرية غير مسموح بها.');
            }


            $this->referralRepository->create([
                'ancestor_id'   => $referrerCustomerId,
                'descendant_id' => $newCustomerId,
                'level'         => 1,
            ]);


            $ancestors = $this->referralRepository
                ->getAncestors($referrerCustomerId);


            foreach ($ancestors as $ancestor) {
                $this->referralRepository->create([
                    'ancestor_id'   => $ancestor->ancestor_id,
                    'descendant_id' => $newCustomerId,
                    'level'         => $ancestor->level + 1,
                ]);
            }
        });
    }
}
