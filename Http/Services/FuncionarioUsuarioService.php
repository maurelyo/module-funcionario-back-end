<?php

namespace App\Modules\Funcionario\Http\Services;

use App\Core\Domain\UserEntity;
use App\Core\Exceptions\BusinessException;
use App\Modules\Funcionario\Domain\FuncionarioUsuarioEntity;
use App\Modules\Funcionario\Domain\FuncionarioUsuarioRepository;
use App\Modules\Funcionario\Validate\FuncionarioUsuarioValidate;
use Exception;
use stdClass;

/**
 * Class FuncionarioUsuarioService
 * @package App\Modules\Funcionario\Http\Services
 */
class FuncionarioUsuarioService
{
    /**
     * @var FuncionarioUsuarioValidate
     */
    private $funcionarioUsuarioValidate;

    /**
     * @var FuncionarioService
     */
    private $funcionarioService;

    /**
     * @var FuncionarioUsuarioRepository
     */
    private $funcionarioUsuarioRepository;

    /**
     * FuncionarioUsuarioService constructor.
     * @param FuncionarioUsuarioValidate $funcionarioUsuarioValidate
     * @param FuncionarioService $funcionarioService
     * @param FuncionarioUsuarioRepository $funcionarioUsuarioRepository
     */
    public function __construct(
        FuncionarioUsuarioValidate $funcionarioUsuarioValidate,
        FuncionarioService $funcionarioService,
        FuncionarioUsuarioRepository $funcionarioUsuarioRepository
    ) {
        $this->funcionarioUsuarioValidate = $funcionarioUsuarioValidate;
        $this->funcionarioService = $funcionarioService;
        $this->funcionarioUsuarioRepository = $funcionarioUsuarioRepository;
    }

    /**
     * @param array $arrParams
     * @return FuncionarioUsuarioEntity
     * @throws Exception
     */
    public function cadastrar(array $arrParams = array()): FuncionarioUsuarioEntity
    {
        $this->funcionarioUsuarioValidate->validar($arrParams);
        $objFuncionario = $this->funcionarioService->recuperar($arrParams['id_funcionario']);
        $objUsuario = UserEntity::find($arrParams['id_usuario']);
        $objFuncionarioUsuario = FuncionarioUsuarioEntity::create([
            'id_funcionario' => $objFuncionario->id_funcionario,
            'id_usuario' => $objUsuario->id,
        ]);
        return $objFuncionarioUsuario;
    }

    /**
     * @param $id
     * @return mixed
     * @throws Exception
     */
    public function excluir($id): bool
    {
        $this->recuperar($id);
        return FuncionarioUsuarioEntity::where('id_funcionario', $id)->delete();
    }

    /**
     * @param $id
     * @return stdClass[id_usuario, name, email]
     */
    public function recuperar($id)
    {
        $this->funcionarioUsuarioValidate->validarUuid($id);
        $objFuncionarioUsuario = $this->funcionarioUsuarioRepository->recuperar($id)->first();
        if (!$objFuncionarioUsuario) {
            throw new BusinessException(BusinessException::INVALID_ID, 'Usuário do Funcionario', 404);
        }
        return $objFuncionarioUsuario;
    }
}
