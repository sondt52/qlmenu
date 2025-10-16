@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Danh sách món ăn</h1>

<div class="mb-4">
    <form method="get" action="{{ route('menu-items.index') }}">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Tìm theo tên/mô tả">
        <select name="category_id">
            <option value="">-- Tất cả danh mục --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(($filters['category_id'] ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="is_available">
            <option value="">-- Tình trạng --</option>
            <option value="1" @selected(($filters['is_available'] ?? '')==='1')>Đang bán</option>
            <option value="0" @selected(($filters['is_available'] ?? '')==='0')>Tạm ngưng</option>
        </select>
        <button type="submit">Lọc</button>
        <a href="{{ route('menu-items.create') }}">+ Thêm món</a>
    </form>
    </div>

<table class="w-full border" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Danh mục</th>
            <th>Giá</th>
            <th>Trạng thái</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    @foreach($menuItems as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td><a href="{{ route('menu-items.show', $item) }}">{{ $item->name }}</a></td>
            <td>{{ $item->category?->name }}</td>
            <td>{{ number_format($item->price) }} đ</td>
            <td>{{ $item->is_available ? 'Đang bán' : 'Tạm ngưng' }}</td>
            <td>
                <a href="{{ route('menu-items.edit', $item) }}">Sửa</a>
                <form method="post" action="{{ route('menu-items.destroy', $item) }}" style="display:inline">
                    @csrf
                    @method('delete')
                    <button type="submit" onclick="return confirm('Xóa món này?')">Xóa</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="mt-4">
    {{ $menuItems->links() }}
    </div>
@endsection


