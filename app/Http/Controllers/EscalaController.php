<?php

namespace App\Http\Controllers;

use App\Http\Requests\EscalaFormRequest;
use App\Models\Escala;
use App\Services\EscalaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EscalaController extends Controller
{
    public function __construct(private EscalaService $escalaService) {}

    public function index(): View
    {
        return view('escalas.index', [
            'escalas' => $this->escalaService->listarAtivas(),
        ]);
    }

    public function create(): View
    {
        return view('escalas.form', ['escala' => null]);
    }

    public function store(EscalaFormRequest $request): RedirectResponse
    {
        $this->escalaService->criar($request->validated());

        return redirect()->route('escalas')->with('sucesso', 'Escala cadastrada.');
    }

    public function edit(Escala $escala): View
    {
        return view('escalas.form', ['escala' => $escala]);
    }

    public function update(EscalaFormRequest $request, Escala $escala): RedirectResponse
    {
        $this->escalaService->atualizar($escala, $request->validated());

        return redirect()->route('escalas')->with('sucesso', 'Escala atualizada.');
    }

    public function destroy(Escala $escala): RedirectResponse
    {
        $this->escalaService->deletar($escala);

        return redirect()->route('escalas')->with('sucesso', 'Escala removida.');
    }
}
