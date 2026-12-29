<article class="card {{ $entry->photo ? 'with-photo' : 'text-card' }}">
  @php
    $label = config('community.kinds')[$entry->kind][1];
    $state = $entry->status === 'open' ? (['adoption'=>'Available','application'=>'Pending','lost'=>'Missing','found'=>'Found','rescue'=>'Open'][$entry->kind] ?? '') : ucfirst(str_replace('_',' ',$entry->status));
    $short = in_array($entry->kind,['comment','question','application','sighting','review','report']);
  @endphp
  <a href="/entry/{{ $entry->id }}">
    @if($entry->photo)
      <div class="media"><img loading="lazy" src="{{ $entry->photoUrl() }}" alt="{{ $entry->title }}">
        @if($state)<span class="badge">{{ $state }}</span>@endif
      </div>
    @endif
    <div class="card-copy">
      @if($entry->kind !== 'pet' && $entry->kind !== 'adoption')
        <span class="tag">{{ $label }}@if(!$entry->photo && $state) · {{ $state }}@endif</span>
      @endif
      <h3>{{ $short ? $entry->author->name : $entry->title }} <img src="/icons/arrow-up-right.svg" alt=""></h3>
      @if($short)<p class="muted">{{ $entry->parent?->title }} · {{ $entry->created_at->format('M j, Y') }}</p>@endif
      @if(in_array($entry->kind,['pet','adoption']))
        <p>{{ $entry->details['breed'] ?? $entry->animal }} · {{ ($entry->details['age'] ?? 0) < 1 ? round(($entry->details['age'] ?? 0)*12).' mo' : ($entry->details['age'] ?? '').' yr' }}</p>
      @endif
      @if($entry->area)<p class="location"><img src="/icons/map-pin.svg" alt="">{{ $entry->area }} @if(in_array($entry->kind,['lost','found'])) · {{ $entry->details['date'] }} @endif</p>@endif
      @if($entry->kind === 'product')<p>৳{{ $entry->details['price'] }} · {{ ucfirst($entry->details['availability']) }} · {{ $entry->parent?->title }}</p>@endif
      @if($entry->kind === 'update')<p>{{ $entry->parent?->title }} · {{ $entry->author?->name }} · {{ $entry->created_at->format('M j, Y') }}</p>@endif
      @if($entry->kind === 'review')<p>★ {{ $entry->details['rating'] }} / 5</p>@endif
      @if(!in_array($entry->kind,['pet','product','adoption']))<p>{{ \Illuminate\Support\Str::limit($entry->body, 140) }}</p>@endif
    </div>
  </a>
  @if($entry->kind === 'comment' && $entry->relationLoaded('children'))
    @foreach($entry->children as $reply)
      <a class="reply" href="/entry/{{ $reply->id }}"><b>{{ $reply->author->name }}</b> &nbsp; {{ $reply->body }}</a>
    @endforeach
    <div class="row-actions">
      <a href="/entry/{{ $entry->id }}">View thread</a>
      @auth<a href="/create/comment/{{ $entry->id }}">Reply</a>@endauth
    </div>
  @endif
  @if(($kind ?? '') === 'saved')
    <div class="row-actions">@include('partials.action', ['target' => $entry, 'action' => 'unsave', 'label' => 'Remove from saved'])</div>
  @endif
</article>
