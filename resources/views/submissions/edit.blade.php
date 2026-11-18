@extends('layouts.app')

@section('title', 'Редактирование заявки')

@section('content')
    <h1>Редактирование заявки №{{ $submission->id }}</h1>
    <form method="POST" action="{{ route('submissions.update', $submission) }}">
        @csrf
        @method('PUT')
        @include('submissions.form')
        <button type="submit">Сохранить изменения</button>
        <a href="{{ route('submissions.show', $submission) }}">Отмена</a>
    </form>
@endsection