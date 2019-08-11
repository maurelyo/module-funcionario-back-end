<?php

namespace App\Modules\Cliente\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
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
            'id_cliente'    => $this->id_cliente,
            'no_cliente'    => $this->no_cliente,
            'co_cpf'        => $this->co_cpf,
            'dt_nascimento' => $this->dt_nascimento,
            'tx_foto'       => $this->tx_foto,
            'dt_alteracao'  => $this->dt_alteracao,
            'id_usuario'    => $this->id_usuario,
        ];
    }
}
