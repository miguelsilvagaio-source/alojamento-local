
@extends('layouts.app')

@section('title', $cidade->nome)

@section('content')

<div class="container">

    <div class="intro">
        <h1>{{ $cidade->nome }}</h1>
        <p>{{ $cidade->descricao }}</p>
        <p>Distrito: {{ $cidade->distrito }}</p>
    </div>

    <h2>Alojamentos nesta cidade</h2>

    <div class="alojamentos">

        @forelse($cidade->alojamentos as $alojamento)

            <div class="alojamento-card">

                <h2>{{ $alojamento->nome }}</h2>

                <p>{{ $alojamento->tipologia }}</p>

                <p>{{ number_format($alojamento->preco_noite, 2, ',', '.') }} € / noite</p>

                <a href="{{ route('alojamentos.show', $alojamento->id) }}">
                    Ver detalhes
                </a>

            </div>

        @empty

            <p>Não existem alojamentos nesta cidade.</p>

        @endforelse

    </div>

    <br>

    <a href="{{ route('alojamentos.index') }}">Voltar aos alojamentos</a>

</div>

@endsection
