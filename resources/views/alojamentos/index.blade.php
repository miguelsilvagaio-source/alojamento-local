
@extends('layouts.app')

@section('title', 'Alojamentos')

@section('content')

<div class="container">

    <div class="intro">
        <h1>Encontra o teu alojamento</h1>
        <p>Descobre alojamentos em diferentes cidades de Portugal.</p>
    </div>

    <form action="{{ route('alojamentos.index') }}" method="GET" class="filtro">

        <label for="tipologia">Filtrar por tipologia:</label>

        <select name="tipologia" id="tipologia">
            <option value="">Todas</option>
            <option value="T0" {{ request('tipologia') == 'T0' ? 'selected' : '' }}>T0</option>
            <option value="T1" {{ request('tipologia') == 'T1' ? 'selected' : '' }}>T1</option>
            <option value="T2" {{ request('tipologia') == 'T2' ? 'selected' : '' }}>T2</option>
            <option value="T3" {{ request('tipologia') == 'T3' ? 'selected' : '' }}>T3</option>
        </select>

        <button type="submit">Filtrar</button>

    </form>

    <div class="alojamentos">

        @forelse($alojamentos as $alojamento)

            <div class="alojamento-card">

                <h2>{{ $alojamento->nome }}</h2>

                <p>{{ $alojamento->cidade->nome }}</p>

                <p>{{ $alojamento->morada }}</p>

                <p>Tipologia: {{ $alojamento->tipologia }}</p>

                <p>Capacidade: {{ $alojamento->capacidade }} pessoas</p>

                <p class="preco">{{ number_format($alojamento->preco_noite, 2, ',', '.') }} € / noite</p>

                <a href="{{ route('alojamentos.show', $alojamento->id) }}">
                    Ver detalhes
                </a>

            </div>

        @empty

            <p>Não existem alojamentos para esta tipologia.</p>

        @endforelse

    </div>

</div>

@endsection
