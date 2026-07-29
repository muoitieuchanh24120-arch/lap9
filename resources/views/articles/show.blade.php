<!DOCTYPE html>
<html>
<head>
    <title>Chi tiết bài viết</title>
    <style>
        .image { max-width: 300px; height: auto; }
    </style>
</head>
<body>
    <h1>{{ $article->title }}</h1>

    @if($article->image_path)
        <div>
            <img src="{{ asset('storage/' . $article->image_path) }}" alt="Ảnh bài viết" class="image">
        </div>
    @endif

    <div>
        <p>{{ $article->body }}</p>
    </div>

    <a href="{{ route('articles.index') }}">Quay lại danh sách</a>
</body>
</html>