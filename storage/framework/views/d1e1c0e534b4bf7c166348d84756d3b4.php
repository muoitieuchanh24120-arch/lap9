<!DOCTYPE html>
<html>
<head>
    <title>Chi tiết bài viết</title>
    <style>
        .image { max-width: 300px; height: auto; }
    </style>
</head>
<body>
    <h1><?php echo e($article->title); ?></h1>

    <?php if($article->image_path): ?>
        <div>
            <img src="<?php echo e(asset('storage/' . $article->image_path)); ?>" alt="Ảnh bài viết" class="image">
        </div>
    <?php endif; ?>

    <div>
        <p><?php echo e($article->body); ?></p>
    </div>

    <a href="<?php echo e(route('articles.index')); ?>">Quay lại danh sách</a>
</body>
</html><?php /**PATH /home/blackhat/job/Lavarel/Lab01_Framework/resources/views/articles/show.blade.php ENDPATH**/ ?>