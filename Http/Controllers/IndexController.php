<?php

namespace App\Modules\Cliente\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Cliente\Http\Resources\ClienteResource;
use App\Modules\Cliente\Http\Resources\ClienteResourceCollection;
use App\Modules\Cliente\Http\Services\ClienteService;
use Exception;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * @var ClienteService
     */
    private $clienteService;

    /**
     * ClienteController constructor.
     * @param ClienteService $clienteService
     */
    public function __construct(ClienteService $clienteService)
    {
        $this->clienteService = $clienteService;
    }

    /**
     * Lista Clientes
     * @return ClienteResourceCollection
     */
    public function index()
    {
        return new ClienteResourceCollection($this->clienteService->listar()->paginate());
    }

    /**
     * @param Request $request
     * @return ClienteResource
     * @throws Exception
     */
    public function store(Request $request)
    {
        return new ClienteResource($this->clienteService->cadastrar($request->all()));
    }

    /**
     * @param $id
     * @param Request $request
     * @return ClienteResource
     * @throws Exception
     */
    public function update($id, Request $request)
    {
        return new ClienteResource($this->clienteService->alterar($id, $request->all()));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return ClienteResource
     * @throws Exception
     */
    public function destroy($id)
    {
        return new ClienteResource($this->clienteService->excluir($id));
    }

    /**
     * @param $id
     * @return ClienteResource
     * @throws Exception
     */
    public function show($id)
    {
        return new ClienteResource($this->clienteService->recuperar($id));
    }
}
