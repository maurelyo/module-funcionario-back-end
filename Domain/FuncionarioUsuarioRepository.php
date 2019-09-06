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
        return DB::table('tb_funcionario_usuario as fu')->select([
            'fu.id_usuario',
            'u.name as no_usuario',
            'u.email as ds_email',
        ])
            ->join('users as u', 'u.id', '=', 'fu.id_usuario')
            ->where('id_funcionario', $strIdFuncionario);
    }
}
