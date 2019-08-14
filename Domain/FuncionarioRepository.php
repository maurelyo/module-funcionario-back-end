<?php


namespace App\Modules\Funcionario\Domain;


use App\Core\Domain\AbstractRepository;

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
}
