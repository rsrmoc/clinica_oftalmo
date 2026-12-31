<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioConfiguracao extends Model
{

    protected $table = "prontuario_configuracao";
    protected $primaryKey = "id";

    protected $fillable = [
        'id',
        'botao_cancelar',
        'botao_andamento',
        'botao_atendido',
        'created_at',
        'updated_at'

    ];



}
