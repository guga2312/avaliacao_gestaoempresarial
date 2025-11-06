<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;


// Home: leva direto ao formulário de cadastro (conforme a atividade)
Route::redirect('/', '/clientes/create')->name('home');

// clientes (público)
Route::get('/clientes/create', [ClienteController::class, 'create'])->name('clientes.create');
Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');

// admin - clientes
Route::get('/admin/clientes', [ClienteController::class, 'index'])->name('admin.clientes.index');

// admin - produtos
Route::get('/admin/produtos', [ProdutoController::class, 'index'])->name('admin.produtos.index');
Route::get('/admin/produtos/create', [ProdutoController::class, 'create'])->name('admin.produtos.create');
Route::post('/admin/produtos', [ProdutoController::class, 'store'])->name('admin.produtos.store');

// página pública de produto
Route::get('/produto/{id}', [ProdutoController::class, 'show'])->name('produtos.show');


// ADMIN — Clientes: editar/atualizar/excluir
Route::get   ('/admin/clientes/{cliente}/edit',   [ClienteController::class, 'edit'])->name('admin.clientes.edit');
Route::put   ('/admin/clientes/{cliente}',        [ClienteController::class, 'update'])->name('admin.clientes.update');
Route::delete('/admin/clientes/{cliente}',        [ClienteController::class, 'destroy'])->name('admin.clientes.destroy');

// ADMIN — Produtos: editar/atualizar/excluir
Route::get   ('/admin/produtos/{produto}/edit',   [ProdutoController::class, 'edit'])->name('admin.produtos.edit');
Route::put   ('/admin/produtos/{produto}',        [ProdutoController::class, 'update'])->name('admin.produtos.update');
Route::delete('/admin/produtos/{produto}',        [ProdutoController::class, 'destroy'])->name('admin.produtos.destroy');
