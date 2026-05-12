@extends('layouts.app')

@section('title', 'Редактировать домен - Domain CRM')

@section('content')
    <div class="page-head">
        <div>
            <h1>Редактировать домен</h1>
            <p>{{ $domain->url }}</p>
        </div>
    </div>

    <form class="panel stack" method="POST" action="{{ route('domains.update', $domain) }}">
        @method('PUT')
        @include('domains._form', [
            'submitLabel' => 'Сохранить',
            'cancelUrl' => route('domains.show', $domain),
        ])
    </form>
@endsection
