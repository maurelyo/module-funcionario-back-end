<?php

namespace App\Modules\Funcionario\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FuncionarioUsuarioResource extends JsonResource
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
            'id_usuario'    => $this->id_usuario,
            'no_usuario'    => $this->no_usuario,
            'tx_foto'       => $this->tx_foto,
            'ds_email'      => $this->ds_email,
            'id_perfil'     => $this->id_perfil,
            'no_perfil'     => $this->no_perfil,
        ];
    }
}
