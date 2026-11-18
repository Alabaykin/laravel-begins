<label for="name">Имя</label>
<input id="name" name="name" value="{{ old('name', $submission?->name) }}" autocomplete="name" maxlength="100" required>

<label for="email">Электронная почта</label>
<input id="email" name="email" type="email" value="{{ old('email', $submission?->email) }}" autocomplete="email" maxlength="254" required>

<label for="subject">Тема</label>
<input id="subject" name="subject" value="{{ old('subject', $submission?->subject) }}" maxlength="150" required>

<label for="message">Сообщение (от 10 до 5 000 символов)</label>
<textarea id="message" name="message" rows="5" minlength="10" maxlength="5000" required>{{ old('message', $submission?->message) }}</textarea>

@if ($submission)
    <label class="check">
        <input type="checkbox" name="is_reviewed" value="1" @checked(old('is_reviewed', $submission->is_reviewed))>
        Заявка рассмотрена
    </label>
@endif