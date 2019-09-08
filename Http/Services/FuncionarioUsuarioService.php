<?php

namespace App\Modules\Funcionario\Http\Services;

use App\Core\Domain\ModelHasRolesRepository;
use App\Core\Domain\PasswordResetsEntity;
use App\Core\Domain\RoleEntity;
use App\Core\Domain\UserEntity;
use App\Core\Exceptions\BusinessException;
use App\Modules\Funcionario\Domain\FuncionarioUsuarioEntity;
use App\Modules\Funcionario\Domain\FuncionarioUsuarioRepository;
use App\Modules\Funcionario\Validate\FuncionarioUsuarioValidate;
use DateTime;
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
     * @var ModelHasRolesRepository
     */
    private $modelRoleRepository;

    /**
     * FuncionarioUsuarioService constructor.
     * @param FuncionarioUsuarioValidate $funcionarioUsuarioValidate
     * @param FuncionarioService $funcionarioService
     * @param FuncionarioUsuarioRepository $funcionarioUsuarioRepository
     * @param PasswordBroker $passwordBroker
     * @param ModelHasRolesRepository $modelRoleRepository
     */
    public function __construct(
        FuncionarioUsuarioValidate $funcionarioUsuarioValidate,
        FuncionarioService $funcionarioService,
        FuncionarioUsuarioRepository $funcionarioUsuarioRepository,
        PasswordBroker $passwordBroker,
        ModelHasRolesRepository $modelRoleRepository
    ) {
        $this->funcionarioUsuarioValidate = $funcionarioUsuarioValidate;
        $this->funcionarioService = $funcionarioService;
        $this->funcionarioUsuarioRepository = $funcionarioUsuarioRepository;
        $this->passwordBroker = $passwordBroker;
        $this->modelRoleRepository = $modelRoleRepository;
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
            $objUsuario = new UserEntity;
            $this->popularUsuario($objUsuario, $arrParams);
            $this->popularFuncionarioUsuario($objUsuario, $arrParams);
            $objPerfil = $this->popularPerfil($objUsuario, $arrParams);
            DB::commit();
            $this->enviarEmailResetSenha($objUsuario);
            return $this->popularRetorno($objUsuario, $objPerfil);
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
     * @param UserEntity $objUsuario
     * @param array $arrParams
     * @param bool $booRedefinirSenha
     * @return UserEntity
     */
    private function popularUsuario(UserEntity $objUsuario, array $arrParams, $booRedefinirSenha = true)
    {
        $objUsuario->name = $arrParams['no_usuario'];
        $objUsuario->email = $arrParams['ds_email'];
        if ($booRedefinirSenha) {
            $objUsuario->password = Hash::make(time());
        }
        $objUsuario->save();
        return $objUsuario;
    }

    /**
     * @param UserEntity $objUsuario
     * @param array $arrParams
     * @return RoleEntity
     */
    private function popularPerfil(UserEntity $objUsuario, array $arrParams): RoleEntity
    {
        $modelRoleCollection = $this->modelRoleRepository->listar($objUsuario->id)->get();
        if ($modelRoleCollection->count()) {
            foreach ($modelRoleCollection as $modelRole) {
                $objUsuario->removeRole($modelRole->name);
            }
        }
        $objPerfil = RoleEntity::find($arrParams['id_perfil']);
        $objUsuario->assignRole($objPerfil->name);
        return $objPerfil;
    }

    /**
     * @param UserEntity $objUsuario
     * @param array $arrParams
     * @return FuncionarioUsuarioEntity
     */
    private function popularFuncionarioUsuario(UserEntity $objUsuario, array $arrParams): FuncionarioUsuarioEntity
    {
        $objFuncionario = $this->funcionarioService->recuperar($arrParams['id_funcionario']);
        return FuncionarioUsuarioEntity::create([
            'id_funcionario' => $objFuncionario->id_funcionario,
            'id_usuario' => $objUsuario->id,
        ]);
    }

    /**
     * @param UserEntity $objUsuario
     * @param RoleEntity $objPerfil
     * @return stdClass
     */
    private function popularRetorno(UserEntity $objUsuario, RoleEntity $objPerfil): stdClass
    {
        $objRetorno = new stdClass;
        $objRetorno->id_usuario = $objUsuario->id;
        $objRetorno->no_usuario = $objUsuario->name;
        $objRetorno->ds_email = $objUsuario->email;
        $objRetorno->id_perfil = $objPerfil->id;
        $objRetorno->no_perfil = $objPerfil->name;
        return $objRetorno;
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
     * @param $user
     * @throws Exception
     */
    private function enviarEmailResetSenha($user)
    {
        $strToken = str_random(60);
        $objRset = new PasswordResetsEntity;
        $objRset->email = $user->email;
        $objRset->token = $strToken;
        $objRset->created_at = new DateTime;
        $objRset->save();
        $user->sendPasswordResetNotification($strToken);
    }

    /**
     * @param $id
     * @param array $arrParams
     * @return stdClass
     */
    public function alterar($id, array $arrParams = array())
    {
        DB::beginTransaction();
        try {
            $objFuncionarioUsuario = $this->recuperar($id);
            $this->funcionarioUsuarioValidate->validarAlteracao($arrParams, $objFuncionarioUsuario->id_usuario);
            $objUsuario = UserEntity::find($objFuncionarioUsuario->id_usuario);
            $booAlterarSenha = $arrParams['ds_email'] !== $objUsuario->email;
            $this->popularUsuario($objUsuario, $arrParams, false);
            $objPerfil = $this->popularPerfil($objUsuario, $arrParams);
            if ($booAlterarSenha) {
                $this->enviarEmailResetSenha($objUsuario);
            }
            DB::commit();
            return $this->popularRetorno($objUsuario, $objPerfil);
        } catch (Exception $exception) {
            DB::rollBack();
            throw new BusinessException(
                BusinessException::CUSTOMIZED,
                $exception instanceof BusinessException ? substr($exception->getMessage(), 0, -1) : 'Falha ao enviar senha',
                $exception->getCode()
            );
        }
    }
}
