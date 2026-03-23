<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContaModel extends Model
{
    protected $table = 'table_conta';
    protected $primaryKey = 'id_conta';
    //Se você não colocar no $fillable, o Laravel bloqueia o create() ou update().

    protected $fillable = [
        'banco_conta',
        'agencia_conta',
        'numero_conta',
        'tipo_conta',
        'saldo_conta',
        'id_usuario'
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public function movimentos()
    {
        return $this->hasMany(MovimentoModel::class, 'id_conta', 'id_conta');
    }
}
