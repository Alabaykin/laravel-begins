<header>
    <a class="brand" href="{{ route('home') }}">
        <img src="{{ asset('images/logo.svg') }}" width="32" height="32" alt="Логотип">
        Бюро заявок
    </a>
    <nav aria-label="Основное меню">
        <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Новая заявка</a>
        <a href="{{ route('submissions.index') }}" @if(request()->routeIs('submissions.index')) aria-current="page" @endif>Все заявки</a>
        <a href="{{ route('posts.index') }}" @if(request()->routeIs('posts.*')) aria-current="page" @endif>Публикации</a>
        <a href="{{ url('/api/posts') }}">JSON API</a>
    </nav>
</header>
