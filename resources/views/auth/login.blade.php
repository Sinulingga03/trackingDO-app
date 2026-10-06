@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
  <div class="formbox login">
    <h2 style="margin-top:0">Masuk</h2>
    @if ($errors->any())
      <div class="alert err"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <form method="post" action="{{ route('login') }}" class="grid">
      @csrf
      <div class="full"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus></div>
      <div class="full"><label>Password</label><input type="password" name="password" required></div>
      <div class="full"><label style="display:flex;gap:6px;align-items:center"><input type="checkbox" name="remember" value="1" style="width:auto"> Ingat saya</label></div>
      <div class="full"><button type="submit" class="btn" style="width:100%">Masuk</button></div>
    </form>
  </div>
@endsection
