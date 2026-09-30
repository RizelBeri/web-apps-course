<!doctype html>
<html lang="uk">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#5a2333" />
    <title>@yield('title') — Лігво Дракону</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
    <script src="{{ asset('js/partners.js') }}" defer></script>
  </head>
  <body class="page">
    <a class="skip-link" href="#main-content">Перейти до вмісту</a>
    <header class="site-header">
      <a class="site-header__brand" href="{{ route('home') }}"
        ><span class="site-header__mark" aria-hidden="true">К</span
        ><span class="site-header__brand-copy"
          >Лігво Дракону<small class="site-header__subtitle"
            >книги з історією</small
          ></span
        ></a
      >
      <nav class="site-nav" aria-label="Головна навігація">
        <a
          class="site-nav__link {{ request()->routeIs('home') ? 'site-nav__link--active' : '' }}"
          href="{{ route('home') }}"
          @if (request()->routeIs('home')) aria-current="page" @endif
          >Головна</a
        ><a
          class="site-nav__link {{ request()->routeIs('catalog.*') ? 'site-nav__link--active' : '' }}"
          href="{{ route('catalog.index') }}"
          @if (request()->routeIs('catalog.*')) aria-current="page" @endif
          >Книгарня</a
        >
      </nav>
      <div class="site-header__tools">
        <a class="site-header__contact" href="mailto:author@example.com"
          >Запропонувати книгу</a
        >
        <x-notification-center />
      </div>
    </header>
    <main class="page__main" id="main-content">
        @yield('content')
    </main>

    <footer class="site-footer">
      <p class="site-footer__text">Євстігнєєв Р.Д. · 6.1224</p>
      <p class="site-footer__meta">Варіант 5 · service-list</p>
    </footer>
  </body>
</html>
