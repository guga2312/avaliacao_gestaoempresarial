@extends('layouts.app')
@section('title','Cadastro de Cliente')

@section('content')
<div class="mx-auto form-xl">
  <div class="glass-card p-4 p-md-5 bg-white">
    <h1 class="h3 mb-4">Cadastro de Cliente</h1>

    @if(session('sucesso'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('sucesso') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('clientes.store') }}" method="POST" class="needs-validation" novalidate>
      @csrf

      <div class="row g-3">
        <div class="col-md-6">
          <div class="form-floating">
            <input name="nome" id="nome" class="form-control" value="{{ old('nome') }}" required>
            <label for="nome">Nome</label>
            <div class="invalid-feedback">Informe o nome.</div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-floating">
            <input name="sobrenome" id="sobrenome" class="form-control" value="{{ old('sobrenome') }}" required>
            <label for="sobrenome">Sobrenome</label>
            <div class="invalid-feedback">Informe o sobrenome.</div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-floating">
            <input name="cpf" id="cpf" class="form-control" inputmode="numeric" placeholder="000.000.000-00" value="{{ old('cpf') }}" required>
            <label for="cpf">CPF</label>
            <div class="invalid-feedback">CPF é obrigatório.</div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-floating">
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
            <label for="email">E-mail</label>
            <div class="invalid-feedback">E-mail inválido.</div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-floating input-loading" id="cepGroup">
            <input name="cep" id="cep" class="form-control" inputmode="numeric" placeholder="00000-000" value="{{ old('cep') }}" required>
            <label for="cep">CEP</label>
            <div class="invalid-feedback">Informe o CEP.</div>
            <span class="position-absolute end-0 top-50 translate-middle-y pe-3 d-none" id="cepSpinner">
              <span class="spinner-border text-primary"></span>
            </span>
          </div>
        </div>
        <div class="col-md-8">
          <div class="form-floating">
            <input name="logradouro" id="logradouro" class="form-control" value="{{ old('logradouro') }}" required>
            <label for="logradouro">Logradouro</label>
            <div class="invalid-feedback">Informe o logradouro.</div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-floating">
            <input name="bairro" id="bairro" class="form-control" value="{{ old('bairro') }}" required>
            <label for="bairro">Bairro</label>
            <div class="invalid-feedback">Informe o bairro.</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-floating">
            <input name="cidade" id="cidade" class="form-control" value="{{ old('cidade') }}" required>
            <label for="cidade">Cidade</label>
            <div class="invalid-feedback">Informe a cidade.</div>
          </div>
        </div>
        <div class="col-md-2">
          <div class="form-floating">
            <input name="uf" id="uf" class="form-control" maxlength="2" value="{{ old('uf') }}" required>
            <label for="uf">UF</label>
            <div class="invalid-feedback">UF (2 letras).</div>
          </div>
        </div>
      </div>

      <div class="d-flex gap-3 mt-4">
        <button class="btn btn-primary px-4">Salvar</button>
        <button type="reset" class="btn btn-outline-secondary">Limpar</button>
      </div>
    </form>
  </div>
</div>

{{-- JS: máscara, validação e ViaCEP com loading --}}
<script>
const $ = (id) => document.getElementById(id);

/* Máscara CPF: 000.000.000-00 */
$('cpf').addEventListener('input', e => {
  const v = e.target.value.replace(/\D/g,'').slice(0,11);
  const parts = [];
  if (v.length > 0) parts.push(v.substring(0,3));
  if (v.length > 3) parts.push(v.substring(3,6));
  if (v.length > 6) parts.push(v.substring(6,9));
  let out = parts.join('.');
  if (v.length > 9) out += '-' + v.substring(9,11);
  e.target.value = out;
});

/* Máscara CEP: 00000-000 */
$('cep').addEventListener('input', e => {
  const v = e.target.value.replace(/\D/g,'').slice(0,8);
  e.target.value = v.length > 5 ? v.substring(0,5)+'-'+v.substring(5) : v;
});

/* UF sempre maiúsculo */
$('uf').addEventListener('input', e => e.target.value = e.target.value.toUpperCase().slice(0,2));

/* Validação Bootstrap */
(() => {
  const form = document.querySelector('.needs-validation');
  form.addEventListener('submit', ev => {
    if (!form.checkValidity()) {
      ev.preventDefault(); ev.stopPropagation();
    }
    form.classList.add('was-validated');
  }, false);
})();

/* ViaCEP com spinner e tolerância a falhas */
$('cep').addEventListener('blur', async (e) => {
  const raw = e.target.value.replace(/\D/g,'');
  const spin = $('cepSpinner');
  const clear = () => ['logradouro','bairro','cidade','uf'].forEach(k => $(k).value = '');
  if (raw.length !== 8) { clear(); return; }

  spin.classList.remove('d-none');
  try {
    const resp = await fetch(`https://viacep.com.br/ws/${raw}/json/`, { cache: 'no-store' });
    const data = await resp.json();
    if (!data || data.erro) { clear(); return; }
    $('logradouro').value = data.logradouro ?? '';
    $('bairro').value     = data.bairro ?? '';
    $('cidade').value     = data.localidade ?? '';
    $('uf').value         = (data.uf ?? '').toUpperCase();
  } catch(_) { /* opcional: toaster */ }
  finally { spin.classList.add('d-none'); }
});
</script>
@endsection
