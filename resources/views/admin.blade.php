@extends('layout')
@section('content')
<h1>Upcoming bookings</h1>
<p class="sub">Today and later. Cancelling frees the slot for new customers.</p>
@forelse ($days as $date => $bookings)
  <div class="card">
    <h3 style="margin-top:0">{{ \Carbon\Carbon::parse($date)->format('l, j F') }} <span class="muted">({{ $bookings->where('status', 'booked')->count() }} booked)</span></h3>
    <table>
      @foreach ($bookings as $b)
        <tr>
          <td>{{ $b->starts_at->format('H:i') }}</td>
          <td>{{ $b->customer_name }}<br><span class="muted">{{ $b->phone }}</span></td>
          <td>{{ $b->service->name }}</td>
          <td><span class="pill {{ $b->status }}">{{ $b->status }}</span></td>
          <td>@if ($b->status === 'booked')<form method="post" action="{{ route('admin.cancel', $b) }}">@csrf<button class="ghost" type="submit">Cancel</button></form>@endif</td>
        </tr>
      @endforeach
    </table>
  </div>
@empty
  <div class="card"><p class="muted">No bookings yet.</p></div>
@endforelse
@endsection
