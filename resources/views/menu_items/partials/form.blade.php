@php($item = $menuItem)

<div>
    <label>Danh mục</label>
    <select name="category_id" required>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(old('category_id', $item->category_id ?? '')==$cat->id)>{{ $cat->name }}</option>
        @endforeach
    </select>
    @error('category_id')<div class="text-red-600">{{ $message }}</div>@enderror
</div>

<div>
    <label>Tên món</label>
    <input type="text" name="name" value="{{ old('name', $item->name ?? '') }}" required>
    @error('name')<div class="text-red-600">{{ $message }}</div>@enderror
</div>

<div>
    <label>Slug (tùy chọn)</label>
    <input type="text" name="slug" value="{{ old('slug', $item->slug ?? '') }}">
    @error('slug')<div class="text-red-600">{{ $message }}</div>@enderror
</div>

<div>
    <label>Giá (đ)</label>
    <input type="number" name="price" value="{{ old('price', $item->price ?? 0) }}" min="0" step="1" required>
    @error('price')<div class="text-red-600">{{ $message }}</div>@enderror
</div>

<div>
    <label>Giảm giá (%)</label>
    <input type="number" name="discount_percent" value="{{ old('discount_percent', $item->discount_percent ?? 0) }}" min="0" max="100" step="1">
    @error('discount_percent')<div class="text-red-600">{{ $message }}</div>@enderror
</div>

<div>
    <label>Thời gian chuẩn bị (phút)</label>
    <input type="number" name="preparation_minutes" value="{{ old('preparation_minutes', $item->preparation_minutes ?? 0) }}" min="0" step="1">
    @error('preparation_minutes')<div class="text-red-600">{{ $message }}</div>@enderror
</div>

<div>
    <label>Đang bán</label>
    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', ($item->is_available ?? true))==true)>
    @error('is_available')<div class="text-red-600">{{ $message }}</div>@enderror
</div>

<div>
    <label>Mô tả</label>
    <textarea name="description">{{ old('description', $item->description ?? '') }}</textarea>
    @error('description')<div class="text-red-600">{{ $message }}</div>@enderror
</div>


