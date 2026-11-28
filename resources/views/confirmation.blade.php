@extends('layout')
@section('content')
<div class="card">
  <h1>You are booked</h1>
  <p class="sub">Booking #{{ $booking->id }}</p>
  <table>
    <tr><th>Service</th><td>{{ $booking->service->name }} (EGP {{ $booking->service->price }})</td></tr>
    <tr><th>When</th><td>{{ $booking->starts_at->format('l, j F, H:i') }} to {{ $booking->ends_at->format('H:i') }}</td></tr>
    <tr><th>Name</th><td>{{ $booking->customer_name }}</td></tr>
    <tr><th>Phone</th><td>{{ $booking->phone }}</td></tr>
  </table>
  <p><a class="btn" href="{{ route('book') }}">Book another</a></p>
</div>
@endsection
