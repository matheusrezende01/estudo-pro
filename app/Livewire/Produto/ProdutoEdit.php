<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoEdit extends Component
{
    public $produtoId;
    public $nome;
    public $descricao;
    public $preco;
    public $quantidade;
    public $quantidade_minima;
    
protected $rules = [
    'nome' => 'required|string|max:255',
    'descricao' => 'required|string',
    'preco' => 'required|numeric|min:0',
    'quantidade' => 'required|integer|min:0',
    'quantidade_minima' => 'required|integer|min:0',
];

protected $messages = [
    'nome.required' => 'O nome é obrigatório.',
    'descricao.required' => 'A descrição é obrigatória.',
    'preco.required' => 'O preço é obrigatório.',
    'quantidade.required' => 'A quantidade é obrigatória.',
    'quantidade_minima.required' => 'A quantidade mínima é obrigatória.',
];

public function mount($id)
{
    $produto = Produto::findOrFail($id);

    $this->produtoId = $produto->id;
    $this->nome = $produto->nome;
    $this->descricao = $produto->descricao;
    $this->preco = $produto->preco;
    $this->quantidade = $produto->quantidade;
    $this->quantidade_minima = $produto->quantidade_minima;
}

public function update()
{
    $this->validate();

    $produto = Produto::findOrFail($this->produtoId);
    $produto->update([
        'nome' => $this->nome,
        'descricao' => $this->descricao,
        'preco' => $this->preco,
        'quantidade' => $this->quantidade,
        'quantidade_minima' => $this->quantidade_minima,
    ]);

    session()->flash('message', 'Produto atualizado com sucesso!');
    return redirect()->route('produtos.index');
}

    public function render()
    {
        return view('livewire.produto.produto-edit');
    }
}
