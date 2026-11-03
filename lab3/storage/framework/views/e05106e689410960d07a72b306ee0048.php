<?php if($paginator->hasPages()): ?>
<nav class="pagination" aria-label="Сторінки каталогу">
  <?php if($paginator->onFirstPage()): ?>
    <span class="pagination__item pagination__item--disabled">← Назад</span>
  <?php else: ?>
    <a class="pagination__item" href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev">← Назад</a>
  <?php endif; ?>

  <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if(is_string($element)): ?>
      <span class="pagination__item pagination__item--disabled"><?php echo e($element); ?></span>
    <?php endif; ?>
    <?php if(is_array($element)): ?>
      <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($page == $paginator->currentPage()): ?>
          <span class="pagination__item pagination__item--active" aria-current="page"><?php echo e($page); ?></span>
        <?php else: ?>
          <a class="pagination__item" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  <?php if($paginator->hasMorePages()): ?>
    <a class="pagination__item" href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next">Далі →</a>
  <?php else: ?>
    <span class="pagination__item pagination__item--disabled">Далі →</span>
  <?php endif; ?>
</nav>
<?php endif; ?>
<?php /**PATH /app/resources/views/vendor/pagination/catalog.blade.php ENDPATH**/ ?>