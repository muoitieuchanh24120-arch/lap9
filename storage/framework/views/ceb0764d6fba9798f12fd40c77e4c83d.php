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

    <form action="<?php echo e(route('articles.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <label>Tiêu đề</label>
        <input type="text" name="title" value="<?php echo e(old('title')); ?>">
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
        <textarea name="body" rows="5"><?php echo e(old('body')); ?></textarea>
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

        <label>Tags (tuỳ chọn)</label>
        <input type="text" name="tags" value="<?php echo e(old('tags')); ?>">
        <?php $__errorArgs = ['tags'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <button type="submit">Lưu</button>
    </form>

    <a href="<?php echo e(route('articles.index')); ?>">Quay lại danh sách</a>
</body>
</html><?php /**PATH /home/blackhat/job/Lavarel/Lab01_Framework/resources/views/articles/create.blade.php ENDPATH**/ ?>