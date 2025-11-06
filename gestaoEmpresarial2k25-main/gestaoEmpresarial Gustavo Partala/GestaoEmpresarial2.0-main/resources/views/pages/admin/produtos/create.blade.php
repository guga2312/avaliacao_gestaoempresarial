@extends('layouts.app')
@section('title','Admin | Novo Produto')
@section('content')
<h2 class="mb-3">Novo Produto</h2>

@if($errors->any())
  <div class="alert alert-danger"><ul class="mb-0">
    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
  </ul></div>
@endif

<form action="{{ route('admin.produtos.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
  @csrf
  <div class="col-md-6">
    <label class="form-label">Nome</label>
    <input name="nome" class="form-control" value="{{ old('nome') }}" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Preço (R$)</label>
    <input type="number" step="0.01" min="0" name="preco" class="form-control" value="{{ old('preco') }}" required>
  </div>
  <div class="col-md-12">
    <label class="form-label">Descrição</label>
    <textarea name="descricao" rows="4" class="form-control" required>{{ old('descricao') }}</textarea>
  </div>
  <div class="col-md-6">
    <label class="form-label">Imagem</label>
    <input type="file" name="imagem" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Salvar</button>
    <a href="{{ route('admin.produtos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
  </div>
</form>
@endsection
