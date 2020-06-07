<?php


namespace App\Modules\Funcionario\Domain;


use App\Core\Domain\AbstractRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class FuncionarioRepository
 * @package App\Modules\Funcionario\Domain
 */
class FuncionarioRepository extends AbstractRepository
{
    /**
     * UserRepository constructor.
     */
    public function __construct()
    {
        parent::__construct(new FuncionarioEntity());
    }

    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar()
    {
        return DB::table('tb_funcionario as f')->select([
            'f.id_funcionario',
            'f.no_funcionario',
            'f.dt_nascimento',
            'f.tx_foto',
            'f.dt_alteracao',
            'u.name as no_usuario',
            'u.email as ds_email',
            'c.id_carteira',
            't.nu_telefone',
        ])
            ->leftJoin('tb_carteira as c', 'f.id_funcionario', '=', 'c.id_funcionario')
            ->leftJoin('tb_funcionario_usuario as fu', 'f.id_funcionario', '=', 'fu.id_funcionario')
            ->leftJoin('users as u', 'u.id', '=', 'fu.id_usuario')
            ->leftJoin('tb_funcionario_telefone as ft', 'f.id_funcionario', '=', 'ft.id_funcionario')
            ->leftJoin('tb_telefone as t', function ($join) {
                $join->on('t.id_telefone', '=', 'ft.id_telefone')->whereNull(['t.dt_exclusao']);
            })
            ->whereNull(['f.dt_exclusao'])
            ->orderBy('f.no_funcionario');

    }
}
