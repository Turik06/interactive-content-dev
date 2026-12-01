<div class="form-group">
    <label for="title">Заголовок</label>
    <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required>
    @error('title')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="description">Краткое описание</label>
    <textarea id="description" name="description" rows="2">{{ old('description', $post->description) }}</textarea>
    @error('description')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="content">Текст статьи</label>
    <textarea id="content" name="content" rows="8">{{ old('content', $post->content) }}</textarea>
    @error('content')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="status">Статус</label>
    <select id="status" name="status">
        @foreach($statuses as $value => $label)
            <option value="{{ $value }}" @selected(old('status', $post->status) === $value)>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('status')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="scheduled_at">Дата автопубликации (для статуса "Ожидает публикации")</label>
    <input
        type="datetime-local"
        id="scheduled_at"
        name="scheduled_at"
        value="{{ old('scheduled_at', $post->scheduled_at?->format('Y-m-d\TH:i')) }}"
    >
    @error('scheduled_at')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>
