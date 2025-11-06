<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClienteController extends Controller
{
    /**
     * Formulário público de cadastro de cliente.
     */
    public function create(): View
    {
        return view('pages.cadastro');
    }

    /**
     * Persiste um novo cliente (público).
     */
    public function store(StoreClienteRequest $request): RedirectResponse
    {
        Cliente::create($request->validated());

        return redirect()
            ->route('clientes.create')
            ->with('sucesso', 'Cadastro realizado com sucesso!');
    }

    /**
     * Lista de clientes (admin).
     */
    public function index(): View
    {
        $clientes = Cliente::latest('id')->get();

        return view('pages.admin.clientes.index', compact('clientes'));
    }

    /**
     * Formulário de edição (admin).
     */
    public function edit(Cliente $cliente): View
    {
        return view('pages.admin.clientes.edit', compact('cliente'));
    }

    /**
     * Atualiza um cliente (admin).
     */
    public function update(UpdateClienteRequest $request, Cliente $cliente): RedirectResponse
    {
        $cliente->update($request->validated());

        return redirect()
            ->route('admin.clientes.index')
            ->with('sucesso', 'Cliente atualizado com sucesso!');
    }

    /**
     * Exclui um cliente (admin).
     */
    public function destroy(Cliente $cliente): RedirectResponse
    {
        $cliente->delete();

        return redirect()
            ->route('admin.clientes.index')
            ->with('sucesso', 'Cliente excluído com sucesso!');
    }
}
