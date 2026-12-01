@props(['item', 'variant' => 'service'])

@php
    $frame = ['first', 'second', 'third'][$item->id % 3];
    $url = route('catalog.show', ['slug' => $item->slug]);
@endphp

@if ($variant === 'book')
<article class="catalog-card book-card">
  <a class="book-card__media atlas-frame" href="{{ $url }}"
    ><img
      class="catalog-card__image atlas-frame__image atlas-frame__image--{{ $frame }}"
      src="{{ asset('images/catalog-atlas.png') }}"
      alt="{{ $item->title }}"
      width="1774"
      height="887"
      loading="lazy"
    /><span class="book-card__badge">{{ $item->status }}</span></a
  >
  <div class="book-card__body">
    <p class="catalog-card__eyebrow">{{ $item->category->name }} · {{ $item->operation }}</p>
    <h3 class="catalog-card__title">{{ $item->title }}</h3>
    <p class="catalog-card__description">{{ implode(' · ', $item->attributes) }}</p>
    <div class="book-card__footer">
      <strong class="catalog-card__price">{{ number_format($item->price, 0, ',', ' ') }} {{ $item->currency }}</strong
      ><a class="text-link" href="{{ $url }}">До книги →</a>
    </div>
  </div>
</article>
@else
<article class="catalog-card service-card">
  <div class="service-card__media atlas-frame">
    <img
      class="catalog-card__image atlas-frame__image atlas-frame__image--{{ $frame }}"
      src="{{ asset('images/catalog-atlas.png') }}"
      alt="{{ $item->title }}"
      width="1774"
      height="887"
      loading="lazy"
    /><span class="service-card__status">{{ $item->status }}</span>
  </div>
  <div class="service-card__content">
    <div class="service-card__top">
      <p class="catalog-card__eyebrow">{{ $item->category->name }} · {{ $item->operation }}</p>
      <p class="service-card__code">BK–{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</p>
    </div>
    <h2 class="catalog-card__title">{{ $item->title }}</h2>
    <p class="catalog-card__description">{{ $item->short_description }}</p>
    <ul class="service-card__features">
      @foreach ($item->attributes as $value)
        <li>{{ $value }}</li>
      @endforeach
    </ul>
  </div>
  <div class="service-card__aside">
    <strong class="catalog-card__price">{{ number_format($item->price, 0, ',', ' ') }} {{ $item->currency }}</strong
    ><span>{{ $item->operation }}</span
    ><a class="service-card__button" href="{{ $url }}">Переглянути книгу</a>
  </div>
</article>
@endif
