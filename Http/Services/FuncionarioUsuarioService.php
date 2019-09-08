<?php

namespace App\Modules\Funcionario\Http\Services;

use App\Core\Domain\RoleEntity;
use App\Core\Domain\UserEntity;
use App\Core\Exceptions\BusinessException;
use App\Modules\Funcionario\Domain\FuncionarioUsuarioEntity;
use App\Modules\Funcionario\Domain\FuncionarioUsuarioRepository;
use App\Modules\Funcionario\Validate\FuncionarioUsuarioValidate;
use Exception;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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
     * @var PasswordBroker
     */
    private $passwordBroker;

    /**
     * FuncionarioUsuarioService constructor.
     * @param FuncionarioUsuarioValidate $funcionarioUsuarioValidate
     * @param FuncionarioService $funcionarioService
     * @param FuncionarioUsuarioRepository $funcionarioUsuarioRepository
     * @param PasswordBroker $passwordBroker
     */
    public function __construct(
        FuncionarioUsuarioValidate $funcionarioUsuarioValidate,
        FuncionarioService $funcionarioService,
        FuncionarioUsuarioRepository $funcionarioUsuarioRepository,
        PasswordBroker $passwordBroker
    ) {
        $this->funcionarioUsuarioValidate = $funcionarioUsuarioValidate;
        $this->funcionarioService = $funcionarioService;
        $this->funcionarioUsuarioRepository = $funcionarioUsuarioRepository;
        $this->passwordBroker = $passwordBroker;
    }

    /**
     * @param array $arrParams
     * @return stdClass
     * @throws Exception
     */
    public function cadastrar(array $arrParams = array())
    {
        DB::beginTransaction();
        try {
            $this->funcionarioUsuarioValidate->validar($arrParams);
            $objFuncionario = $this->funcionarioService->recuperar($arrParams['id_funcionario']);
            $objUsuario = UserEntity::create([
                'name' => $arrParams['no_usuario'],
                'email' => $arrParams['ds_email'],
                'password' => Hash::make(time())
            ]);
            $objPerfil = RoleEntity::find($arrParams['id_perfil']);
            $objUsuario->assignRole($objPerfil->name);
            FuncionarioUsuarioEntity::create([
                'id_funcionario' => $objFuncionario->id_funcionario,
                'id_usuario' => $objUsuario->id,
            ]);
            $this->enviarEmailResetSenha($objUsuario);
            DB::commit();
            $objRetorno = new stdClass;
            $objRetorno->id_usuario = $objUsuario->id;
            $objRetorno->no_usuario = $objUsuario->name;
            $objRetorno->ds_email = $objUsuario->email;
            $objRetorno->id_perfil = $objPerfil->id;
            $objRetorno->no_perfil = $objPerfil->name;
            return $objRetorno;
        } catch (Exception $exception) {
            DB::rollBack();
            throw new BusinessException(
                BusinessException::CUSTOMIZED,
                $exception instanceof BusinessException ? $exception->getMessage() : 'Falha ao enviar senha',
                $exception->getCode()
            );
        }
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

    /**
     * @param $strEmail
     */
    private function enviarEmailResetSenha($user)
    {
        $user->sendPasswordResetNotification(str_random(60));
    }
}
