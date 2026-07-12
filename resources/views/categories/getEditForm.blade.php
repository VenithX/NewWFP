<form method="POST" action="{{ route('categories.update', $category->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Category Name</label>
        <input type="text" name="name" class="form-control" value="{{ $category->category_name }}">
    </div>

    <div class="mb-3">
        @if($category->image)
        <img src="{{ asset('storage/' . $category->image) }}"
            style="width:120px;height:120px;object-fit:cover;"
            class="rounded border d-block mb-2">
        @endif
        <label>Image (kosongkan jika tidak diubah)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>