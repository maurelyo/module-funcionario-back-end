<?php


namespace App\Modules\Endereco\Domain;


use App\Core\Domain\AbstractRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class EnderecoRepository
 * @package App\Modules\Endereco\Domain
 */
class EnderecoRepository extends AbstractRepository
{
    /**
     * UserRepository constructor.
     */
    public function __construct()
    {
        parent::__construct(new EnderecoEntity());
    }

    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar()
    {
        return DB::table('tb_endereco')->select(['*'])->whereNull(['dt_exclusao']);
    }
}
