@extends('layouts.app')

@section('title', 'Книгарня')

@section('content')

<section class="service-hero">

    <div>
      <p class="eyebrow">12 видань у добірці</p>
      <h1 class="service-hero__title">
        Знайдіть історію<br /><em>для себе.</em>
      </h1>
    </div>
    <div class="service-hero__summary">
      <p>
        Кожна картка містить стан, формат отримання та основні
        бібліографічні дані.
      </p>
      <strong>Осінь / 2026</strong>
    </div>
  </section>
  <div class="service-layout">
    <aside class="service-sidebar">
      <p class="service-sidebar__title">Розділи</p>
      <nav class="category-nav" aria-label="Категорії каталогу">
        <a class="category-nav__item category-nav__item--active" href="#"
          >Усі книги <span>12</span></a
        ><a class="category-nav__item" href="#">Художня <span>5</span></a
        ><a class="category-nav__item" href="#">Нон-фікшн <span>4</span></a
        ><a class="category-nav__item" href="#"
          >Професійна <span>3</span></a
        >
      </nav>
      <div class="service-sidebar__help">
        <strong>Маєте книгу, якою готові поділитися?</strong>
        <p>
          Запропонуйте її для продажу або оренди та знайдіть нового читача.
        </p>
        <a href="mailto:author@example.com">Додати книгу →</a>
      </div>
    </aside>
    <section class="service-results">
      <div class="service-toolbar">
        <p>Показано {{ count($products) }} з {{ count($products) }}</p>
        <div class="service-chips">
          <button class="service-chip service-chip--active" type="button">
            Усі</button
          ><button class="service-chip" type="button">Продаж</button
          ><button class="service-chip" type="button">Оренда</button>
        </div>
      </div>
      <div class="service-catalog">
        <!--<article class="catalog-card catalog-card--featured service-card">
          <div class="service-card__media atlas-frame">
            <img
              class="catalog-card__image atlas-frame__image atlas-frame__image--first"
              src="{{ asset('images/catalog-atlas.png') }}"
              alt="Стос сучасних книжок із відкритим виданням"
              width="1774"
              height="887"
              fetchpriority="high"
            /><span class="service-card__status">Є в наявності</span>
              </div>
              <div class="service-card__content">
                <div class="service-card__top">
                  <p class="catalog-card__eyebrow">Есеї · продаж</p>
                  <p class="service-card__code">BK–021</p>
                </div>
                <h2 class="catalog-card__title">
                  Місто і його невидимі історії
                </h2>
                <p class="catalog-card__description">
                  Збірка про пам’ять місць, архітектуру та людей, які формують
                  міський простір.
                </p>
                <ul class="service-card__features">
                  <li>Тверда обкладинка</li>
                  <li>Українська</li>
                  <li>256 сторінок</li>
                </ul>
              </div>
              <div class="service-card__aside">
                <strong class="catalog-card__price">480 ₴</strong
                ><span>стан відмінний</span
                ><a class="service-card__button" href="show.html"
                  >Переглянути книгу</a
                >
              </div>
            </article>
            <article class="catalog-card service-card">
              <div class="service-card__media atlas-frame">
                <img
                  class="catalog-card__image atlas-frame__image atlas-frame__image--second"
                  src="{{ asset('images/catalog-atlas.png') }}"
                  alt="Книга у затишному куточку для читання"
                  width="1774"
                  height="887"
                  loading="lazy"
                /><span class="service-card__status">Можливий обмін</span>
              </div>
              <div class="service-card__content">
                <div class="service-card__top">
                  <p class="catalog-card__eyebrow">Художня · оренда</p>
                  <p class="service-card__code">BK–034</p>
                </div>
                <h2 class="catalog-card__title">Сад після останнього дощу</h2>
                <p class="catalog-card__description">
                  Камерний роман про дім, родинну пам’ять і рішення, які
                  визрівають у тиші.
                </p>
                <ul class="service-card__features">
                  <li>М’яка обкладинка</li>
                  <li>Українська</li>
                  <li>320 сторінок</li>
                </ul>
              </div>
              <div class="service-card__aside">
                <strong class="catalog-card__price">Оренда</strong
                ><span>без доплати</span
                ><a class="service-card__button" href="show.html"
                  >Переглянути книгу</a
                >
              </div>
            </article>
            <article class="catalog-card service-card">
              <div class="service-card__media atlas-frame">
                <img
                  class="catalog-card__image atlas-frame__image atlas-frame__image--third"
                  src="{{ asset('images/catalog-atlas.png') }}"
                  alt="Професійні книги на робочому столі"
                  width="1774"
                  height="887"
                  loading="lazy"
                /><span
                  class="service-card__status service-card__status--mustard"
                  >Оренда на тиждень</span
                >
              </div>
              <div class="service-card__content">
                <div class="service-card__top">
                  <p class="catalog-card__eyebrow">Дизайн · оренда</p>
                  <p class="service-card__code">BK–047</p>
                </div>
                <h2 class="catalog-card__title">Практика сучасного дизайну</h2>
                <p class="catalog-card__description">
                  Робочий довідник про композицію, типографіку й побудову
                  зрозумілих інтерфейсів.
                </p>
                <ul class="service-card__features">
                  <li>Тверда обкладинка</li>
                  <li>Англійська</li>
                  <li>412 сторінок</li>
                </ul>
              </div>
              <div class="service-card__aside">
                <strong class="catalog-card__price">120 ₴</strong
                ><span>за тиждень</span
                ><a class="service-card__button" href="show.html"
                  >Переглянути книгу</a
                >
              </div>
            </article>
          </div>
        </section>-->
        @foreach ($products as $item)
            <x-catalog-card :item="$item" />
        @endforeach
      </div>
@endsection
