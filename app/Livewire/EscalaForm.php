<?php

namespace App\Livewire;

use App\Models\Escala;
use App\Services\EscalaService;
use Livewire\Component;

class EscalaForm extends Component
{
    public ?int $escalaId = null;

    public string $nome = '';
    public string $tipo_escala = '12_36';
    public ?int $ciclo_dias = null;
    public string $data_inicio = '';
    public string $cor = '#3B82F6';

    protected function rules(): array
    {
        return [
            'nome'        => 'required|string|max:100',
            'tipo_escala' => 'required|in:12_36,12_60,customizado',
            'ciclo_dias'  => 'nullable|integer|min:2',
            'data_inicio' => 'required|date',
            'cor'         => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
        ];
    }

    public function mount(?int $escalaId = null): void
    {
        if ($escalaId) {
            $escala = Escala::findOrFail($escalaId);
            $this->escalaId   = $escala->id;
            $this->nome       = $escala->nome;
            $this->tipo_escala = $escala->tipo_escala;
            $this->ciclo_dias  = $escala->tipo_escala === 'customizado' ? $escala->ciclo_dias : null;
            $this->data_inicio = $escala->data_inicio->format('Y-m-d');
            $this->cor        = $escala->cor;
        }
    }

    public function updatedTipoEscala(): void
    {
        if ($this->tipo_escala !== 'customizado') {
            $this->ciclo_dias = null;
        }
    }

    public function salvar(): void
    {
        $dados = $this->validate();

        $service = app(EscalaService::class);

        if ($this->escalaId) {
            $escala = Escala::findOrFail($this->escalaId);
            $service->atualizar($escala, $dados);
        } else {
            $service->criar($dados);
        }

        $this->dispatch('escalaSalva');
        $this->redirectRoute('escalas');
    }

    public function render()
    {
        return view('livewire.escala-form');
    }
}
