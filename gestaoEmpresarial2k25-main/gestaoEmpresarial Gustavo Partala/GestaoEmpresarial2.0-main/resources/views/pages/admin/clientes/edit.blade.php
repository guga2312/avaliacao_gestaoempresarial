@extends('layouts.app')
@section('title','Editar Cliente')

@section('content')
<div class="mx-auto form-xl">
  <div class="glass-card p-4 p-md-5 bg-white">
    <h1 class="h4 mb-4">Editar Cliente #{{ $cliente->id }}</h1>

    @if($errors->any())
      <div class="alert alert-danger"><ul class="mb-0">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul></div>
    @endif

    <form action="{{ route('admin.clientes.update', $cliente) }}" method="POST" class="needs-validation" novalidate>
      @csrf @method('PUT')

      <div class="row g-3">
        <div class="col-md-6">
          <div class="form-floating">
            <input name="nome" id="nome" class="form-control" value="{{ old('nome', $cliente->nome) }}" required>
            <label for="nome">Nome</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-floating">
            <input name="sobrenome" id="sobrenome" class="form-control" value="{{ old('sobrenome', $cliente->sobrenome) }}" required>
            <label for="sobrenome">Sobrenome</label>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-floating">
            <input name="cpf" id="cpf" class="form-control" value="{{ old('cpf', $cliente->cpf) }}" required>
            <label for="cpf">CPF</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-floating">
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $cliente->email) }}" required>
            <label for="email">E-mail</label>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-floating">
            <input name="cep" id="cep" class="form-control" value="{{ old('cep', $cliente->cep) }}" required>
            <label for="cep">CEP</label>
          </div>
        </div>
        <div class="col-md-8">
          <div class="form-floating">
            <input name="logradouro" id="logradouro" class="form-control" value="{{ old('logradouro', $cliente->logradouro) }}" required>
            <label for="logradouro">Logradouro</label>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-floating">
            <input name="bairro" id="bairro" class="form-control" value="{{ old('bairro', $cliente->bairro) }}" required>
            <label for="bairro">Bairro</label>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-floating">
            <input name="cidade" id="cidade" class="form-control" value="{{ old('cidade', $cliente->cidade) }}" required>
            <label for="cidade">Cidade</label>
          </div>
        </div>
        <div class="col-md-2">
          <div class="form-floating">
            <input name="uf" id="uf" class="form-control" value="{{ old('uf', $cliente->uf) }}" maxlength="2" required>
            <label for="uf">UF</label>
          </div>
        </div>
      </div>

      <div class="d-flex gap-3 mt-4">
        <button class="btn btn-primary">Salvar alterações</button>
        <a href="{{ route('admin.clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </form>
  </div>
</div>
@endsection
