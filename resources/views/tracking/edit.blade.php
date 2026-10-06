@extends('layouts.app')
@section('title', 'Edit DO')
@section('content')
  <h2>Edit data DO</h2>
  <div class="formbox">
    <form method="post" action="{{ route('do.update', $order) }}">
      @csrf
      @method('PUT')
      @include('tracking._form')
    </form>
  </div>
@endsection
