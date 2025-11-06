@extends('layouts.app')

@section('title','Admin | Clientes')

@section('content')
  <h2 class="mb-3">Clientes</h2>

  @if(session('sucesso'))
    <div class="alert alert-success">{{ session('sucesso') }}</div>
  @endif

  <table class="table table-striped table-hover align-middle">
    <thead>
      <tr>
        <th>#</th>
        <th>Nome</th>
        <th>CPF</th>
        <th>E-mail</th>
        <th>Cidade/UF</th>
        <th>CEP</th>
        <th>Criado em</th>
        <th class="text-end">Ações</th>
      </tr>
    </thead>
    <tbody>
      @forelse($clientes as $c)
        <tr>
          <td>{{ $c->id }}</td>
          <td>{{ $c->nome }} {{ $c->sobrenome }}</td>
          <td>{{ $c->cpf }}</td>
          <td>{{ $c->email }}</td>
          <td>{{ $c->cidade }}/{{ $c->uf }}</td>
          <td>{{ $c->cep }}</td>
          <td>{{ optional($c->created_at)->format('d/m/Y H:i') }}</td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary"
               href="{{ route('admin.clientes.edit', $c) }}">
              Editar
            </a>

            <form action="{{ route('admin.clientes.destroy', $c) }}"
                  method="POST" class="d-inline"
                  onsubmit="return confirm('Excluir cliente #{{ $c->id }}? Esta ação é irreversível.');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger">
                Excluir
              </button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="8" class="text-muted">Nenhum cliente cadastrado.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{-- Se houver paginação no controller (->paginate()):
  <div class="d-flex justify-content-end">
    {{ $clientes->links() }}
  </div>
  --}}
@endsection
