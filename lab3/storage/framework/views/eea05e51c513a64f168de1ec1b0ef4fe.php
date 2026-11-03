<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['item', 'variant' => 'service']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['item', 'variant' => 'service']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $frame = ['first', 'second', 'third'][$item->id % 3];
    $url = route('catalog.show', ['slug' => $item->slug]);
?>

<?php if($variant === 'book'): ?>
<article class="catalog-card book-card">
  <a class="book-card__media atlas-frame" href="<?php echo e($url); ?>"
    ><img
      class="catalog-card__image atlas-frame__image atlas-frame__image--<?php echo e($frame); ?>"
      src="<?php echo e(asset('images/catalog-atlas.png')); ?>"
      alt="<?php echo e($item->title); ?>"
      width="1774"
      height="887"
      loading="lazy"
    /><span class="book-card__badge"><?php echo e($item->status); ?></span></a
  >
  <div class="book-card__body">
    <p class="catalog-card__eyebrow"><?php echo e($item->category->name); ?> · <?php echo e($item->operation); ?></p>
    <h3 class="catalog-card__title"><?php echo e($item->title); ?></h3>
    <p class="catalog-card__description"><?php echo e(implode(' · ', $item->attributes)); ?></p>
    <div class="book-card__footer">
      <strong class="catalog-card__price"><?php echo e(number_format($item->price, 0, ',', ' ')); ?> <?php echo e($item->currency); ?></strong
      ><a class="text-link" href="<?php echo e($url); ?>">До книги →</a>
    </div>
  </div>
</article>
<?php else: ?>
<article class="catalog-card service-card">
  <div class="service-card__media atlas-frame">
    <img
      class="catalog-card__image atlas-frame__image atlas-frame__image--<?php echo e($frame); ?>"
      src="<?php echo e(asset('images/catalog-atlas.png')); ?>"
      alt="<?php echo e($item->title); ?>"
      width="1774"
      height="887"
      loading="lazy"
    /><span class="service-card__status"><?php echo e($item->status); ?></span>
  </div>
  <div class="service-card__content">
    <div class="service-card__top">
      <p class="catalog-card__eyebrow"><?php echo e($item->category->name); ?> · <?php echo e($item->operation); ?></p>
      <p class="service-card__code">BK–<?php echo e(str_pad($item->id, 3, '0', STR_PAD_LEFT)); ?></p>
    </div>
    <h2 class="catalog-card__title"><?php echo e($item->title); ?></h2>
    <p class="catalog-card__description"><?php echo e($item->short_description); ?></p>
    <ul class="service-card__features">
      <?php $__currentLoopData = $item->attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li><?php echo e($value); ?></li>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
  </div>
  <div class="service-card__aside">
    <strong class="catalog-card__price"><?php echo e(number_format($item->price, 0, ',', ' ')); ?> <?php echo e($item->currency); ?></strong
    ><span><?php echo e($item->operation); ?></span
    ><a class="service-card__button" href="<?php echo e($url); ?>">Переглянути книгу</a>
  </div>
</article>
<?php endif; ?>
<?php /**PATH /app/resources/views/components/catalog-card.blade.php ENDPATH**/ ?>