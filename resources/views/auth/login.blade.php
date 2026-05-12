@extends('layouts.app')

@section('title', 'Вход - Domain CRM')

@section('content')
    <div class="page-head">
        <div>
            <h1>Вход</h1>
            <p>Доступ к мониторингу доменов защищен учетной записью.</p>
        </div>
    </div>

    <form class="panel stack" method="POST" action="{{ route('login') }}" style="max-width: 460px;">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="field">
            <label for="password">Пароль</label>
            <input id="password" name="password" type="password" required>
        </div>

        <label class="check-row">
            <input name="remember" type="checkbox" value="1">
            Запомнить меня
        </label>

        <div class="actions">
            <button class="btn primary" type="submit">Войти</button>
            <a class="btn" href="{{ route('register') }}">Создать аккаунт</a>
        </div>
    </form>
@endsection
