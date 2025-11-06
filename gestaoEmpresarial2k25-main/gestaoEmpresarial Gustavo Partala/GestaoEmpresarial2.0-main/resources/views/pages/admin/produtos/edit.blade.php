@extends('layouts.app')
@section('title','Editar Produto')

@section('content')
<div class="mx-auto form-xl">
  <div class="glass-card p-4 p-md-5 bg-white">
    <h1 class="h4 mb-4">Editar Produto #{{ $produto->id }}</h1>

    @if($errors->any())
      <div class="alert alert-danger"><ul class="mb-0">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul></div>
    @endif

    <form action="{{ route('admin.produtos.update', $produto) }}" method="POST" enctype="multipart/form-data" class="row g-3">
      @csrf @method('PUT')

      <div class="col-md-6">
        <div class="form-floating">
          <input name="nome" id="nome" class="form-control" value="{{ old('nome', $produto->nome) }}" required>
          <label for="nome">Nome</label>
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-floating">
          <input type="number" step="0.01" min="0" name="preco" id="preco" class="form-control" value="{{ old('preco', $produto->preco) }}" required>
          <label for="preco">Preço (R$)</label>
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-floating">
          <textarea name="descricao" id="descricao" class="form-control" style="height: 140px" required>{{ old('descricao', $produto->descricao) }}</textarea>
          <label for="descricao">Descrição</label>
        </div>
      </div>

      <div class="col-md-6">
        <label class="form-label">Imagem atual</label>
        <div class="d-flex align-items-center gap-3">
          <img src="{{ Storage::url($produto->imagem) }}" alt="{{ $produto->nome }}" style="height:64px;width:auto;border-radius:.5rem;">
          <span class="text-muted small">{{ $produto->imagem }}</span>
        </div>
      </div>
      <div class="col-md-6">
        <label class="form-label">Nova imagem (opcional)</label>
        <input type="file" name="imagem" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        <div class="form-text">Se enviar uma nova imagem, a antiga será removida.</div>
      </div>

      <div class="col-12 d-flex gap-3 mt-2">
        <button class="btn btn-primary">Salvar alterações</button>
        <a href="{{ route('admin.produtos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </form>
  </div>
</div>
@endsection
