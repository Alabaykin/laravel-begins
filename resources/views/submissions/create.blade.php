@extends('layouts.app')

@section('title', 'Новая заявка')

@section('content')
    <h1>Новая заявка</h1>
    <p>Все поля обязательны. Заявки и комментарии видны всем посетителям учебного приложения.</p>
    <form method="POST" action="{{ route('submissions.store') }}">
        @csrf
        @include('submissions.form', ['submission' => null])
        <button type="submit">Отправить заявку</button>
    </form>
@endsection