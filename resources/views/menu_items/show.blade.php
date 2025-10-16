@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Chi tiết món ăn</h1>

<p><strong>Tên:</strong> {{ $menuItem->name }}</p>
<p><strong>Danh mục:</strong> {{ $menuItem->category?->name }}</p>
<p><strong>Giá:</strong> {{ number_format($menuItem->price) }} đ</p>
<p><strong>Trạng thái:</strong> {{ $menuItem->is_available ? 'Đang bán' : 'Tạm ngưng' }}</p>
<p><strong>Mô tả:</strong> {{ $menuItem->description }}</p>

<a href="{{ route('menu-items.edit', $menuItem) }}">Sửa</a>
<a href="{{ route('menu-items.index') }}">Quay lại</a>
@endsection


