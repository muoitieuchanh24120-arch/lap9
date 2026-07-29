<!DOCTYPE html>
<html>
<head>
    <title>Sửa bài viết</title>
    <style>
        .error { color: red; }
        input, textarea { display: block; margin: 5px 0 10px; width: 300px; }
        button { margin-top: 10px; }
        .current-image { max-width: 150px; height: auto; }
    </style>
</head>
<body>
    <h1>Sửa bài viết</h1>

    <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Tiêu đề</label>
        <input type="text" name="title" value="{{ old('title', $article->title) }}">
        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Nội dung</label>
        <textarea name="body" rows="5">{{ old('body', $article->body) }}</textarea>
        @error('body')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Ảnh minh hoạ (tuỳ chọn)</label>
        <input type="file" name="image" accept=".jpg,.jpeg,.png">
        @error('image')
            <div class="error">{{ $message }}</div>
        @enderror

        @if($article->image_path)
            <div>
                <p>Ảnh hiện tại:</p>
                <img src="{{ asset('storage/' . $article->image_path) }}" alt="Ảnh hiện tại" class="current-image">
            </div>
        @endif

        <button type="submit">Cập nhật</button>
    </form>

    <a href="{{ route('articles.index') }}">Quay lại danh sách</a>
</body>
</html>