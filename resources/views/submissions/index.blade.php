@extends('layouts.app')

@section('title', 'Все заявки')

@section('content')
    <div class="heading">
        <h1>{{ request()->boolean('trash') ? 'Корзина заявок' : 'Все заявки' }}</h1>
        <a class="button" href="{{ route('home') }}">Новая заявка</a>
    </div>
    <form class="filters" method="GET" action="{{ route('submissions.index') }}">
        <label>Статус
            <select name="reviewed">
                <option value="">Все</option>
                <option value="0" @selected(request('reviewed') === '0')>Новые</option>
                <option value="1" @selected(request('reviewed') === '1')>Рассмотренные</option>
            </select>
        </label>
        <label class="check"><input type="checkbox" name="trash" value="1" @checked(request()->boolean('trash'))>Корзина</label>
        <button type="submit">Показать</button>
        <a href="{{ route('submissions.index') }}">Сбросить</a>
    </form>
    <div class="table-scroll">
        <table>
            <thead>
                <tr><th>Имя</th><th>Почта</th><th>Тема</th><th>Статус</th><th>Комментарии</th><th>Действия</th></tr>
            </thead>
            <tbody>
                @forelse ($submissions as $submission)
                    <tr>
                        <td>{{ $submission->name }}</td>
                        <td>{{ $submission->email }}</td>
                        <td>{{ $submission->subject }}</td>
                        <td>{{ $submission->is_reviewed ? 'Рассмотрена' : 'Новая' }}</td>
                        <td>{{ $submission->comments_count }}</td>
                        <td>
                            @if ($submission->trashed())
                                <form method="POST" action="{{ route('submissions.restore', $submission->id) }}">
                                    @csrf
                                    <button type="submit">Восстановить</button>
                                </form>
                            @else
                                <a href="{{ route('submissions.show', $submission) }}">Открыть</a>
                                <a href="{{ route('submissions.edit', $submission) }}">Изменить</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Заявок пока нет.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.pagination', ['paginator' => $submissions])
@endsection