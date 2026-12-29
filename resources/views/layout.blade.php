<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'RescueNest') · Pet community</title>
  <link rel="icon" href="/icons/paw-print.svg">
  <link rel="stylesheet" href="/site.css?v={{ filemtime(public_path('site.css')) }}">
  <script defer src="/site.js"></script>
</head>
<body>
<header class="top">
  <div class="wrap nav">
    <a href="/" class="brand"><span class="mark"><img src="/icons/paw-print.svg" alt=""></span>Rescue<span>Nest</span></a>
    <button type="button" class="toggle" aria-controls="nav" aria-expanded="false"><img src="/icons/menu.svg" alt="Menu"></button>
    <nav id="nav" aria-label="Main navigation">
      @foreach(['pet'=>'Pets','update'=>'Community','adoption'=>'Adoption','shop'=>'Shops','product'=>'Products','rescue'=>'Rescue','notices'=>'Lost & found'] as $type=>$label)
        <a href="/browse/{{ $type }}" @if(request()->is('browse/'.$type)) aria-current="page" @endif>{{ $label }}</a>
      @endforeach
    </nav>
    <div class="tools">
      @auth
        <a class="saved-link" href="/saved" title="Saved"><img src="/icons/bookmark.svg" alt="Saved"></a>
        <details class="dropdown">
          <summary><span class="avatar">{{ mb_substr(auth()->user()->name,0,1) }}</span>{{ explode(' ',auth()->user()->name)[0] }} <img src="/icons/chevron-down.svg" alt=""></summary>
          <div class="menu-box">
            <small>{{ ucfirst(auth()->user()->role) }}</small>
            <a href="/my-activity">My activity</a><a href="/inbox">Requests & sightings</a>
            <a href="/saved">Saved items</a>
            @if(auth()->user()->role === 'moderator')<a href="/moderation">Moderation</a>@endif
            @if(in_array(auth()->user()->role,['shop','moderator']))<a href="/my-shops">My shops</a>@endif
            <a href="/account">Account settings</a>
            <form method="post" action="/logout">@csrf<button class="plain">Log out</button></form>
          </div>
        </details>
      @else
        <a href="/login">Log in</a>
        <a class="button" href="/register">Join RescueNest</a>
      @endauth
    </div>
  </div>
</header>
<main class="wrap main">
  @if(session('status'))<p class="feedback" role="status">{{ session('status') }}</p>@endif
  @if($errors->any())<div class="feedback error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
  @yield('content')
</main>
<footer class="wrap footer"><span>RescueNest &nbsp; · &nbsp; Dhaka, Bangladesh</span><a href="/browse/notices">Lost & found</a><a href="/browse/rescue">Rescue cases</a></footer>
@if(config('community.demo') && in_array(request()->ip(),['127.0.0.1','::1'],true))
<details class="dropdown demo">
  <summary><img src="/icons/users.svg" alt=""> Demo accounts</summary>
  <div class="menu-box">
    <small>Local practice accounts</small>
    @foreach(config('community.accounts') as $key=>$account)
      <form method="post" action="/demo/{{ $key }}">@csrf
        <button class="plain"><strong>{{ $account[2] }}</strong><span>{{ $account[0] }}</span></button>
      </form>
    @endforeach
  </div>
</details>
@endif
</body>
</html>
