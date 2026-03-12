<div class="p-4">

    {{-- Cabeçalho do mês --}}
    <div class="flex items-center justify-between mb-4">
        <button wire:click="mesAnterior" class="p-2 rounded-full hover:bg-gray-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 capitalize">{{ $nomeMes }}</h2>
        <button wire:click="proximoMes" class="p-2 rounded-full hover:bg-gray-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>

    {{-- Dias da semana --}}
    <div class="grid grid-cols-7 mb-1">
        @foreach(['D','S','T','Q','Q','S','S'] as $d)
            <div class="text-center text-xs font-medium text-gray-400 py-1">{{ $d }}</div>
        @endforeach
    </div>

    {{-- Grid do calendário --}}
    <div class="grid grid-cols-7 gap-1">

        {{-- Células vazias para alinhar o primeiro dia --}}
        @for($i = 0; $i < $inicioDaSemana; $i++)
            <div></div>
        @endfor

        {{-- Dias do mês --}}
        @foreach($diasCalendario as $dia)
            @php
                $isHoje = $dia['data']->isToday();
                $temPlantao = $dia['plantoes']->count() > 0;
                $temConflito = $dia['tem_conflito'];
            @endphp
            <button
                wire:click="selecionarDia('{{ $dia['data']->toDateString() }}')"
                class="relative flex flex-col items-center py-1 rounded-lg
                    {{ $isHoje ? 'bg-blue-50' : '' }}
                    {{ $temConflito ? 'ring-2 ring-red-400' : '' }}"
            >
                <span class="text-sm {{ $isHoje ? 'font-bold text-blue-600' : 'text-gray-700' }}">
                    {{ $dia['data']->day }}
                </span>

                {{-- Indicadores de escala --}}
                <div class="flex gap-0.5 mt-0.5 min-h-[8px]">
                    @foreach($dia['plantoes'] as $escala)
                        <span class="w-2 h-2 rounded-full" style="background-color: {{ $escala->cor }}"></span>
                    @endforeach
                </div>
            </button>
        @endforeach
    </div>

    {{-- Estatísticas do mês --}}
    @if($estatisticas['total_conflitos'] > 0 || count($estatisticas['por_escala']) > 0)
    <div class="mt-4 bg-white rounded-xl p-3 shadow-sm space-y-2">
        <h3 class="text-sm font-semibold text-gray-700">Resumo do mês</h3>

        @foreach($estatisticas['por_escala'] as $item)
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full" style="background-color: {{ $item['cor'] }}"></span>
                    <span class="text-sm text-gray-600">{{ $item['nome'] }}</span>
                </div>
                <span class="text-sm font-medium text-gray-800">{{ $item['plantoes'] }} plantões</span>
            </div>
        @endforeach

        @if($estatisticas['total_conflitos'] > 0)
            <div class="flex items-center justify-between pt-1 border-t border-gray-100">
                <span class="text-sm text-red-600 font-medium">Conflitos</span>
                <span class="text-sm font-bold text-red-600">{{ $estatisticas['total_conflitos'] }}</span>
            </div>
        @endif
    </div>
    @endif

    {{-- Modal de detalhes do dia --}}
    @if($diaSelecionado)
    <div class="fixed inset-0 bg-black/40 flex items-end z-50" wire:click.self="fecharModal">
        <div class="bg-white w-full rounded-t-2xl p-5 pb-8 shadow-xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-gray-800 capitalize">{{ $diaSelecionado['dataFormatada'] }}</h3>
                <button wire:click="fecharModal" class="text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            @if(count($diaSelecionado['plantoes']) === 0)
                <p class="text-gray-400 text-sm">Dia de folga em todas as escalas.</p>
            @else
                <div class="space-y-2">
                    @foreach($diaSelecionado['plantoes'] as $plantao)
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50">
                            <span class="w-4 h-4 rounded-full flex-shrink-0" style="background-color: {{ $plantao['cor'] }}"></span>
                            <span class="font-medium text-gray-800">{{ $plantao['nome'] }}</span>
                            <span class="ml-auto text-xs text-green-600 font-medium">Trabalha</span>
                        </div>
                    @endforeach
                </div>

                @if($diaSelecionado['tem_conflito'])
                    <div class="mt-3 flex items-center gap-2 text-red-600 text-sm font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Conflito detectado
                    </div>
                @endif
            @endif
        </div>
    </div>
    @endif

</div>
