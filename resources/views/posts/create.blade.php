@extends('layouts.app')

@section('title', 'Новая публикация')

@section('content')
    <h1>Новая публикация</h1>
    <form method="POST" action="{{ route('posts.store') }}">
        @csrf
        @include('posts.form')
        <button type="submit">Создать публикацию</button>
        <a href="{{ route('posts.index') }}">Отмена</a>
    </form>
@endsection