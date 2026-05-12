@csrf

<div class="grid">
    <div class="field">
        <label for="name">Название</label>
        <input id="name" name="name" type="text" value="{{ old('name', $domain->name) }}" placeholder="Production">
    </div>

    <div class="field full">
        <label for="url">Домен или URL</label>
        <input id="url" name="url" type="text" value="{{ old('url', $domain->url) }}" placeholder="example.com" required>
    </div>

    <div class="field">
        <label for="check_interval_minutes">Интервал, минут</label>
        <input id="check_interval_minutes" name="check_interval_minutes" type="number" min="1" max="1440" value="{{ old('check_interval_minutes', $domain->check_interval_minutes) }}" required>
    </div>

    <div class="field">
        <label for="timeout_seconds">Таймаут, секунд</label>
        <input id="timeout_seconds" name="timeout_seconds" type="number" min="1" max="60" value="{{ old('timeout_seconds', $domain->timeout_seconds) }}" required>
    </div>

    <div class="field">
        <label for="check_method">Метод</label>
        <select id="check_method" name="check_method" required>
            @foreach ($methods as $method)
                <option value="{{ $method }}" @selected(old('check_method', $domain->check_method) === $method)>{{ $method }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <span class="muted">Состояние</span>
        <label class="check-row">
            <input name="is_active" type="checkbox" value="1" @checked(old('is_active', $domain->is_active))>
            Проверять автоматически
        </label>
    </div>

    <div class="field full">
        <label class="check-row">
            <input name="notify_on_failure" type="checkbox" value="1" @checked(old('notify_on_failure', $domain->notify_on_failure))>
            Отправлять email при переходе домена в состояние недоступности
        </label>
    </div>
</div>

<div class="actions">
    <button class="btn primary" type="submit">{{ $submitLabel }}</button>
    <a class="btn" href="{{ $cancelUrl }}">Отмена</a>
</div>
