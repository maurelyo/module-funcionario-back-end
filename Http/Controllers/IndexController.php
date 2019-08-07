<?php

namespace App\Modules\Endereco\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Endereco\Http\Resources\EnderecoResource;
use App\Modules\Endereco\Http\Resources\EnderecoResourceCollection;
use App\Modules\Endereco\Http\Services\EnderecoService;
use Exception;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * @var EnderecoService
     */
    private $enderecoService;

    /**
     * EnderecoController constructor.
     * @param EnderecoService $enderecoService
     */
    public function __construct(EnderecoService $enderecoService)
    {
        $this->enderecoService = $enderecoService;
    }

    /**
     * Lista Enderecos
     * @return EnderecoResourceCollection|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return new EnderecoResourceCollection($this->enderecoService->listar()->paginate());
        } catch (Exception $exception) {
            return response($exception->getMessage(), $exception->getCode());
        }
    }

    /**
     * @param Request $request
     * @return EnderecoResource|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            return new EnderecoResource($this->enderecoService->cadastrar($request->all()));
        } catch (Exception $exception) {
            return response([
                'status' => $exception->getCode(),
                'detail' => $exception->getMessage(),
            ], $exception->getCode());
        }
    }
}
