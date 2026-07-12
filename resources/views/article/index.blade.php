@extends('layouts.adminlte4')
@section('title', 'Artikel')
@section('sidebar-artikel', 'active')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Daftar Artikel</h1>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div id="ajax-alert"></div>

    @can('create-permission', Auth::user())
    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalCreate">
        + New Article
    </button>
    @endcan

    <hr>
    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                placeholder="Cari artikel..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>
    </form>

    <div class="row" id="articles-list">
        @foreach ($articles as $article)
        <div class="col-md-4 mb-4" id="card_article_{{ $article->id }}">
            <div class="card shadow-sm h-100">
                <a href="{{ route('article.show', $article->id) }}" class="text-decoration-none">
                    @if ($article->image_url)
                    <img src="{{ asset('storage/' . $article->image_url) }}" class="card-img-top" style="height:200px; object-fit:cover;">
                    @else
                    <div class="card-img-top bg-secondary text-white d-flex align-items-center justify-content-center" style="height:200px;">
                        No Image
                    </div>
                    @endif
                </a>

                <div class="card-body d-flex flex-column">
                    <a href="{{ route('article.show', $article->id) }}" class="text-decoration-none text-dark">
                        <h5 class="fw-bold" id="td_title_{{ $article->id }}">{{ $article->title }}</h5>
                    </a>
                    <small class="text-muted mb-2">{{ $article->author->name ?? 'Unknown' }}</small>
                    <p class="card-text" id="td_content_{{ $article->id }}">{{ Str::limit($article->content, 50) }}</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <small class="text-muted">{{ $article->created_at->format('d M Y') }}</small>
                        <a href="{{ route('article.show', $article->id) }}" class="btn btn-sm btn-primary">
                            Baca Selengkapnya →
                        </a>
                    </div>
                    @can('update-permission', Auth::user())
                    <div class="mt-2 d-flex gap-2">
                        <a href="#modalEditA" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                            onclick="getEditForm('{{ $article->id }}')">Edit</a>
                        @can('delete-permission', Auth::user())
                        <a href="#" class="btn btn-sm btn-danger"
                            onclick="if(confirm('Hapus artikel ini?')) deleteDataRemove('{{ $article->id }}')">Delete</a>
                        @endcan
                    </div>
                    @endcan
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Modal Create --}}
    <div class="modal fade" id="modalCreate" tabindex="-1" role="basic">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New Article</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('article.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" name="title" id="create_title" class="form-control" placeholder="Article title" required>
                        </div>
                        <div class="mb-3">
                            <label>Content</label>
                            <textarea name="content" id="create_content" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Image</label>
                            <input type="file" name="image" id="create_image" class="form-control" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" id="create_status" class="form-select">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div class="modal fade" id="modalEditA" tabindex="-1" role="basic">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Article</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalContent"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('script')
<script>
    function getEditForm(id) {
        $.ajax({
            type: 'POST',
            url: '{{ route("article.getEditForm") }}',
            data: {
                '_token': '{{ csrf_token() }}',
                'id': id
            },
            success: function(data) {
                $('#modalContent').html(data.msg);
            }
        });
    }

    function deleteDataRemove(id) {
        $.ajax({
            type: 'POST',
            url: '{{ route("articles.deleteData") }}',
            data: {
                '_token': '{{ csrf_token() }}',
                'id': id
            },
            success: function(data) {
                if (data.status == "oke") {
                    $('#card_article_' + id).remove();
                }
            }
        });
    }
</script>
@endpush