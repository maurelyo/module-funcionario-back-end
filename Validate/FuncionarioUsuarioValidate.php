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
     */
    public function validar(array $arrParams = array()): void
    {
        $this->validarFuncionario($arrParams);
        $this->validarUsuario($arrParams);
        $this->validarEmail($arrParams);
        $this->validarPerfil($arrParams);
    }

    /**
     * @param array $arrParams
     * @param $intIdUsuario
     */
    public function validarAlteracao(array $arrParams, int $intIdUsuario)
    {
        $this->validarUsuario($arrParams);
        $this->validarEmailUnico($arrParams, (string)$intIdUsuario);
        $this->validarPerfil($arrParams);
    }

    /**
     * @param array $arrParams
     * @param string $strIdExcecao
     */
    public function validarEmailUnico(array $arrParams, $strIdExcecao = ''): void
    {
        if (Validator::make($arrParams,
            ['ds_email' => 'unique:users,email,' . $strIdExcecao . ',id'])->fails()
        ) {
            throw new BusinessException(
                BusinessException::CUSTOMIZED, 'Já existe um cadastro vinculado à este e-mail'
            );
        }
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
            ['no_usuario' => 'required|string|max:255']
        )->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Apelido do Usuário');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarEmail($arrParams): void
    {
        if (Validator::make($arrParams,
            ['ds_email' => 'required|string|email|max:255|unique:users,email']
        )->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'E-mail');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarPerfil($arrParams): void
    {
        if (Validator::make($arrParams,
            ['id_perfil' => 'required|integer|exists:roles,id']
        )->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Perfil');
        }
    }
}
