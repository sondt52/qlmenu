<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Models\MenuItem;
use App\Models\Category;
use App\Services\MenuItemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;

class MenuItemController extends Controller
{
    public function __construct(private readonly MenuItemService $service)
    {
    }

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category_id', 'is_available']);
        $menuItems = $this->service->paginate(15, $filters);
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get(['id','name']);
        return view('menu_items.index', compact('menuItems', 'categories', 'filters'));
    }

    public function create(): View
    {
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get(['id','name']);
        return view('menu_items.create', compact('categories'));
    }

    public function store(StoreMenuItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $this->service->create($data);
        return redirect()->route('menu-items.index')->with('success', 'Tạo món ăn thành công');
    }

    public function show(MenuItem $menuItem): View
    {
        $menuItem->load('category');
        return view('menu_items.show', compact('menuItem'));
    }

    public function edit(MenuItem $menuItem): View
    {
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get(['id','name']);
        return view('menu_items.edit', compact('menuItem', 'categories'));
    }

    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        $data = $request->validated();
        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $this->service->update($menuItem, $data);
        return redirect()->route('menu-items.index')->with('success', 'Cập nhật món ăn thành công');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $this->service->delete($menuItem);
        return redirect()->route('menu-items.index')->with('success', 'Xóa món ăn thành công');
    }
}


