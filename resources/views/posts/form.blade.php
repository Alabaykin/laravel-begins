<label for="title">Заголовок</label>
<input id="title" name="title" value="{{ old('title', $post->title) }}" maxlength="150" required>

<label for="content">Текст (от 10 до 10 000 символов)</label>
<textarea id="content" name="content" rows="7" minlength="10" maxlength="10000" required>{{ old('content', $post->content) }}</textarea>

<label for="category_id">Категория</label>
<select id="category_id" name="category_id">
    <option value="">Без категории</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}" @selected((string) old('category_id', $post->category_id) === (string) $category->id)>{{ $category->name }}</option>
    @endforeach
</select>

<label for="new_category">Или новая категория</label>
<input id="new_category" name="new_category" value="{{ old('new_category') }}" maxlength="100">
<small class="muted">Если заполнено, публикация получит новую категорию.</small>

<fieldset>
    <legend>Теги</legend>
    @foreach ($tags as $tag)
        <label class="check">
            <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, old('tags', $post->tags->modelKeys())))>
            {{ $tag->name }}
        </label>
    @endforeach
    <label for="new_tags">Новые теги через запятую</label>
    <input id="new_tags" name="new_tags" value="{{ old('new_tags') }}" maxlength="255" placeholder="Laravel, PHP">
</fieldset>

<label class="check">
    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))>
    Опубликовано
</label>