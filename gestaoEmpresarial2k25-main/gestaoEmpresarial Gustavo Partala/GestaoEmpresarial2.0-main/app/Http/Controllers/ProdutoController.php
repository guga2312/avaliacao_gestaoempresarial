<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Http\Requests\UpdateProdutoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProdutoController extends Controller
{
    /**
     * Lista (admin).
     */
    public function index(): View
    {
        $produtos = Produto::orderByDesc('id')->get();
        return view('pages.admin.produtos.index', compact('produtos'));
    }

    /**
     * Form de criação (admin).
     */
    public function create(): View
    {
        return view('pages.admin.produtos.create');
    }

    /**
     * Exibe um produto (público).
     */
    public function show(int $id): View
    {
        $produto = Produto::findOrFail($id);
        return view('pages.produtos.show', compact('produto'));
    }

    /**
     * Persiste um novo produto (admin).
     */
    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome'      => ['required', 'string', 'max:150'],
            'descricao' => ['required', 'string'],
            'preco'     => ['required', 'numeric', 'min:0'],
            'imagem'    => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Salva a imagem no disco 'public' (requer: php artisan storage:link)
        $dados['imagem'] = $request->file('imagem')->store('products', 'public');

        Produto::create($dados);

        return redirect()
            ->route('admin.produtos.index')
            ->with('sucesso', 'Produto cadastrado com sucesso!');
    }

    /**
     * Form de edição (admin).
     */
    public function edit(Produto $produto): View
    {
        return view('pages.admin.produtos.edit', compact('produto'));
    }

    /**
     * Atualiza um produto (admin).
     */
    public function update(UpdateProdutoRequest $request, Produto $produto): RedirectResponse
    {
        $dados = $request->validated();

        if ($request->hasFile('imagem')) {
            // Remove imagem anterior se existir
            if ($produto->imagem && Storage::disk('public')->exists($produto->imagem)) {
                Storage::disk('public')->delete($produto->imagem);
            }
            $dados['imagem'] = $request->file('imagem')->store('products', 'public');
        }

        $produto->update($dados);

        return redirect()
            ->route('admin.produtos.index')
            ->with('sucesso', 'Produto atualizado com sucesso!');
    }

    /**
     * Exclui um produto (admin).
     */
    public function destroy(Produto $produto): RedirectResponse
    {
        if ($produto->imagem && Storage::disk('public')->exists($produto->imagem)) {
            Storage::disk('public')->delete($produto->imagem);
        }

        $produto->delete();

        return redirect()
            ->route('admin.produtos.index')
            ->with('sucesso', 'Produto excluído com sucesso!');
    }
}
