<?php $__env->startSection('title', 'Головна'); ?>

<?php $__env->startSection('content'); ?>

<section class="book-hero">
  <div class="book-hero__copy">
    <p class="eyebrow">Незалежна книжкова добірка</p>
    <h1 class="book-hero__title">
      Книги, до яких хочеться <em>повертатися.</em>
    </h1>
    <p class="book-hero__lead">
      Купуйте або беріть в оренду видання з перевіреним станом.
    </p>
    <a class="button" href="<?php echo e(route('catalog.index')); ?>">Переглянути добірку</a>
  </div>
  <form class="book-search" action="<?php echo e(route('catalog.index')); ?>" method="get">
    <p class="book-search__title">Знайти наступну книгу</p>
    <fieldset class="operation-switch">
      <legend class="visually-hidden">Спосіб угоди</legend>
      <label class="operation-switch__option">
        <input type="radio" name="operation" value="" checked /><span>Усі</span>
      </label>
      <?php $__currentLoopData = $operations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <label class="operation-switch__option">
          <input type="radio" name="operation" value="<?php echo e($operation); ?>" /><span><?php echo e($operation); ?></span>
        </label>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </fieldset>
    <label class="field">
      <span class="field__label">Назва або опис</span>
      <input class="field__control" type="search" name="q" maxlength="100"
             placeholder="Почніть вводити..." autocomplete="off" />
    </label>
    <label class="field">
      <span class="field__label">Категорія</span>
      <select class="field__control" name="category">
        <option value="">Усі категорії</option>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($category->name); ?>"><?php echo e($category->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </label>
    <button class="button button--mustard" type="submit">Шукати в каталозі</button>
  </form>
</section>
<section
  class="book-section book-section--recommendations"
  aria-labelledby="recommended-books-title"
>
  <div class="book-section__heading">
    <div>
      <p class="eyebrow">Добірка для читання</p>
      <h2 class="book-section__title" id="recommended-books-title">
        Рекомендовані книги
      </h2>
    </div>
    <a class="text-link" href="<?php echo e(route('catalog.index')); ?>">Усі видання (<?php echo e($total); ?>) →</a>
  </div>
  <div class="book-grid">
      <?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if (isset($component)) { $__componentOriginal6adbfcb3bd445741456451d8098a87e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6adbfcb3bd445741456451d8098a87e8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.catalog-card','data' => ['item' => $item,'variant' => 'book']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('catalog-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['item' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item),'variant' => 'book']); ?>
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
</section>
<section
  class="reading-note"
  id="featured"
  aria-labelledby="book-pick-title"
>
  <div class="atlas-frame reading-note__media">
    <img
      class="atlas-frame__image atlas-frame__image--first"
      src="<?php echo e(asset('images/catalog-atlas.png')); ?>"
      alt="Добірка книг у бордових і кремових обкладинках"
      width="1774"
      height="887"
      loading="lazy"
    />
  </div>
  <div class="reading-note__content">
    <p class="eyebrow">Книга тижня · продаж</p>
    <h2 class="reading-note__title" id="book-pick-title">
      Місто і його невидимі історії
    </h2>
    <p>
      Збірка коротких есеїв про пам’ять місць, архітектуру та людей, які
      змінюють міський простір.
    </p>
    <div class="reading-note__meta">
      <span>Тверда обкладинка</span><span>Українська</span
      ><span>256 сторінок</span><strong>480 ₴</strong>
    </div>
    <a class="button" href="show.html">Переглянути книгу</a>
  </div>
</section>

<section class="partners" aria-labelledby="partners-title">
  <div class="partners__heading">
    <div>
      <p class="partners__eyebrow">Співпраця</p>
      <h2 class="partners__title" id="partners-title">Наші партнери</h2>
    </div>
    <p class="partners__text">
      Компанії, які допомагають перевіряти пропозиції, організовувати
      отримання та підтримувати якість сервісу.
    </p>
  </div>
  <div class="partners__slider" data-partners-slider>
    <button
      class="partners__control"
      type="button"
      data-action="partners-previous"
      aria-label="Показати попередні логотипи"
      aria-controls="partners-viewport"
      disabled
    >
      <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
        <path
          d="m15 5-7 7 7 7"
          fill="none"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
        />
      </svg>
    </button>
    <div
      class="partners__viewport"
      id="partners-viewport"
      data-partners-viewport
      role="region"
      aria-label="Логотипи партнерів"
      tabindex="0"
    >
      <div class="partners__track">
        <div class="partner-logo">
          <svg
            class="partner-logo__icon"
            width="76"
            height="76"
            aria-hidden="true"
          >
            <use href="<?php echo e(asset('images/partner-logos.svg')); ?>#logo-nova"></use>
          </svg>
          <span class="partner-logo__name">NOVA</span>
        </div>
        <div class="partner-logo">
          <svg
            class="partner-logo__icon"
            width="76"
            height="76"
            aria-hidden="true"
          >
            <use href="<?php echo e(asset('images/partner-logos.svg')); ?>#logo-orbit"></use>
          </svg>
          <span class="partner-logo__name">ORBIT</span>
        </div>
        <div class="partner-logo">
          <svg
            class="partner-logo__icon"
            width="76"
            height="76"
            aria-hidden="true"
          >
            <use href="<?php echo e(asset('images/partner-logos.svg')); ?>#logo-vector"></use>
          </svg>
          <span class="partner-logo__name">VECTOR</span>
        </div>
        <div class="partner-logo">
          <svg
            class="partner-logo__icon"
            width="76"
            height="76"
            aria-hidden="true"
          >
            <use href="<?php echo e(asset('images/partner-logos.svg')); ?>#logo-form"></use>
          </svg>
          <span class="partner-logo__name">FORMA</span>
        </div>
        <div class="partner-logo">
          <svg
            class="partner-logo__icon"
            width="76"
            height="76"
            aria-hidden="true"
          >
            <use href="<?php echo e(asset('images/partner-logos.svg')); ?>#logo-pulse"></use>
          </svg>
          <span class="partner-logo__name">PULSE</span>
        </div>
        <div class="partner-logo">
          <svg
            class="partner-logo__icon"
            width="76"
            height="76"
            aria-hidden="true"
          >
            <use href="<?php echo e(asset('images/partner-logos.svg')); ?>#logo-nexus"></use>
          </svg>
          <span class="partner-logo__name">NEXUS</span>
        </div>
      </div>
    </div>
    <button
      class="partners__control"
      type="button"
      data-action="partners-next"
      aria-label="Показати наступні логотипи"
      aria-controls="partners-viewport"
    >
      <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
        <path
          d="m9 5 7 7-7 7"
          fill="none"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
        />
      </svg>
    </button>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/resources/views/home.blade.php ENDPATH**/ ?>