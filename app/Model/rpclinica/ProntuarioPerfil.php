<?php

namespace App\Model\rpclinica;

 
use Illuminate\Database\Eloquent\Model;

class ProntuarioPerfil extends Model
{
    protected $table = 'prontuario_perfil';
    protected $primaryKey = 'cd_pronturario_perfil';

    protected $fillable = [
        'cd_pronturario_perfil',
        'nm_perfil',
        'ds_perfil',
        'tipo',
        'sn_padrao',
        'sn_ativo',
        'cd_usuario',
        'created_at',
        'updated_at'
    ];

    public function itens() {
        return $this->hasMany(ProntuarioPerfilItens::class, 'id_perfil', 'cd_pronturario_perfil');
    }
    public function usuario() {
        return $this->belongsTo(Usuario::class, 'cd_usuario', 'cd_usuario');
    }
}
