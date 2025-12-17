<?php

namespace App\Repositories;

use Illuminate\Container\Container as Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

abstract class BaseRepository
{
    /**
     * @var Application
     */
    private Application $app;

    /**
     * @var Model
     */
    protected Model $model;

    /**
     * BaseRepository constructor.
     */
    public function __construct(Application $app)
    {
        $this->app = $app;
        $this->makeModel();
    }

    /**
     * Specify Model class name
     */
    abstract public function model(): string;

    /**
     * Get searchable fields
     */
    abstract public function getFieldsSearchable(): array;

    /**
     * Create model instance
     */
    public function makeModel(): Model
    {
        $model = $this->app->make($this->model());

        if (!$model instanceof Model) {
            throw new \Exception(
                "Class {$this->model()} must be an instance of Illuminate\\Database\\Eloquent\\Model"
            );
        }

        return $this->model = $model;
    }

    /**
     * Get all records
     */
    public function all(
        array $search = [],
        int $skip = null,
        int $limit = null
    ): Collection {
        $query = $this->model->newQuery();

        foreach ($search as $field => $value) {
            if (in_array($field, $this->getFieldsSearchable())) {
                $query->where($field, $value);
            }
        }

        if (!is_null($skip)) {
            $query->skip($skip);
        }

        if (!is_null($limit)) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Find record by id
     */
    public function find(int|string $id): ?Model
    {
        return $this->model->find($id);
    }

    /**
     * Create new record
     */
    public function create(array $input): Model
    {
        return $this->model->create($input);
    }

    /**
     * Update record
     */
    public function update(array $input, int|string $id): ?Model
    {
        $model = $this->find($id);

        if ($model) {
            $model->fill($input);
            $model->save();
        }

        return $model;
    }

    /**
     * Delete record
     */
    public function delete(int|string $id): bool
    {
        $model = $this->find($id);

        return $model ? (bool) $model->delete() : false;
    }
}
