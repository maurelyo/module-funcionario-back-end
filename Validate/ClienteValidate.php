<?php


namespace App\Modules\Cliente\Validate;


use App\Core\Exceptions\BusinessException;
use App\Core\Validate\AbstractValidate;
use Illuminate\Support\Facades\Validator;

/**
 * Class ClienteValidate
 * @package App\Modules\Cliente\Validate
 */
class ClienteValidate extends AbstractValidate
{
    /**
     * @param array $arrParams
     * @throws BusinessException
     */
    public function validar(array $arrParams = array()): void
    {
        $this->validarNome($arrParams);
        $this->validarCpf($arrParams, 'tb_cliente');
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
            ['no_cliente' => 'required|string|max:200'])->fails()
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
