@extends('layouts.app')

@section('title', 'Добавить домен - Domain CRM')

@section('content')
    <div class="page-head">
        <div>
            <h1>Добавить домен</h1>
            <p>Укажите URL, метод проверки и частоту мониторинга.</p>
        </div>
    </div>

    <form class="panel stack" method="POST" action="{{ route('domains.store') }}">
        @include('domains._form', [
            'submitLabel' => 'Добавить',
            'cancelUrl' => route('domains.index'),
        ])
    </form>
@endsection
