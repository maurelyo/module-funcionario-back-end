<?php

namespace App\Modules\Funcionario\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Funcionario\Http\Resources\FuncionarioResource;
use App\Modules\Funcionario\Http\Resources\FuncionarioResourceCollection;
use App\Modules\Funcionario\Http\Services\FuncionarioService;
use Exception;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * @var FuncionarioService
     */
    private $funcionarioService;

    /**
     * FuncionarioController constructor.
     * @param FuncionarioService $funcionarioService
     */
    public function __construct(FuncionarioService $funcionarioService)
    {
        $this->funcionarioService = $funcionarioService;
    }

    /**
     * Lista Funcionarios
     * @return FuncionarioResourceCollection
     */
    public function index()
    {
        return new FuncionarioResourceCollection($this->funcionarioService->listar()->get());
    }

    /**
     * @param Request $request
     * @return FuncionarioResource
     * @throws Exception
     */
    public function store(Request $request)
    {
        return new FuncionarioResource($this->funcionarioService->cadastrar($request->all()));
    }

    /**
     * @param $id
     * @param Request $request
     * @return FuncionarioResource
     * @throws Exception
     */
    public function update($id, Request $request)
    {
        return new FuncionarioResource($this->funcionarioService->alterar($id, $request->all()));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return FuncionarioResource
     * @throws Exception
     */
    public function destroy($id)
    {
        return new FuncionarioResource($this->funcionarioService->excluir($id));
    }

    /**
     * @param $id
     * @return FuncionarioResource
     * @throws Exception
     */
    public function show($id)
    {
        return new FuncionarioResource($this->funcionarioService->recuperar($id));
    }

    /**
     * @param $id
     * @param Request $request
     * @return FuncionarioResource
     * @throws Exception
     */
    public function patch($id, Request $request)
    {
        return new FuncionarioResource($this->funcionarioService->alterarPatch($id, $request->all()));
    }
}
