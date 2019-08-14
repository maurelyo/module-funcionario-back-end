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
            'id_funcionario' => $this->id_funcionario,
            'id_usuario'     => $this->id_usuario,
        ];
    }
}
