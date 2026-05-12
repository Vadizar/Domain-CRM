@extends('layouts.app')

@section('title', 'Регистрация - Domain CRM')

@section('content')
    <div class="page-head">
        <div>
            <h1>Регистрация</h1>
            <p>Создайте аккаунт, чтобы вести отдельный список доменов и историю проверок.</p>
        </div>
    </div>

    <form class="panel stack" method="POST" action="{{ route('register') }}" style="max-width: 520px;">
        @csrf

        <div class="field">
            <label for="name">Имя</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>
        </div>

        <div class="field">
            <label for="password">Пароль</label>
            <input id="password" name="password" type="password" required>
        </div>

        <div class="field">
            <label for="password_confirmation">Повтор пароля</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required>
        </div>

        <div class="actions">
            <button class="btn primary" type="submit">Зарегистрироваться</button>
            <a class="btn" href="{{ route('login') }}">Уже есть аккаунт</a>
        </div>
    </form>
@endsection
