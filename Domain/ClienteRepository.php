<?php


namespace App\Modules\Cliente\Domain;


use App\Core\Domain\AbstractRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class ClienteRepository
 * @package App\Modules\Cliente\Domain
 */
class ClienteRepository extends AbstractRepository
{
    /**
     * UserRepository constructor.
     */
    public function __construct()
    {
        parent::__construct(new ClienteEntity());
    }

    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar()
    {
        return DB::table('tb_cliente')->select(['*'])->whereNull(['dt_exclusao']);
    }
}
