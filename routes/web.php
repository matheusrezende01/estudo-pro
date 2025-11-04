<?php

use App\Livewire\Auth\Login as AuthLogin;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produto\ProdutoEdit;
use App\Livewire\Produto\ProdutoIndex;
use Illuminate\Auth\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
Route::get('/login', AuthLogin::class)->name('login');
Route::get('/produtos', ProdutoIndex::class)->name('produtos.index');
Route::get('/produtos/create', ProdutoCreate::class)->name('produtos.create');
Route::get('/produtos/{id}/edit', ProdutoEdit::class)->name('produtos.edit');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');
