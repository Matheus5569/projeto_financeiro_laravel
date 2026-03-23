<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimentoModel extends Model
{
    protected $table = 'table_movimento';
    protected $primaryKey = 'id_movimento';
        //Se você não colocar no $fillable, o Laravel bloqueia o create() ou update().

    protected $fillable = [
        'tipo_movimento',
        'data_movimento',
        'valor_movimento',
        'obs_movimento',
        'id_usuario',
        'id_conta',
        'id_empresa',
        'id_categoria'
    ];
    
    // Relacionamentos de pertencimento (belongs to)
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }
    
    public function conta(): BelongsTo
    {
        return $this->belongsTo(ContaModel::class, 'id_conta', 'id_conta');
    }
    
    public function empresa(): BelongsTo
    {
        return $this->belongsTo(EmpresaModel::class, 'id_empresa', 'id_empresa');
    }
    
    public function categoria()
    {
        return $this->belongsTo(CategoriaModel::class, 'id_categoria', 'id_categoria');
    }
    
    // Acessors para formatação
    public function getTipoMovimentoTextAttribute()
    {
        return $this->tipo_movimento == 1 ? 'Entrada' : 'Saída';
    }
    
    public function getValorMovimentoAttribute($value)
    {
        return number_format($value, 2, ',', '.');
    }
}