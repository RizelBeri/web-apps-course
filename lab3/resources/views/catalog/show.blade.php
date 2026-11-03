@extends('layouts.app')

@section('title', $item->title)

@section('content')

<a class="back-link" href="{{ route('catalog.index') }}">← До книгарні</a>

<article class="listing">
  <div class="listing__visual atlas-frame">
    <img
      class="listing__image atlas-frame__image atlas-frame__image--first"
      src="{{ asset($item->image) }}"
      alt="{{ $item->title }}"
      width="1774"
      height="887"
      fetchpriority="high"
    /><span class="listing__stamp">{{ $item->status }}</span>
  </div>
  <div class="listing__content">
    <p class="listing__eyebrow">
      {{ $item->category->name }} · {{ $item->operation }} · BK–{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}
    </p>
    <h1 class="listing__title">{{ $item->title }}</h1>
    <p class="listing__lead">{{ $item->description }}</p>
    <strong class="listing__price">{{ number_format($item->price, 0, ',', ' ') }} {{ $item->currency }}</strong>
    <dl class="attribute-list">
      @foreach ($item->attributes as $name => $value)
        <div class="attribute-list__item">
          <dt class="attribute-list__name">{{ $name }}</dt>
          <dd class="attribute-list__value">{{ $value }}</dd>
        </div>
      @endforeach
    </dl>
    <div class="contact-card" id="contact">
      <div>
        <p>{{ $item->contact_name }}</p>
        <strong>{{ $item->contact_phone }}</strong>
        <p>{{ $item->contact_email }}</p>
      </div>
      <button
        class="button"
        type="button"
        data-action="request"
        data-endpoint="/api/requests"
        data-item="{{ $item->slug }}"
      >
        Надіслати заявку
      </button>
    </div>
  </div>
</article>

@endsection
