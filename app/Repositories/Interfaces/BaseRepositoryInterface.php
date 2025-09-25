<?php

namespace App\Repositories\Interfaces;

interface BaseRepositoryInterface
{
    public function fetchAll(array $filterable = [], array $with = []): object;

    public function fetch(int|string $id, array $with = []): object;

    public function fetchBy(string $column, int|string $value, array $with = []): object;

    public function updateOrStore(array $match, array $data): object;

    public function fetchOrStore(array $data): object;

    public function store(array $data): object;

    public function save(object $model, array $data): object;

    public function update(array $data, int|string $id): object;

    public function insert(array $data): bool;

    public function delete(int|string $id): void;

    public function bulkDelete(array $ids): int;

    public function restore(int|string $id): object;

    public function bulkRestore(array $ids): int;

    public function get(mixed $id, array $with = [], array $tags = []): mixed;

    public function getBy(
        string $column,
        mixed $value,
        array $with = [],
        bool $multiple = false
    ): mixed;

    public function sync(
        object $model,
        string $relation,
        mixed $attributes,
        bool $detaching = true
    ): object;

    public function bulkUpdate(array $conditions, array $data): int;
}
