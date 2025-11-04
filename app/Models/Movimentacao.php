<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movimentacao extends Model
{
    protected $fillable = [
        'id',
        'produto_id',
        'tipo',
        'quantidade',
        'data_movimentacao'
    ];

    public function produto(){
        return $this->belongsTo(Produto::class);
         
}

}