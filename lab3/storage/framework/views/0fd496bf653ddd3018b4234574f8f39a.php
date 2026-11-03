<?php $__env->startSection('title', 'Книгарня'); ?>

<?php $__env->startSection('content'); ?>
<section class="service-hero">
  <div>
    <p class="eyebrow"><?php echo e($total); ?> видань у добірці</p>
    <h1 class="service-hero__title">Знайдіть історію<br /><em>для себе.</em></h1>
  </div>
  <div class="service-hero__summary">
    <p>Кожна картка містить стан, формат отримання та основні бібліографічні дані.</p>
    <strong>Осінь / 2026</strong>
  </div>
</section>

<div class="service-layout">
  <aside class="service-sidebar">
    <p class="service-sidebar__title">Розділи</p>
    <nav class="category-nav" aria-label="Категорії каталогу">
      <a class="category-nav__item <?php echo e($filters->category === null ? 'category-nav__item--active' : ''); ?>"
         href="<?php echo e(route('catalog.index')); ?>">Усі книги <span><?php echo e($total); ?></span></a>
      <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a class="category-nav__item <?php echo e($filters->category === $category->name ? 'category-nav__item--active' : ''); ?>"
           href="<?php echo e(route('catalog.index', ['category' => $category->name])); ?>">
          <?php echo e($category->name); ?> <span><?php echo e($category->products_count); ?></span>
        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>
    <div class="service-sidebar__help">
      <strong>Маєте книгу, якою готові поділитися?</strong>
      <p>Запропонуйте її для продажу та знайдіть нового читача.</p>
      <a href="mailto:author@example.com">Додати книгу →</a>
    </div>
  </aside>

  <section class="service-results">
    <form class="service-filters" action="<?php echo e(route('catalog.index')); ?>" method="get">
      <label class="field">
        <span class="field__label">Пошук</span>
        <input class="field__control" type="search" name="q" maxlength="100"
               value="<?php echo e(old('q', $filters->q)); ?>" placeholder="Назва або опис" />
        <?php $__errorArgs = ['q'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="field__error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </label>

      <label class="field">
        <span class="field__label">Категорія</span>
        <select class="field__control" name="category">
          <option value="">Усі категорії</option>
          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($category->name); ?>" <?php if(old('category', $filters->category) === $category->name): echo 'selected'; endif; ?>>
              <?php echo e($category->name); ?>

            </option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="field__error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </label>

      <label class="field">
        <span class="field__label">Спосіб угоди</span>
        <select class="field__control" name="operation">
          <option value="">Усі способи</option>
          <?php $__currentLoopData = $operations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($operation); ?>" <?php if(old('operation', $filters->operation) === $operation): echo 'selected'; endif; ?>>
              <?php echo e($operation); ?>

            </option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['operation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="field__error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </label>

      <label class="field">
        <span class="field__label">Сортування</span>
        <select class="field__control" name="sort">
          <option value="newest" <?php if(old('sort', $filters->sort) === 'newest'): echo 'selected'; endif; ?>>Спочатку нові</option>
          <option value="price_asc" <?php if(old('sort', $filters->sort) === 'price_asc'): echo 'selected'; endif; ?>>Від дешевших</option>
          <option value="price_desc" <?php if(old('sort', $filters->sort) === 'price_desc'): echo 'selected'; endif; ?>>Від дорожчих</option>
        </select>
        <?php $__errorArgs = ['sort'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="field__error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </label>

      <label class="field">
        <span class="field__label">На сторінці</span>
        <select class="field__control" name="per_page">
          <?php $__currentLoopData = [9, 12, 24]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($size); ?>" <?php if((int) old('per_page', $filters->perPage) === $size): echo 'selected'; endif; ?>><?php echo e($size); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['per_page'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="field__error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </label>

      <div class="service-filters__actions">
        <button class="button" type="submit">Знайти</button>
        <a class="text-link" href="<?php echo e(route('catalog.index')); ?>">Скинути фільтри</a>
      </div>
    </form>

    <div class="service-toolbar">
      <p>Показано <?php echo e($products->count()); ?> з <?php echo e($products->total()); ?></p>
    </div>

    <?php if($products->isEmpty()): ?>
      <div class="empty-state">
        <p class="empty-state__title">Нічого не знайдено</p>
        <a class="text-link" href="<?php echo e(route('catalog.index')); ?>">Скинути фільтри</a>
      </div>
    <?php else: ?>
      <div class="service-catalog">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if (isset($component)) { $__componentOriginal6adbfcb3bd445741456451d8098a87e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6adbfcb3bd445741456451d8098a87e8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.catalog-card','data' => ['item' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('catalog-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['item' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6adbfcb3bd445741456451d8098a87e8)): ?>
<?php $attributes = $__attributesOriginal6adbfcb3bd445741456451d8098a87e8; ?>
<?php unset($__attributesOriginal6adbfcb3bd445741456451d8098a87e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6adbfcb3bd445741456451d8098a87e8)): ?>
<?php $component = $__componentOriginal6adbfcb3bd445741456451d8098a87e8; ?>
<?php unset($__componentOriginal6adbfcb3bd445741456451d8098a87e8); ?>
<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <?php echo e($products->links('vendor.pagination.catalog')); ?>

    <?php endif; ?>
  </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/resources/views/catalog/index.blade.php ENDPATH**/ ?>