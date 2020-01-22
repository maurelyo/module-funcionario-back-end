<?php


namespace App\Modules\Funcionario\Domain;


use App\Core\Domain\AbstractRepository;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Class FuncionarioUsuarioRepository
 * @package App\Modules\Funcionario\Domain
 */
class FuncionarioUsuarioRepository extends AbstractRepository
{
    /**
     * UserRepository constructor.
     */
    public function __construct()
    {
        parent::__construct(new FuncionarioUsuarioEntity());
    }

    /**
     * @param $strIdFuncionario
     * @return Builder
     */
    public function recuperar(string $strIdFuncionario): Builder
    {
        return DB::table('tb_funcionario as f')->select([
            'fu.id_usuario',
            'u.name as no_usuario',
            'f.tx_foto',
            'u.email as ds_email',
            'r.id as id_perfil',
            'r.name as no_perfil',
        ])
            ->leftJoin('tb_funcionario_usuario as fu', 'f.id_funcionario', '=', 'fu.id_funcionario')
            ->leftJoin('users as u', 'u.id', '=', 'fu.id_usuario')
            ->leftJoin('model_has_roles as mhr', 'u.id', '=', 'mhr.model_id')
            ->leftJoin('roles as r', 'r.id', '=', 'mhr.role_id')
            ->where('fu.id_funcionario', $strIdFuncionario);
    }
}
