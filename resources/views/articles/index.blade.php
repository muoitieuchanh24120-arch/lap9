<!DOCTYPE html>
<html>
<head>
    <title>Danh sách bài viết</title>
    <style>
        .alert-success { color: green; }
        table { border-collapse: collapse; width: 100%; }
        td, th { border: 1px solid #ddd; padding: 8px; text-align: left; }
        img { max-width: 80px; height: auto; }
        .pagination { margin-top: 10px; }
    </style>
</head>
<body>
    <h1>Danh sách bài viết</h1>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('articles.create') }}">Tạo bài viết mới</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Ảnh</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($articles as $article)
            <tr>
                <td>{{ $article->id }}</td>
                <td>{{ $article->title }}</td>
                <td>
                    @if($article->image_path)
                        <img src="{{ asset('storage/' . $article->image_path) }}" alt="Ảnh bài viết">
                    @else
                        <span>Không có ảnh</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('articles.show', $article) }}">Xem</a> |
                    <a href="{{ route('articles.edit', $article) }}">Sửa</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $articles->links() }}
</body>
</html>