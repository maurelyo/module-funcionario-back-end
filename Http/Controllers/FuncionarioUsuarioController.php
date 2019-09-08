<?php

namespace App\Modules\Funcionario\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Funcionario\Http\Resources\FuncionarioUsuarioResource;
use App\Modules\Funcionario\Http\Services\FuncionarioUsuarioService;
use Exception;
use Illuminate\Http\Request;

class FuncionarioUsuarioController extends Controller
{
    /**
     * @var FuncionarioUsuarioService
     */
    private $funcionarioUsuarioService;

    /**
     * FuncionarioController constructor.
     * @param FuncionarioUsuarioService $funcionarioUsuarioService
     */
    public function __construct(FuncionarioUsuarioService $funcionarioUsuarioService)
    {
        $this->funcionarioUsuarioService = $funcionarioUsuarioService;
    }

    /**
     * @param $strIdFuncionario
     * @param Request $request
     * @return FuncionarioUsuarioResource
     * @throws Exception
     */
    public function store($strIdFuncionario, Request $request)
    {
        $return = $this->funcionarioUsuarioService->cadastrar(array_merge(
            $request->all(),
            ['id_funcionario' => $strIdFuncionario]
        ));
        return new FuncionarioUsuarioResource($return);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return FuncionarioUsuarioResource
     * @throws Exception
     */
    public function destroy($id)
    {
        return response()->json(['data' => $this->funcionarioUsuarioService->excluir($id)]);
    }

    /**
     * @param $strIdFuncionario
     * @return FuncionarioUsuarioResource
     * @throws Exception
     */
    public function show($strIdFuncionario)
    {
        return new FuncionarioUsuarioResource($this->funcionarioUsuarioService->recuperar($strIdFuncionario));
    }

    /**
     * @param $strIdFuncionario
     * @param Request $request
     * @return FuncionarioUsuarioResource
     */
    public function update($strIdFuncionario, Request $request)
    {
        return new FuncionarioUsuarioResource($this->funcionarioUsuarioService->alterar($strIdFuncionario, $request->all()));
    }
}
