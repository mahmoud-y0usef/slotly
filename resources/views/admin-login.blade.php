@extends('layout')
@section('content')
<h1>Shop admin</h1>
<p class="sub">Enter the shop PIN.</p>
<form class="card" method="post" action="{{ route('admin.login') }}" style="max-width:340px">
  @csrf
  <label class="f" for="pin">PIN</label>
  <input id="pin" type="password" name="pin" autofocus>
  @error('pin')<p class="err">{{ $message }}</p>@enderror
  <p><button type="submit">Sign in</button></p>
</form>
@endsection
