<?php

namespace App\Repositories;

use App\Contracts\Repositories\ReferralRepositoryInterface;
use App\Models\ReferralPath;
use Illuminate\Support\Collection;

class ReferralRepository extends BaseRepository implements ReferralRepositoryInterface
{
    public function __construct(ReferralPath $path)
    {
        parent::__construct($path);
    }

    public function getAncestors(int $customerId): Collection
    {
        return $this->model
            ->where('ancestor_id', $customerId)
            ->get();
    }

    public function getDescendants(int $customerId): Collection
    {
        return $this->model
            ->where('descendant_id', $customerId)
            ->get();
    }

    public function existsPath(int $ancestorId, int $descendantId): bool
    {
        return $this->model
            ->where('ancestor_id', $ancestorId)
            ->where('descendant_id', $descendantId)
            ->exists();
    }

    public function create(array $data)
{
    return $this->model->firstOrCreate(
        [
            'ancestor_id'   => $data['ancestor_id'],
            'descendant_id' => $data['descendant_id'],
        ],
        [
            'level' => $data['level'],
        ]
    );
}

}