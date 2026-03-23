<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CategoriaModel extends Model
{
    protected $table = 'table_categoria';
    protected $primaryKey = 'id_categoria';
    //Se você não colocar no $fillable, o Laravel bloqueia o create() ou update().

    protected $fillable = [
        'nome_categoria',
        'id_usuario'
    ];

    // Relacionamentos
    public function usuario():BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public function movimentos()
    {
        return $this->hasMany(MovimentoModel::class, 'id_categoria', 'id_categoria');
    }
}
