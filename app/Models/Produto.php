<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = [
        'id',
        'nome',
        'descricao',
        'preco',
        'quantidade',
        'quantidade_minima'
    ];

    public function Movimentacao(){
        return $this->hasMany(Movimentacao::class);
    }
}
