@extends('layouts.app')

@section('title', 'Домены - Domain CRM')

@section('content')
    <div class="page-head">
        <div>
            <h1>Домены</h1>
            <p>Список ваших доменов, настройки проверок и последний результат.</p>
        </div>
        <a class="btn primary" href="{{ route('domains.create') }}">Добавить домен</a>
    </div>

    <section class="panel">
        @if ($domains->isEmpty())
            <div class="empty">Пока нет доменов для мониторинга.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Домен</th>
                            <th>Статус</th>
                            <th>Проверка</th>
                            <th>Последний лог</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($domains as $domain)
                            <tr>
                                <td>
                                    <strong>{{ $domain->name ?: parse_url($domain->url, PHP_URL_HOST) }}</strong><br>
                                    <span class="mono muted">{{ $domain->url }}</span>
                                </td>
                                <td>
                                    @if ($domain->last_is_available === true)
                                        <span class="status up">Доступен</span>
                                    @elseif ($domain->last_is_available === false)
                                        <span class="status down">Недоступен</span>
                                    @else
                                        <span class="status unknown">Нет данных</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $domain->check_method }} · каждые {{ $domain->check_interval_minutes }} мин<br>
                                    <span class="muted">таймаут {{ $domain->timeout_seconds }} сек</span>
                                </td>
                                <td>
                                    @if ($domain->latestCheck)
                                        {{ $domain->latestCheck->checked_at->format('d.m.Y H:i') }}<br>
                                        <span class="muted">HTTP {{ $domain->latestCheck->status_code ?? '-' }}, {{ $domain->latestCheck->response_time_ms }} мс</span>
                                    @else
                                        <span class="muted">Ожидает первой проверки</span>
                                    @endif
                                </td>
                                <td>
                                    <a class="btn" href="{{ route('domains.show', $domain) }}">Открыть</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">{{ $domains->links() }}</div>
        @endif
    </section>
@endsection
