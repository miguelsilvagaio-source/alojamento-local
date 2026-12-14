
@extends('layouts.app')

@section('title', $alojamento->nome)

@section('content')

<div class="container">

    <div class="intro">
        <h1>{{ $alojamento->nome }}</h1>
        <p>{{ $alojamento->cidade->nome }}</p>
    </div>

    <div class="alojamento-card">

        <h2>Informações do alojamento</h2>

        <p><strong>Morada:</strong> {{ $alojamento->morada }}</p>

        <p><strong>Tipologia:</strong> {{ $alojamento->tipologia }}</p>

        <p><strong>Capacidade:</strong> {{ $alojamento->capacidade }} pessoas</p>

        <p><strong>Preço:</strong> {{ number_format($alojamento->preco_noite, 2, ',', '.') }} € por noite</p>

        <h3>Descrição</h3>

        <p>{{ $alojamento->descricao }}</p>

        <br>

        <a href="{{ route('alojamentos.index') }}">Voltar aos alojamentos</a>

        <a href="{{ route('cidades.show', $alojamento->cidade->id) }}">
            Ver cidade
        </a>

    </div>

</div>

@endsection
