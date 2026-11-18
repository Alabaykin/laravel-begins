<section class="comments">
    <h2>Комментарии ({{ $comments->count() }})</h2>
    @forelse ($comments as $comment)
        <article class="card">
            <p class="message">{{ $comment->body }}</p>
            <small class="muted">{{ $comment->created_at->format('d.m.Y H:i') }}</small>
        </article>
    @empty
        <p class="muted">Комментариев пока нет.</p>
    @endforelse
    <form method="POST" action="{{ $action }}">
        @csrf
        <label for="body">Добавить комментарий</label>
        <textarea id="body" name="body" rows="3" maxlength="1000" required>{{ old('body') }}</textarea>
        <button type="submit">Отправить комментарий</button>
    </form>
</section>