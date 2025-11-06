<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Gestão Empresarial')</title>
  @vite('resources/js/app.js')
</head>
<body class="bg-body brand-gradient">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="{{ route('home') }}">Gestão</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topnav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="topnav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('clientes.create') ? 'active fw-semibold' : '' }}"
             href="{{ route('clientes.create') }}">Cadastro Cliente</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.clientes.*') ? 'active fw-semibold' : '' }}"
             href="{{ route('admin.clientes.index') }}">Admin Clientes</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.produtos.*') ? 'active fw-semibold' : '' }}"
             href="{{ route('admin.produtos.index') }}">Admin Produtos</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<main class="container py-5">
  @yield('content')
</main>

</body>
</html>
