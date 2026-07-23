@extends('layouts.default_layout')

@section('content')
    <div class="text-center my-3">
        <img src="{{ asset('assets/images/logo.jpg') }}" alt="logo" class="img-fluid" width="250px">
    </div>

    <div class="container">

        <hr>

        <div class="row">

            @foreach ($exercicios as $exercicio)
                <div class="col-3 display-6 mb-3">
                    <span class="badge bg-dark">
                        {{ str_pad($exercicio['exercicio_numero'], 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span>
                        {{ $exercicio['exercicio'] }}
                    </span>
                </div>
            @endforeach

        </div>

        <hr>

    </div>

    <!-- print version -->
    <div class="container mt-5">
        <div class="row">
            <div class="col">
                <a href="{{ route('index') }}" class="btn btn-primary px-5">VOLTAR</a>
            </div>
            <div class="col text-end">
                <a href="{{ route('exercicios.exportar') }}" class="btn btn-secondary px-5">DESCARREGAR EXERCÍCIOS</a>
                <a href="{{ route('exercicios.imprimir') }}" class="btn btn-secondary px-5">IMPRIMIR EXERCÍCIOS</a>
            </div>
        </div>
    </div>
@endsection
