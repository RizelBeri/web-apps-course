@extends('layouts.app')

@section('title', 'Головна')

@section('content')

<section class="book-hero">
  <div class="book-hero__copy">
    <p class="eyebrow">Незалежна книжкова добірка</p>
    <h1 class="book-hero__title">
      Книги, до яких хочеться <em>повертатися.</em>
    </h1>
    <p class="book-hero__lead">
      Купуйте або беріть в оренду видання з перевіреним станом.
    </p>
    <a class="button" href="{{ route('catalog.index') }}">Переглянути добірку</a>
  </div>
  <form class="book-search" action="{{ route('catalog.index') }}" method="get">
    <p class="book-search__title">Знайти наступну книгу</p>
    <fieldset class="operation-switch">
      <legend class="visually-hidden">Операція</legend>
      <label class="operation-switch__option"
        ><input type="radio" name="operation" value="sale" checked /><span
          >Продаж</span
        ></label
      >
      <label class="operation-switch__option"
        ><input type="radio" name="operation" value="rent" /><span
          >Оренда</span
        ></label
      >
    </fieldset>
    <label class="field"
      ><span class="field__label">Назва або автор</span
      ><input
        class="field__control"
        type="search"
        name="query"
        placeholder="Почніть вводити..."
        autocomplete="off"
    /></label>
    <div class="book-search__row">
      <label class="field"
        ><span class="field__label">Жанр</span
        ><select class="field__control" name="genre">
          <option>Усі жанри</option>
          <option>Художня</option>
          <option>Нон-фікшн</option>
          <option>Професійна</option>
        </select></label
      >
      <label class="field"
        ><span class="field__label">Бюджет, ₴</span
        ><input
          class="field__control"
          type="number"
          name="budget"
          placeholder="до 500"
          autocomplete="off"
      /></label>
    </div>
    <button class="button button--mustard" type="submit">
      Шукати в каталозі
    </button>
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
    <a class="text-link" href="{{ route('catalog.index') }}">Усі 12 видань →</a>
  </div>
  <div class="book-grid">
      @foreach ($featured as $item)
          <x-catalog-card :item="$item" variant="book" />
      @endforeach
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
      src="{{ asset('images/catalog-atlas.png') }}"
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
            <use href="{{ asset('images/partner-logos.svg') }}#logo-nova"></use>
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
            <use href="{{ asset('images/partner-logos.svg') }}#logo-orbit"></use>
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
            <use href="{{ asset('images/partner-logos.svg') }}#logo-vector"></use>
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
            <use href="{{ asset('images/partner-logos.svg') }}#logo-form"></use>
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
            <use href="{{ asset('images/partner-logos.svg') }}#logo-pulse"></use>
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
            <use href="{{ asset('images/partner-logos.svg') }}#logo-nexus"></use>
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
@endsection
