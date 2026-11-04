@extends('layouts.app')

@section('title', 'Новая заявка')

@section('content')
    <h1>Новая заявка</h1>
    <p>Все поля обязательны. Заявки видны всем посетителям.</p>
    @if ($errors->any())
        <div class="notice error" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('submissions.store') }}">
        @csrf
        <label for="name">Имя</label>
        <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="100" required>

        <label for="email">Электронная почта</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="254" required>

        <label for="subject">Тема</label>
        <input id="subject" name="subject" value="{{ old('subject') }}" maxlength="150" required>

        <label for="message">Сообщение (от 10 до 5 000 символов)</label>
        <textarea id="message" name="message" rows="5" minlength="10" maxlength="5000" required>{{ old('message') }}</textarea>

        <button type="submit">Отправить заявку</button>
    </form>
@endsection
