@extends('layouts.app')

@section('title', 'Публикации')

@section('content')
    <div class="heading">
        <h1>{{ request()->boolean('trash') ? 'Корзина публикаций' : 'Публикации' }}</h1>
        <a class="button" href="{{ route('posts.create') }}">Новая публикация</a>
    </div>
    <p>Учебный раздел: все посетители могут создавать, редактировать и обсуждать публикации.</p>
    <form class="filters" method="GET" action="{{ route('posts.index') }}">
        <label>Статус
            <select name="status">
                <option value="">Все</option>
                <option value="published" @selected(request('status') === 'published')>Опубликованные</option>
                <option value="draft" @selected(request('status') === 'draft')>Черновики</option>
            </select>
        </label>
        <label>Категория
            <select name="category">
                <option value="">Все</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }} ({{ $category->posts_count }})</option>
                @endforeach
            </select>
        </label>
        <label class="check"><input type="checkbox" name="recent" value="1" @checked(request()->boolean('recent'))>За 7 дней</label>
        <label class="check"><input type="checkbox" name="trash" value="1" @checked(request()->boolean('trash'))>Корзина</label>
        <button type="submit">Показать</button>
        <a href="{{ route('posts.index') }}">Сбросить</a>
    </form>
    <div class="table-scroll">
        <table>
            <thead><tr><th>Заголовок</th><th>Категория</th><th>Теги</th><th>Статус</th><th>Комментарии</th><th>Действия</th></tr></thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->category?->name ?? 'Без категории' }}</td>
                        <td>
                            @foreach ($post->tags as $tag)
                                <span class="tag">{{ $tag->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $post->is_published ? 'Опубликовано' : 'Черновик' }}</td>
                        <td>{{ $post->comments_count }}</td>
                        <td>
                            @if ($post->trashed())
                                <form method="POST" action="{{ route('posts.restore', $post->id) }}">
                                    @csrf
                                    <button type="submit">Восстановить</button>
                                </form>
                            @else
                                <a href="{{ route('posts.show', $post) }}">Открыть</a>
                                <a href="{{ route('posts.edit', $post) }}">Изменить</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Публикаций пока нет.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.pagination', ['paginator' => $posts])
@endsection