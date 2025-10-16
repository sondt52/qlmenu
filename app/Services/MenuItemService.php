<?php

namespace App\Services;

use App\Models\MenuItem;
use App\Repositories\MenuItemRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class MenuItemService
{
    public function __construct(private readonly MenuItemRepositoryInterface $repository)
    {
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $filters);
    }

    public function all(array $filters = []): Collection
    {
        return $this->repository->all($filters);
    }

    public function findOrFail(int $id): MenuItem
    {
        return $this->repository->findOrFail($id);
    }

    public function create(array $attributes): MenuItem
    {
        return $this->repository->create($attributes);
    }

    public function update(MenuItem $menuItem, array $attributes): MenuItem
    {
        return $this->repository->update($menuItem, $attributes);
    }

    public function delete(MenuItem $menuItem): void
    {
        $this->repository->delete($menuItem);
    }
}


