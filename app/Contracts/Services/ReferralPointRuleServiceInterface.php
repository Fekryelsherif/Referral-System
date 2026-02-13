<?php

namespace App\Contracts\Services;

use App\Contracts\Base\ServiceInterface;

interface ReferralPointRuleServiceInterface extends ServiceInterface
{
    public function list(): array;

    public function create(array $data): array  ;

    public function update(int $id, array $data): array ;

    public function delete(int $id): void;

    public function show(int $id): array ;
}
