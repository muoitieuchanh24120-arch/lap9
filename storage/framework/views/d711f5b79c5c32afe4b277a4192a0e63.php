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

    <?php if(session('success')): ?>
        <div class="alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <a href="<?php echo e(route('articles.create')); ?>">Tạo bài viết mới</a>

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
            <?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($article->id); ?></td>
                <td><?php echo e($article->title); ?></td>
                <td>
                    <?php if($article->image_path): ?>
                        <img src="<?php echo e(asset('storage/' . $article->image_path)); ?>" alt="Ảnh bài viết">
                    <?php else: ?>
                        <span>Không có ảnh</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="<?php echo e(route('articles.show', $article)); ?>">Xem</a> |
                    <a href="<?php echo e(route('articles.edit', $article)); ?>">Sửa</a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <?php echo e($articles->links()); ?>

</body>
</html><?php /**PATH /home/blackhat/job/Lavarel/Lab01_Framework/resources/views/articles/index.blade.php ENDPATH**/ ?>