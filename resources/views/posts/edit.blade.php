@extends('layouts.app')

@section('title', 'Редактирование публикации')

@section('content')
    <h1>Редактирование публикации</h1>
    <form method="POST" action="{{ route('posts.update', $post) }}">
        @csrf
        @method('PUT')
        @include('posts.form')
        <button type="submit">Сохранить изменения</button>
        <a href="{{ route('posts.show', $post) }}">Отмена</a>
    </form>
@endsection