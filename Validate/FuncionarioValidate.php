<?php


namespace App\Modules\Funcionario\Validate;


use App\Core\Exceptions\BusinessException;
use App\Core\Validate\AbstractValidate;
use Illuminate\Support\Facades\Validator;

/**
 * Class FuncionarioValidate
 * @package App\Modules\Funcionario\Validate
 */
class FuncionarioValidate extends AbstractValidate
{
    /**
     * @param array $arrParams
     * @param null $strIdFuncionario
     */
    public function validar(array $arrParams = array(), $strIdFuncionario = null): void
    {
        $this->validarNome($arrParams);
        $this->validarCpf($arrParams, 'tb_funcionario', $strIdFuncionario);
        $this->validarCnpj($arrParams, 'tb_funcionario', $strIdFuncionario);
        $this->validarDataNascimento($arrParams);
        $this->validarFoto($arrParams);
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarNome($arrParams): void
    {
        if (Validator::make($arrParams,
            ['no_funcionario' => 'required|string|max:200'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Nome');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarFoto($arrParams): void
    {
        if (Validator::make($arrParams,
            ['tx_foto' => 'nullable|string'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Foto');
        }
    }
}
