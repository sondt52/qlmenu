<?php

namespace App\Repositories;

use App\Models\MenuItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface MenuItemRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;

    public function all(array $filters = []): Collection;

    public function findOrFail(int $id): MenuItem;

    public function create(array $attributes): MenuItem;

    public function update(MenuItem $menuItem, array $attributes): MenuItem;

    public function delete(MenuItem $menuItem): void;
}


