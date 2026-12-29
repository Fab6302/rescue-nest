@extends('layout')
@section('content')
<section class="hero">
  <div class="hero-copy">
    <div class="eyebrow"><img src="/icons/map-pin.svg" alt=""> Dhaka pet community</div>
    <h1>Find a friend.<br>Give a <em>home.</em></h1>
    <p>Meet pets in your neighbourhood, find a companion to adopt, or help a lost pet get home.</p>
    <div class="toolbar">
      <a class="button" href="/browse/adoption">Explore adoption <img src="/icons/arrow-right.svg" alt=""></a>
      <a class="button secondary" href="/browse/rescue"><img src="/icons/hand-heart.svg" alt=""> Help a rescue</a>
    </div>
  </div>
  @if($featured)
  <div class="feature">
    <a class="feature-photo" href="/entry/{{ $featured->id }}">
      <img fetchpriority="high" src="{{ $featured->photoUrl() }}" alt="{{ $featured->title }}">
      <span class="feature-label"><img src="/icons/paw-print.svg" alt=""> Meet {{ $featured->title }} <img src="/icons/arrow-up-right.svg" alt=""></span>
    </a>
    <svg class="accent" viewBox="0 0 80 80" fill="none" stroke="#d46c39" stroke-width="6" stroke-linecap="round" aria-hidden="true">
      <path d="M18 48Q12 36 4 33 M40 33Q38 16 32 7 M60 29Q65 15 73 10"/>
    </svg>
    <svg class="doodle" viewBox="0 0 112 105" fill="none" stroke="#fffaf0" aria-hidden="true">
      <path d="M5 46Q4 21 19 29L41 38Q49 12 69 18C97 25 93 53 47 90C26 77 6 58 5 46Z" stroke-width="5" stroke-linejoin="round"/>
    </svg>
  </div>
  @endif
</section>
<div class="section-heading"><h2>Meet the pets</h2><a href="/browse/pet">View all pets <img src="/icons/arrow-right.svg" alt=""></a></div>
<div class="grid">
  @forelse($pets->take(4) as $entry)
    @include('partials.card')
  @empty
    <p class="empty">No profiles yet. <a href="/create/pet">Create the first pet profile</a>.</p>
  @endforelse
</div>
@if($adoptions->isNotEmpty())
<div class="section-heading"><h2>Ready for adoption</h2><a href="/browse/adoption">All listings <img src="/icons/arrow-right.svg" alt=""></a></div>
<div class="grid three">
  @foreach($adoptions as $entry) @include('partials.card') @endforeach
</div>
@endif
<div class="strip"><div><h2>Missing a pet?</h2><p>Check found notices nearby or share a photo and the last place you saw your pet.</p></div><a class="button" href="/browse/notices">Lost &amp; found <img src="/icons/arrow-right.svg" alt=""></a></div>
@if($recent->isNotEmpty())
<div class="section-heading"><h2>From the community</h2><a href="/browse/update">All updates <img src="/icons/arrow-right.svg" alt=""></a></div>
<div class="grid three">
  @foreach($recent as $entry) @include('partials.card') @endforeach
</div>
@endif
@endsection
