<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProdutoCreate extends Component
{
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


    public function store()
    {
        $this->validate();

        $user = Auth::user();

        // Cria o produto
        Produto::create([
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'preco' => $this->preco,
            'quantidade' => $this->quantidade,
            'quantidade_minima' => $this->quantidade_minima,

        ]);


        session()->flash('message', 'Produto cadastrado com sucesso!');


        return redirect()->route('produtos.index');
    }

    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}
