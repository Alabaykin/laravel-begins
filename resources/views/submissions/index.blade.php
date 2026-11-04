@extends('layouts.app')

@section('title', 'Все заявки')

@section('content')
    <h1>Все заявки</h1>
    <div class="table-scroll">
        <table>
            <thead>
                <tr><th scope="col">Имя</th><th scope="col">Почта</th><th scope="col">Тема</th><th scope="col">Сообщение</th></tr>
            </thead>
            <tbody>
                @forelse ($submissions as $submission)
                    <tr>
                        <td>{{ $submission['name'] }}</td>
                        <td>{{ $submission['email'] }}</td>
                        <td>{{ $submission['subject'] }}</td>
                        <td class="message">{{ $submission['message'] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Пока заявок нет.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
