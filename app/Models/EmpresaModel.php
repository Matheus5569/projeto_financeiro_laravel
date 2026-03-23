<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmpresaModel extends Model
{
    protected $table = 'table_empresa';
    protected $primaryKey = 'id_empresa';

    //Se você não colocar no $fillable, o Laravel bloqueia o create() ou update().
protected $fillable = [
    'nome_empresa',
    'cnpj',
    'telefone_empresa',
    'endereco_empresa',      
    'cep',                   
    'rua',                   
    'numero',                 
    'complemento',            
    'bairro',                 
    'cidade',                 
    'estado',                 
    'id_usuario'
];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public function movimentos()
    {
        return $this->hasMany(MovimentoModel::class, 'id_empresa', 'id_empresa');
    }
}