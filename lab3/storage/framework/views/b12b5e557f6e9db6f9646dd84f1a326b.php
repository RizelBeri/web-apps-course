<?php $__env->startSection('title', '404'); ?>

<?php $__env->startSection('content'); ?>
<section class="status-page">
    <p class="status-page__code" aria-hidden="true">404</p>
    <div>
      <p class="eyebrow">Сторінку загублено між полицями</p>
      <h1 class="status-page__title">Такої книги тут немає.</h1>
      <p class="status-page__text">
        Перевірте адресу або поверніться до актуальної добірки.
      </p>
      <a class="button" href="<?php echo e(route('home')); ?>">До книгарні</a>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/resources/views/errors/404.blade.php ENDPATH**/ ?>