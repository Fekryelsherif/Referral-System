<?php

namespace App\Services;

use App\Contracts\Services\ReferralPointRuleServiceInterface;
use App\Contracts\Repositories\ReferralPointRuleRepositoryInterface;
use RuntimeException;

class ReferralPointRuleService implements ReferralPointRuleServiceInterface
{
    protected ReferralPointRuleRepositoryInterface $repository;

    public function __construct(ReferralPointRuleRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function list(): array
    {
        return $this->repository->findAll()->toArray();
    }

    public function show(int $id): array
    {
        $rule = $this->repository->findById($id);

        if (!$rule) {
            throw new RuntimeException('قاعدة النقاط غير موجودة');
        }

        return $rule->toArray();
    }

    public function create(array $data): array
    {
        $existing = $this->repository->getByLevel($data['level'] ?? null);

        if ($existing) {
            throw new RuntimeException('قاعدة النقاط لهذا المستوى موجودة بالفعل');
        }

        return $this->repository->create($data)->toArray();
    }

    public function update(int $id, array $data): array
    {
        $rule = $this->repository->findById($id);

        if (!$rule) {
            throw new RuntimeException('قاعدة النقاط غير موجودة');
        }

        $rule->update($data);

        return $rule->toArray();
    }

    public function delete(int $id): void
    {
        $rule = $this->repository->findById($id);

        if (!$rule) {
            throw new RuntimeException('قاعدة النقاط غير موجودة');
        }

        $rule->delete();
    }
}
