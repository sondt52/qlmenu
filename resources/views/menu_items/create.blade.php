@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Thêm món ăn</h1>

<form method="post" action="{{ route('menu-items.store') }}">
    @csrf
    @include('menu_items.partials.form', ['menuItem' => null])
    <button type="submit">Lưu</button>
    <a href="{{ route('menu-items.index') }}">Hủy</a>
</form>
@endsection


