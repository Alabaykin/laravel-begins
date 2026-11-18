@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <p><a href="{{ route('posts.index') }}">← Все публикации</a></p>
    <h1>{{ $post->title }}</h1>
    <p class="muted">
        {{ $post->created_at->format('d.m.Y H:i') }} · {{ $post->is_published ? 'Опубликовано' : 'Черновик' }} ·
        @if ($post->category)
            <a href="{{ route('posts.index', ['category' => $post->category_id]) }}">{{ $post->category->name }}</a>
        @else
            Без категории
        @endif
    </p>
    <p>
        @foreach ($post->tags as $tag)
            <span class="tag">{{ $tag->name }}</span>
        @endforeach
    </p>
    <article class="card message">{{ $post->content }}</article>
    <div class="actions">
        <a class="button" href="{{ route('posts.edit', $post) }}">Редактировать</a>
        <form method="POST" action="{{ route('posts.destroy', $post) }}">
            @csrf
            @method('DELETE')
            <button class="danger" type="submit">В корзину</button>
        </form>
        <a href="{{ route('api.posts.show', $post) }}">Открыть JSON</a>
    </div>
    @include('partials.comments', ['comments' => $post->comments, 'action' => route('posts.comments.store', $post)])
@endsection