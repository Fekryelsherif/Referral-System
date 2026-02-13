<?php

namespace App\Contracts\Base;

interface RepositoryInterface
{
    public function findById(int $id);

    public function findAll(array $filters = []);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(int $id): void;
}