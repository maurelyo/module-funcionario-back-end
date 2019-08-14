<?php


namespace App\Modules\Funcionario\Validate;


use App\Core\Exceptions\BusinessException;
use App\Core\Validate\AbstractValidate;
use Illuminate\Support\Facades\Validator;

/**
 * Class FuncionarioUsuarioValidate
 * @package App\Modules\Funcionario\Validate
 */
class FuncionarioUsuarioValidate extends AbstractValidate
{
    /**
     * @param array $arrParams
     * @param null $strIdFuncionario
     */
    public function validar(array $arrParams = array()): void
    {
        $this->validarFuncionario($arrParams);
        $this->validarUsuario($arrParams);
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    public function validarFuncionario($arrParams): void
    {
        if (Validator::make($arrParams,
            ['id_funcionario' => 'required|uuid|unique:tb_funcionario_usuario,id_funcionario|exists:tb_funcionario']
        )->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Funcionário');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarUsuario($arrParams): void
    {
        if (Validator::make($arrParams,
            ['id_usuario' => 'required|integer|unique:tb_funcionario_usuario,id_usuario|exists:users,id']
        )->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Usuário');
        }
    }
}
