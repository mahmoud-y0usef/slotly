@extends('layout')
@section('content')
<h1>Book your chair</h1>
<p class="sub">Open 10:00 to 20:00, closed Fridays. Pick a service, a day and a time.</p>

<div class="card">
  <div class="services">
    @foreach ($services as $s)
      <a class="svc {{ $service && $service->id === $s->id ? 'on' : '' }}" href="{{ route('book', ['service' => $s->id, 'date' => $day->toDateString()]) }}">
        <b>{{ $s->name }}</b><span>{{ $s->minutes }} min &middot; EGP {{ $s->price }}</span>
      </a>
    @endforeach
  </div>
</div>

@if ($service)
<form class="card" method="get" action="{{ route('book') }}">
  <input type="hidden" name="service" value="{{ $service->id }}">
  <div class="row">
    <div><label class="f" for="date">Day</label><input id="date" type="date" name="date" value="{{ $day->toDateString() }}" min="{{ now()->toDateString() }}"></div>
    <div><button type="submit">Show times</button></div>
  </div>
</form>

<form class="card" method="post" action="{{ route('book.store') }}">
  @csrf
  <input type="hidden" name="service_id" value="{{ $service->id }}">
  <h3 style="margin-top:0">{{ $day->format('l, j F') }}</h3>
  @if (! $open)
    <p class="muted">The shop is closed on this day. Pick another one.</p>
  @elseif ($slots->isEmpty())
    <p class="muted">No free times left on this day.</p>
  @else
    <div class="slots">
      @foreach ($slots as $slot)
        <label class="slot"><input type="radio" name="starts_at" value="{{ $slot->format('Y-m-d H:i') }}" {{ old('starts_at') === $slot->format('Y-m-d H:i') ? 'checked' : '' }}><span>{{ $slot->format('H:i') }}</span></label>
      @endforeach
    </div>
    @error('starts_at')<p class="err">{{ $message }}</p>@enderror
    <label class="f" for="customer_name">Your name</label>
    <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}">
    @error('customer_name')<p class="err">{{ $message }}</p>@enderror
    <label class="f" for="phone">Phone</label>
    <input id="phone" type="text" name="phone" value="{{ old('phone') }}">
    @error('phone')<p class="err">Enter a valid phone number.</p>@enderror
    <p><button type="submit">Confirm booking</button></p>
  @endif
</form>
@endif
@endsection
