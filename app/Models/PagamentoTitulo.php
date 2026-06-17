<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagamentoTitulo extends Model
{
    use HasFactory;

    protected $table = 'pagamentos_titulos';

    protected $fillable = [
        'titulo_id', 'conta_bancaria_id',
        'valor', 'desconto', 'acrescimo',
        'data_pagamento', 'observacoes',
    ];

    protected $casts = [
        'valor'          => 'decimal:2',
        'desconto'       => 'decimal:2',
        'acrescimo'      => 'decimal:2',
        'data_pagamento' => 'date',
    ];

    public function titulo()
    {
        return $this->belongsTo(Titulo::class);
    }

    public function contaBancaria()
    {
        return $this->belongsTo(ContaBancaria::class);
    }
}
