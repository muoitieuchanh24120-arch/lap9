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

    <form action="<?php echo e(route('articles.update', $article->id)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <label>Tiêu đề</label>
        <input type="text" name="title" value="<?php echo e(old('title', $article->title)); ?>">
        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Nội dung</label>
        <textarea name="body" rows="5"><?php echo e(old('body', $article->body)); ?></textarea>
        <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Ảnh minh hoạ (tuỳ chọn)</label>
        <input type="file" name="image" accept=".jpg,.jpeg,.png">
        <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <?php if($article->image_path): ?>
            <div>
                <p>Ảnh hiện tại:</p>
                <img src="<?php echo e(asset('storage/' . $article->image_path)); ?>" alt="Ảnh hiện tại" class="current-image">
            </div>
        <?php endif; ?>

        <button type="submit">Cập nhật</button>
    </form>

    <a href="<?php echo e(route('articles.index')); ?>">Quay lại danh sách</a>
</body>
</html><?php /**PATH /home/blackhat/job/Lavarel/Lab01_Framework/resources/views/articles/edit.blade.php ENDPATH**/ ?>