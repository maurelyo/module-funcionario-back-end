<?php

namespace App\Modules\Funcionario\Http\Services;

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
     * @return FuncionarioUsuarioEntity
     * @throws Exception
     */
    public function cadastrar(array $arrParams = array()): FuncionarioUsuarioEntity
    {
        DB::beginTransaction();
        try {
            $this->funcionarioUsuarioValidate->validar($arrParams);
            $objFuncionario = $this->funcionarioService->recuperar($arrParams['id_funcionario']);
            $objUsuario = UserEntity::create([
                'name' => $arrParams['no_usuario'],
                'email' => $arrParams['ds_email'],
                'password' => Hash::make(time())
            ]);;
            $this->enviarEmailResetSenha($objUsuario);
            $objFuncionarioUsuario = FuncionarioUsuarioEntity::create([
                'id_funcionario' => $objFuncionario->id_funcionario,
                'id_usuario' => $objUsuario->id,
            ]);
            DB::commit();
            return $objFuncionarioUsuario;
        } catch (Exception $exception) {
            DB::rollBack();
            throw new BusinessException(BusinessException::CUSTOMIZED, 'Erro ao definir senha');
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
//        $passwordReset = PasswordReset::updateOrCreate(
//            ['email' => $user->email],
//            [
//                'email' => $user->email,
//                'token' => str_random(60)
//            ]
//        );
        var_dump(13);
        die;
//        $user->sendPasswordResetNotification($passwordReset->token);
//        event(new PasswordReset($user));
//        PasswordBroker::class
//        Password::sendResetLink(['email' => $strEmail]);
//        $this->passwordBroker->sendResetLink(['email' => $user->email]);
    }
}
