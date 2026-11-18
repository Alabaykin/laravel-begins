@extends('layouts.app')

@section('title', $submission->subject)

@section('content')
    <p><a href="{{ route('submissions.index') }}">← Все заявки</a></p>
    <h1>{{ $submission->subject }}</h1>
    <p>{{ $submission->name }} · {{ $submission->email }}</p>
    <p class="muted">{{ $submission->created_at->format('d.m.Y H:i') }} · {{ $submission->is_reviewed ? 'Рассмотрена' : 'Новая' }}</p>
    <div class="card message">{{ $submission->message }}</div>
    <div class="actions">
        <a class="button" href="{{ route('submissions.edit', $submission) }}">Редактировать</a>
        <form method="POST" action="{{ route('submissions.destroy', $submission) }}">
            @csrf
            @method('DELETE')
            <button class="danger" type="submit">В корзину</button>
        </form>
    </div>
    @include('partials.comments', [
        'comments' => $submission->comments,
        'action' => route('submissions.comments.store', $submission),
    ])
@endsection