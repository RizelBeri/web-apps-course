@extends('layouts.app')

@section('title', 'Книгарня')

@section('content')
<section class="service-hero">
  <div>
    <p class="eyebrow">{{ $total }} видань у добірці</p>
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
      <a class="category-nav__item {{ $filters->category === null ? 'category-nav__item--active' : '' }}"
         href="{{ route('catalog.index') }}">Усі книги <span>{{ $total }}</span></a>
      @foreach ($categories as $category)
        <a class="category-nav__item {{ $filters->category === $category->name ? 'category-nav__item--active' : '' }}"
           href="{{ route('catalog.index', ['category' => $category->name]) }}">
          {{ $category->name }} <span>{{ $category->products_count }}</span>
        </a>
      @endforeach
    </nav>
    <div class="service-sidebar__help">
      <strong>Маєте книгу, якою готові поділитися?</strong>
      <p>Запропонуйте її для продажу та знайдіть нового читача.</p>
      <a href="mailto:author@example.com">Додати книгу →</a>
    </div>
  </aside>

  <section class="service-results">
    <form class="service-filters" action="{{ route('catalog.index') }}" method="get">
      <label class="field">
        <span class="field__label">Пошук</span>
        <input class="field__control" type="search" name="q" maxlength="100"
               value="{{ old('q', $filters->q) }}" placeholder="Назва або опис" />
        @error('q') <span class="field__error">{{ $message }}</span> @enderror
      </label>

      <label class="field">
        <span class="field__label">Категорія</span>
        <select class="field__control" name="category">
          <option value="">Усі категорії</option>
          @foreach ($categories as $category)
            <option value="{{ $category->name }}" @selected(old('category', $filters->category) === $category->name)>
              {{ $category->name }}
            </option>
          @endforeach
        </select>
        @error('category') <span class="field__error">{{ $message }}</span> @enderror
      </label>

      <label class="field">
        <span class="field__label">Спосіб угоди</span>
        <select class="field__control" name="operation">
          <option value="">Усі способи</option>
          @foreach ($operations as $operation)
            <option value="{{ $operation }}" @selected(old('operation', $filters->operation) === $operation)>
              {{ $operation }}
            </option>
          @endforeach
        </select>
        @error('operation') <span class="field__error">{{ $message }}</span> @enderror
      </label>

      <label class="field">
        <span class="field__label">Сортування</span>
        <select class="field__control" name="sort">
          <option value="newest" @selected(old('sort', $filters->sort) === 'newest')>Спочатку нові</option>
          <option value="price_asc" @selected(old('sort', $filters->sort) === 'price_asc')>Від дешевших</option>
          <option value="price_desc" @selected(old('sort', $filters->sort) === 'price_desc')>Від дорожчих</option>
        </select>
        @error('sort') <span class="field__error">{{ $message }}</span> @enderror
      </label>

      <label class="field">
        <span class="field__label">На сторінці</span>
        <select class="field__control" name="per_page">
          @foreach ([9, 12, 24] as $size)
            <option value="{{ $size }}" @selected((int) old('per_page', $filters->perPage) === $size)>{{ $size }}</option>
          @endforeach
        </select>
        @error('per_page') <span class="field__error">{{ $message }}</span> @enderror
      </label>

      <div class="service-filters__actions">
        <button class="button" type="submit">Знайти</button>
        <a class="text-link" href="{{ route('catalog.index') }}">Скинути фільтри</a>
      </div>
    </form>

    <div class="service-toolbar">
      <p>Показано {{ $products->count() }} з {{ $products->total() }}</p>
    </div>

    @if ($products->isEmpty())
      <div class="empty-state">
        <p class="empty-state__title">Нічого не знайдено</p>
        <a class="text-link" href="{{ route('catalog.index') }}">Скинути фільтри</a>
      </div>
    @else
      <div class="service-catalog">
        @foreach ($products as $product)
          <x-catalog-card :item="$product" />
        @endforeach
      </div>
      {{ $products->links('vendor.pagination.catalog') }}
    @endif
  </section>
</div>
@endsection
