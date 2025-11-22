<?php

namespace App\Http\Controllers;

use App\Repositories\GruposRepository;
use App\Http\Requests\GruposRequest;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;


class GruposController extends Controller
{
    private $repository;

    public function __construct()
    {
        $this->repository = new GruposRepository();
    }

    public function listagem()
    {
        $grupos = $this->repository->listagem();

        return view('grupos.listagem', [
            'grupos' => $grupos
        ]);
    }

    public function formulario(Request $request, $id = null)
    {
        $grupo = $this->repository->capturar($id);

        return view('grupos.formulario', [
            'grupo' => $grupo
        ]);
    }

    public function salvar(GruposRequest $request)
    {
        //$dados = $request->all();
        $dados = $request->validated();
        // reomendado: $dados = $request->validated();

        $this->repository->salvar($dados);

        Toastr::success("Grupo criado!", "Sucesso!");
        // reomendado: return redirect("/grupos");
        //return redirect()->to(url("/grupos"));
        return redirect("/grupos");
    }

    public function excluir(Request $request, $id)
    {
        $retorno = $this->repository->excluir($id);

        return response()->json([
            "status" => $retorno
        ]);
    }
}
