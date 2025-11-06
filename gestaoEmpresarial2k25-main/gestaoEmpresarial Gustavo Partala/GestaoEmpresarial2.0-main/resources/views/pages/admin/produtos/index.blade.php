@extends('layouts.app')

@section('title','Admin | Produtos')

@section('content')
  <h2 class="mb-3">Produtos</h2>

  @if(session('sucesso'))
    <div class="alert alert-success">{{ session('sucesso') }}</div>
  @endif

  <a href="{{ route('admin.produtos.create') }}" class="btn btn-sm btn-primary mb-3">Novo Produto</a>

  <table class="table table-striped table-hover align-middle">
    <thead>
      <tr>
        <th>#</th>
        <th>Imagem</th>
        <th>Nome</th>
        <th>Preço</th>
        <th>Criado em</th>
        <th class="text-end">Ações</th>
      </tr>
    </thead>
    <tbody>
      @forelse($produtos as $p)
        <tr>
          <td>{{ $p->id }}</td>
          <td style="width:72px;">
            @if(!empty($p->imagem))
              <img
                src="{{ Storage::url($p->imagem) }}"
                alt="Imagem do produto {{ $p->nome }}"
                loading="lazy"
                style="height:48px;width:64px;object-fit:contain;border-radius:6px;border:1px solid #eee;">
            @else
              <span class="badge text-bg-secondary">Sem imagem</span>
            @endif
          </td>
          <td>{{ $p->nome }}</td>
          <td>R$ {{ number_format($p->preco, 2, ',', '.') }}</td>
          <td>{{ optional($p->created_at)->format('d/m/Y H:i') }}</td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('produtos.show', $p->id) }}">
              Ver público
            </a>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.produtos.edit', $p) }}">
              Editar
            </a>
            <form action="{{ route('admin.produtos.destroy', $p) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Excluir produto #{{ $p->id }}? Esta ação é irreversível.');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="text-muted">Nenhum produto cadastrado.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{-- Paginação (ativa apenas se $produtos for paginator) --}}
  @if (method_exists($produtos, 'links'))
    <div class="d-flex justify-content-end">
      {{ $produtos->links() }}
    </div>
  @endif
@endsection
