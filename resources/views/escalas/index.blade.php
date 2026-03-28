<x-layouts.app>
    <div class="p-4 space-y-3">

        <div class="flex items-center justify-between mb-2">
            <h2 class="text-lg font-semibold text-gray-800">Minhas Escalas</h2>
            <a href="{{ route('escalas.criar') }}"
               class="bg-blue-600 text-white text-sm px-4 py-2 rounded-lg font-medium">
                + Nova
            </a>
        </div>

        @if(session('sucesso'))
            <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3">
                {{ session('sucesso') }}
            </div>
        @endif

        @forelse($escalas as $escala)
            <div class="bg-white rounded-xl shadow-sm p-4">
                <div class="flex items-center gap-3">
                    <span class="w-5 h-5 rounded-full flex-shrink-0" style="background-color: {{ $escala->cor }}"></span>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800 truncate">{{ $escala->nome }}</p>
                        <p class="text-xs text-gray-400">
                            {{ match($escala->tipo_escala) {
                                '12_36' => '12/36',
                                '12_60' => '12/60',
                                default => 'Customizado (ciclo de ' . $escala->ciclo_dias . ' dias)'
                            } }}
                            · Desde {{ $escala->data_inicio->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('escalas.editar', $escala) }}"
                           class="text-gray-400 hover:text-blue-600 p-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <button class="text-gray-400 hover:text-red-500 p-1 js-delete-toggle"
                                data-escala-id="{{ $escala->id }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Confirmação de deleção inline --}}
            <div id="confirm-{{ $escala->id }}" class="js-confirm-delete bg-red-50 border border-red-200 rounded-xl p-4 hidden">
                <p class="text-sm text-red-700 mb-3">Remover "{{ $escala->nome }}"? Esta ação não pode ser desfeita.</p>
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('escalas.deletar', $escala) }}" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full bg-red-600 text-white text-sm py-2 rounded-lg font-medium">
                            Remover
                        </button>
                    </form>
                    <button class="flex-1 bg-white border border-gray-200 text-gray-600 text-sm py-2 rounded-lg js-cancel-delete">
                        Cancelar
                    </button>
                </div>
            </div>
        @empty
            <div class="text-center py-12 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p class="text-sm">Nenhuma escala cadastrada.</p>
                <a href="{{ route('escalas.criar') }}" class="text-blue-600 text-sm font-medium mt-1 inline-block">
                    Cadastrar agora
                </a>
            </div>
        @endforelse

    </div>
</x-layouts.app>
