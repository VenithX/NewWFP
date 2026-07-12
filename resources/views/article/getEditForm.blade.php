<form method="POST" action="{{ route('article.update', $article->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ $article->title }}">
    </div>

    <div class="mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="4">{{ $article->content }}</textarea>
    </div>

    <div class="mb-3">
        @if($article->image_url)
        <img src="{{ asset('storage/' . $article->image_url) }}"
            class="img-fluid rounded mb-2" style="max-height:150px;">
        @endif
        <label>Image (kosongkan jika tidak diubah)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select">
            <option value="draft" {{ $article->status == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ $article->status == 'published' ? 'selected' : '' }}>Published</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>