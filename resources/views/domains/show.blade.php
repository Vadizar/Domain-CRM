@extends('layouts.app')

@section('title', $domain->url.' - Domain CRM')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $domain->name ?: parse_url($domain->url, PHP_URL_HOST) }}</h1>
            <p class="mono">{{ $domain->url }}</p>
        </div>
        <div class="actions">
            <form method="POST" action="{{ route('domains.check', $domain) }}">
                @csrf
                <button class="btn primary" type="submit">Проверить сейчас</button>
            </form>
            <a class="btn" href="{{ route('domains.edit', $domain) }}">Редактировать</a>
            <form method="POST" action="{{ route('domains.destroy', $domain) }}">
                @csrf
                @method('DELETE')
                <button class="btn danger" type="submit">Удалить</button>
            </form>
        </div>
    </div>

    <section class="panel stack" style="margin-bottom: 16px;">
        <h2>Настройки</h2>
        <div class="grid">
            <div>
                <span class="muted">Автопроверка</span><br>
                <strong>{{ $domain->is_active ? 'включена' : 'выключена' }}</strong>
            </div>
            <div>
                <span class="muted">Метод</span><br>
                <strong>{{ $domain->check_method }}</strong>
            </div>
            <div>
                <span class="muted">Интервал</span><br>
                <strong>{{ $domain->check_interval_minutes }} мин</strong>
            </div>
            <div>
                <span class="muted">Таймаут</span><br>
                <strong>{{ $domain->timeout_seconds }} сек</strong>
            </div>
        </div>
    </section>

    <section class="panel">
        <h2>История проверок</h2>

        @if ($checks->isEmpty())
            <div class="empty">История пока пустая.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Результат</th>
                            <th>Код</th>
                            <th>Время</th>
                            <th>Ошибка</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($checks as $check)
                            <tr>
                                <td>{{ $check->checked_at->format('d.m.Y H:i:s') }}</td>
                                <td>
                                    <span class="status {{ $check->is_available ? 'up' : 'down' }}">
                                        {{ $check->is_available ? 'Доступен' : 'Недоступен' }}
                                    </span>
                                </td>
                                <td>{{ $check->status_code ?? '-' }}</td>
                                <td>{{ $check->response_time_ms }} мс</td>
                                <td>{{ $check->error ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">{{ $checks->links() }}</div>
        @endif
    </section>
@endsection
