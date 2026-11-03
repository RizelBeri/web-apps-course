<!doctype html>
<html lang="uk">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#5a2333" />
    <title><?php echo $__env->yieldContent('title'); ?> — Лігво Дракону</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/styles.css')); ?>" />
    <script src="<?php echo e(asset('js/partners.js')); ?>" defer></script>
  </head>
  <body class="page">
    <a class="skip-link" href="#main-content">Перейти до вмісту</a>
    <header class="site-header">
      <a class="site-header__brand" href="<?php echo e(route('home')); ?>"
        ><span class="site-header__mark" aria-hidden="true">К</span
        ><span class="site-header__brand-copy"
          >Лігво Дракону<small class="site-header__subtitle"
            >книги з історією</small
          ></span
        ></a
      >
      <nav class="site-nav" aria-label="Головна навігація">
        <a
          class="site-nav__link <?php echo e(request()->routeIs('home') ? 'site-nav__link--active' : ''); ?>"
          href="<?php echo e(route('home')); ?>"
          <?php if(request()->routeIs('home')): ?> aria-current="page" <?php endif; ?>
          >Головна</a
        ><a
          class="site-nav__link <?php echo e(request()->routeIs('catalog.*') ? 'site-nav__link--active' : ''); ?>"
          href="<?php echo e(route('catalog.index')); ?>"
          <?php if(request()->routeIs('catalog.*')): ?> aria-current="page" <?php endif; ?>
          >Книгарня</a
        >
      </nav>
      <div class="site-header__tools">
        <a class="site-header__contact" href="mailto:author@example.com"
          >Запропонувати книгу</a
        >
        <?php if (isset($component)) { $__componentOriginal7169a5b356633be5dafc74bf7a8eb300 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7169a5b356633be5dafc74bf7a8eb300 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.notification-center','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('notification-center'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7169a5b356633be5dafc74bf7a8eb300)): ?>
<?php $attributes = $__attributesOriginal7169a5b356633be5dafc74bf7a8eb300; ?>
<?php unset($__attributesOriginal7169a5b356633be5dafc74bf7a8eb300); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7169a5b356633be5dafc74bf7a8eb300)): ?>
<?php $component = $__componentOriginal7169a5b356633be5dafc74bf7a8eb300; ?>
<?php unset($__componentOriginal7169a5b356633be5dafc74bf7a8eb300); ?>
<?php endif; ?>
      </div>
    </header>
    <main class="page__main" id="main-content">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="site-footer">
      <p class="site-footer__text">Євстігнєєв Р.Д. · 6.1224</p>
      <p class="site-footer__meta">Варіант 5 · service-list</p>
    </footer>
  </body>
</html>
<?php /**PATH /app/resources/views/layouts/app.blade.php ENDPATH**/ ?>