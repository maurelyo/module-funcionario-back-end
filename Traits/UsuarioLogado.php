<?php


namespace App\Modules\Funcionario\Traits;


use App\Modules\Funcionario\Domain\FuncionarioEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

trait UsuarioLogado
{
    /**
     * @return \Illuminate\Database\Eloquent\Model|\Illuminate\Database\Query\Builder|object|null
     */
    public static function getFuncionarioEntity(): ?FuncionarioEntity
    {
        $mixRetorno = DB::table('tb_funcionario_usuario as fu')
            ->join('tb_funcionario as f', 'f.id_funcionario', '=', 'fu.id_funcionario')
            ->where('fu.id_usuario', Auth::user()->getAuthIdentifier())
            ->first();
        $objFuncionario = new FuncionarioEntity();
        return $mixRetorno instanceof stdClass ? $objFuncionario->find($mixRetorno->id_funcionario) : null;
    }
}
