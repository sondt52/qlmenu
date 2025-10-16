<?php

namespace App\Repositories\Eloquent;

use App\Models\MenuItem;
use App\Repositories\MenuItemRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class MenuItemRepository implements MenuItemRepositoryInterface
{
    protected function query(array $filters = []): Builder
    {
        $query = MenuItem::query()->with('category');

        if (isset($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (isset($filters['q']) && $filters['q'] !== '') {
            $q = $filters['q'];
            $query->where(function (Builder $sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        if (isset($filters['is_available'])) {
            $query->where('is_available', (bool) $filters['is_available']);
        }

        return $query->orderByDesc('id');
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->query($filters)->paginate($perPage)->withQueryString();
    }

    public function all(array $filters = []): Collection
    {
        return $this->query($filters)->get();
    }

    public function findOrFail(int $id): MenuItem
    {
        return MenuItem::with('category')->findOrFail($id);
    }

    public function create(array $attributes): MenuItem
    {
        return MenuItem::create($attributes);
    }

    public function update(MenuItem $menuItem, array $attributes): MenuItem
    {
        $menuItem->update($attributes);
        return $menuItem->refresh();
    }

    public function delete(MenuItem $menuItem): void
    {
        $menuItem->delete();
    }
}


