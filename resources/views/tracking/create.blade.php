@extends('layouts.app')
@section('title', 'Tambah DO')
@section('content')
  <h2>Tambah data DO</h2>
  <div class="formbox">
    <form method="post" action="{{ route('do.store') }}">
      @csrf
      @include('tracking._form')
    </form>
  </div>
@endsection
