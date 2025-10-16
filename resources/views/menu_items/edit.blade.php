@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Sửa món ăn</h1>

<form method="post" action="{{ route('menu-items.update', $menuItem) }}">
    @csrf
    @method('put')
    @include('menu_items.partials.form', ['menuItem' => $menuItem])
    <button type="submit">Cập nhật</button>
    <a href="{{ route('menu-items.index') }}">Hủy</a>
</form>
@endsection


