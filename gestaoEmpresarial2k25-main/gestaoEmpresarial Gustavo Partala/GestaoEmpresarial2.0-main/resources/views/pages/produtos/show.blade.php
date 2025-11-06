@extends('layouts.app')
@section('title', $produto->nome)
@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <img src="{{ Storage::url($produto->imagem) }}" class="card-img-top" alt="{{ $produto->nome }}">
      <div class="card-body">
        <h3 class="card-title">{{ $produto->nome }}</h3>
        <p class="card-text text-muted mb-2">R$ {{ number_format($produto->preco,2,',','.') }}</p>
        <p class="card-text">{{ $produto->descricao }}</p>
        <a href="{{ url('/') }}" class="btn btn-outline-primary">Voltar</a>
      </div>
    </div>
  </div>
</div>
@endsection
