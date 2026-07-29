<!DOCTYPE html>
<html>
<head>
    <title>Tạo bài viết</title>
    <style>
        .error { color: red; }
        input, textarea { display: block; margin: 5px 0 10px; width: 300px; }
        button { margin-top: 10px; }
    </style>
</head>
<body>
    <h1>Tạo bài viết mới</h1>

    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Tiêu đề</label>
        <input type="text" name="title" value="{{ old('title') }}">
        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Nội dung</label>
        <textarea name="body" rows="5">{{ old('body') }}</textarea>
        @error('body')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Ảnh minh hoạ (tuỳ chọn)</label>
        <input type="file" name="image" accept=".jpg,.jpeg,.png">
        @error('image')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Lưu</button>
    </form>

    <a href="{{ route('articles.index') }}">Quay lại danh sách</a>
</body>
</html>