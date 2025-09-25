<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\BaseRepositoryInterface;
use App\Traits\Filterable;

abstract class BaseRepository implements BaseRepositoryInterface
{
    use Filterable;

    public $model;
    public ?string $modelName;
    public ?string $modelKey;
    protected ?string $tableName;

    protected int $perPage = 25;

    /**
     * Initialize class properties
     *
     * @return void
     */
    public function __construct()
    {
        $this->modelName = $this->modelName ?? class_basename($this->model);
        $this->tableName = $this->model->getTable();
        $this->modelKey = $this->modelKey ?? $this->tableName;
    }

    /**
     * Get all data from database
     *
     * @param  array $with
     *
     *
     * @return object
     */
    public function fetchAll(array $filterable = [], array $with = []): object
    {
        $this->validateFiltering($filterable);
        $rows = $this->model::query();

        return $this->getFiltered($rows, $filterable, $with);
    }

    /**
     * Get object or redirect to 404.
     *
     * @param  mixed $id
     * @param  mixed $with
     *
     * @return object
     */
    public function fetch(int|string $id, array $with = []): object
    {
        $rows = $this->model::query();
        if ($with != []) {
            $rows = $rows->with($with);
        }

        return $rows->findOrFail($id);
    }

    /**
     * Fetch by specific column
     *
     * @param string $column
     * @param integer|string $value
     * @param array $with
     * @return object
     */
    public function fetchBy(string $column, int|string $value, array $with = []): object
    {
        $rows = $this->model::query();
        if ($with != []) {
            $rows = $rows->with($with);
        }

        return $rows->where($column, $value)->firstOrFail();
    }

    /**
     * query multiple "and where" queries and return eloquent object.
     *
     * @deprecated This method will be removed in next version.
     *
     * @param  array $conditions
     * @param  array $with
     *
     * @return object
     */
    protected function queryFetch(array $conditions, array $with = []): object
    {
        $rows = $this->model::query()->where($conditions);

        if ($with != []) {
            $rows = $rows->with($with);
        }

        return $rows;
    }

    /**
     * Update or Create
     *
     * @param  array $match
     * @param  array $data
     *
     * @return object
     */
    public function updateOrStore(array $match, array $data): object
    {
        return $this->model->updateOrCreate($match, $data);
    }

    /**
     * fetchOrStore
     *
     * @param  array $data
     *
     * @return object
     */
    public function fetchOrStore(array $data): object
    {
        return $this->model->firstOrCreate($data);
   }

    /**
     * store
     *
     * @param  array $data
     *
     * @return object
     */
    public function store(array $data): object
    {
        return $this->model->create($data)->fresh();
    }

    /**
     * Saves data with current model instance
     *
     * @param  object $model
     * @param  array $data
     *
     * @return object
     */
    public function save(object $model, array $data): object
    {
        $model->fill($data)->save();

        return $model;
    }

    /**
     * Query database with id and update.
     *
     * @param  array $data
     * @param  string|int $id
     *
     * @return object
     */
    public function update(array $data, string|int $id): object
    {
        $updated = $this->model->whereId($id)->firstOrFail();
        $updated->update($data);

        return $updated;
    }

    /**
     * Bulk insert data.
     *
     * @param  array $data
     *
     * @return bool
     */
    public function insert(array $data): bool
    {
        return DB::table($this->tableName)->insert($data);
    }

    /**
     * Query database with id and delete.
     *
     * @param  int|string $id
     *
     * @return void
     */
    public function delete(int|string $id): void
    {
        $this->model::whereId($id)->delete();
    }

    /**
     * Query database with ids and delete. Returns count for deleted ids
     *
     * @param  int|string $ids
     *
     * @return int
     */
    public function bulkDelete(array $ids): int
    {
        return $this->model::whereIn("id", $ids)->delete();
    }

    /**
     * Query database with id and restore.
     *
     * @param  int|string $id
     *
     * @return object
     */
    public function restore(int|string $id): object
    {
        $deleted = $this->model->onlyTrashed()->findOrFail($id);
        $deleted->restore();

        return $deleted;
    }

    /**
     * Query database with ids and bulk restore. Returns count of restored query.
     *
     * @param  array $id
     *
     * @return int
     */
    public function bulkRestore(array $ids): int
    {
        return $this->model::withTrashed()
            ->whereIn("id", $ids)
            ->restore();
    }

    /**
     * Sync relations
     *
     * It does not require any event
     *
     * @param object $model
     * @param string $relation
     * @param mixed $attributes
     * @param boolean $detaching
     *
     * @return object
     */
    public function sync(
        object $model,
        string $relation,
        mixed $attributes,
        bool $detaching = true
    ): object {
        $model->{$relation}()->sync($attributes, $detaching);

        return $model;
    }

    /**
     * Sync relation without detaching.
     *
     * @param object $model
     * @param string $relation
     * @param array $attributes
     *
     * @return object
     */
    public function syncWithoutDetaching(object $model, string $relation, array $attributes): object
    {
        $this->sync($model, $relation, $attributes, false);
        return $model;
    }

    /**
     * Get object
     *
     * @param  mixed $id
     * @param  mixed $with
     *
     * @return object
     */
    public function get(mixed $id, array $with = [], array $tags = []): mixed
    {
        $rows = $this->model::query();
        if ($with != []) {
            $rows = $rows->with($with);
        }

        return $rows->find($id);
    }

    /**
     * Fetch by specific column
     *
     * @param string $column
     * @param mixed $value
     * @param array $with
     * @param boolean $multiple
     * @return mixed
     */
    public function getBy(
        string $column,
        mixed $value,
        array $with = [],
        bool $multiple = false
    ): mixed {
        $rows = $this->model::query();
        if ($with != []) {
            $rows = $rows->with($with);
        }
        if (is_array($value)) {
            $fetched = $rows->whereIn($column, $value);
        } else {
            $fetched = $rows->where($column, $value);
        }
        if ($multiple) {
            $fetched = $rows->get();
        } else {
            $fetched = $rows->first();
        }

        return $fetched;
    }

    /**
     * Query database with condition and update multiple rows.
     *
     * @param array $conditions
     * @param array $data
     * @return int
     */
    public function bulkUpdate(array $conditions, array $data): int
    {
        return $this->model->where($conditions)->update($data);
    }

    // public function upsert(array )
}
