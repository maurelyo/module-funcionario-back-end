<?php

namespace App\Modules\Funcionario\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FuncionarioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id_funcionario' => $this->id_funcionario,
            'no_funcionario' => $this->no_funcionario,
            'co_cpf'         => $this->co_cpf,
            'co_cnpj'        => $this->co_cnpj,
            'dt_nascimento'  => $this->dt_nascimento,
            'tx_foto'        => $this->tx_foto,
            'dt_alteracao'   => $this->dt_alteracao,
            'id_usuario'     => $this->id_usuario,
        ];
    }
}
