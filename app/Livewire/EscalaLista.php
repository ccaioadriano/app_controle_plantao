<?php

namespace App\Livewire;

use App\Models\Escala;
use App\Services\EscalaService;
use Livewire\Component;

class EscalaLista extends Component
{
    public ?int $confirmarDelecao = null;

    protected $listeners = ['escalaSalva' => '$refresh'];

    public function confirmarDeletar(int $id): void
    {
        $this->confirmarDelecao = $id;
    }

    public function cancelarDeletar(): void
    {
        $this->confirmarDelecao = null;
    }

    public function deletar(int $id): void
    {
        $escala = Escala::findOrFail($id);
        app(EscalaService::class)->deletar($escala);
        $this->confirmarDelecao = null;
    }

    public function render()
    {
        return view('livewire.escala-lista', [
            'escalas' => app(EscalaService::class)->listarAtivas(),
        ]);
    }
}
