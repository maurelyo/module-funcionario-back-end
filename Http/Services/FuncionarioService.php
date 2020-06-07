<?php

namespace App\Modules\Funcionario\Http\Services;

use App\Core\Exceptions\BusinessException;
use App\Core\Traits\UtilsTrait as U;
use App\Modules\Funcionario\Domain\FuncionarioEntity;
use App\Modules\Funcionario\Domain\FuncionarioRepository;
use App\Modules\Funcionario\Validate\FuncionarioValidate;
use DateTime;
use Exception;
use Illuminate\Support\Facades\Auth;

/**
 * Class FuncionarioService
 * @package App\Modules\Funcionario\Http\Services
 */
class FuncionarioService
{
    use U;

    /**
     * @var FuncionarioRepository
     */
    private $funcionarioRepository;

    /**
     * @var FuncionarioValidate
     */
    private $funcionarioValidate;

    /**
     * @var FuncionarioUsuarioService
     */
    private $funcionarioUsuarioService;

    /**
     * FuncionarioService constructor.
     * @param FuncionarioRepository $funcionarioRepository
     * @param FuncionarioValidate $funcionarioValidate
     * @param FuncionarioUsuarioService $funcionarioUsuarioService
     */
    public function __construct(
        FuncionarioRepository $funcionarioRepository,
        FuncionarioValidate $funcionarioValidate,
        FuncionarioUsuarioService $funcionarioUsuarioService
    ) {
        $this->funcionarioRepository = $funcionarioRepository;
        $this->funcionarioValidate = $funcionarioValidate;
        $this->funcionarioUsuarioService = $funcionarioUsuarioService;
    }

    /**
     * @return mixed
     */
    public function listar()
    {
        return $this->funcionarioRepository->listar();
    }

    /**
     * @param array $arrParams
     * @return FuncionarioEntity
     * @throws Exception
     */
    public function cadastrar(array $arrParams = array())
    {
        $this->funcionarioValidate->validar($arrParams);
        $objFuncionario = new FuncionarioEntity();
        $this->popular($objFuncionario, $arrParams);
        $objFuncionario->save();
        return $objFuncionario;
    }

    /**
     * @param $id
     * @param array $arrParams
     * @return mixed
     * @throws Exception
     */
    public function alterar($id, array $arrParams = array()): FuncionarioEntity
    {
        $this->funcionarioValidate->validar($arrParams);
        $objFuncionario = $this->recuperar($id);
        $this->popular($objFuncionario, $arrParams);
        $objFuncionario->save();
        return $objFuncionario;
    }

    /**
     * @param $idFuncionario
     * @return mixed
     * @throws Exception
     */
    public function excluir($idFuncionario)
    {
        // Realiza exclusao do Usuario
        $this->funcionarioUsuarioService->excluir($idFuncionario);

        $objFuncionario = $this->recuperar($idFuncionario);
        $this->funcionarioRepository->delete($idFuncionario);

        return $objFuncionario;
    }

    /**
     * @param $id
     * @return FuncionarioEntity
     */
    public function recuperar($id): FuncionarioEntity
    {
        $this->funcionarioValidate->validarUuid($id);
        $objFuncionario = $this->funcionarioRepository->find($id);
        if (!$objFuncionario) {
            throw new BusinessException(BusinessException::INVALID_ID, 'Funcionário', 404);
        }
        return $objFuncionario;
    }

    /**
     * @param FuncionarioEntity $objFuncionario
     * @param array $arrParams
     * @throws Exception
     */
    private function popular(FuncionarioEntity $objFuncionario, array $arrParams)
    {
        $objFuncionario->no_funcionario = $arrParams['no_funcionario'];
        $objFuncionario->co_cpf = isset($arrParams['co_cpf']) ? $arrParams['co_cpf'] : null;
        $objFuncionario->co_cnpj = isset($arrParams['co_cnpj']) ? $arrParams['co_cnpj'] : null;
        $objFuncionario->dt_nascimento  = isset($arrParams['dt_nascimento']) ? U::convertDate($arrParams['dt_nascimento']) : null;
        $objFuncionario->tx_foto = isset($arrParams['tx_foto']) ? $arrParams['tx_foto'] : null;
        $objFuncionario->dt_alteracao   = new DateTime;
        $objFuncionario->id_usuario     = Auth::user()->getAuthIdentifier();
    }

    /**
     * @param $id
     * @param array $arrParams
     * @return FuncionarioEntity
     * @throws Exception
     */
    public function alterarPatch($id, array $arrParams = array()): FuncionarioEntity
    {
        $objFuncionario = $this->recuperar($id);
        if (isset($arrParams['tx_foto'])) {
            $this->funcionarioValidate->validarFoto($arrParams);
            $objFuncionario->tx_foto = $arrParams['tx_foto'];
        }
        $objFuncionario->dt_alteracao = new DateTime;
        $objFuncionario->id_usuario = Auth::user()->getAuthIdentifier();
        $objFuncionario->save();
        return $objFuncionario;
    }
}
