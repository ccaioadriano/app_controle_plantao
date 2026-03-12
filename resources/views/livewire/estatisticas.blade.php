<div class="p-5 max-w-md mx-auto space-y-6">
    {{-- Cabeçalho do mês --}}
    <div class="flex items-center justify-between">
        <button wire:click="mesAnterior" class="p-2.5 rounded-xl bg-white shadow-sm border border-gray-100 text-gray-600 hover:bg-gray-50 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <h2 class="text-lg font-bold text-gray-900 capitalize">{{ $nomeMes }}</h2>
        <button wire:click="proximoMes" class="p-2.5 rounded-xl bg-white shadow-sm border border-gray-100 text-gray-600 hover:bg-gray-50 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>

    {{-- Card de Resumo Geral --}}
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-50 bg-gradient-to-br from-white to-blue-50/30">
        <h3 class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-4">Resumo Mensal</h3>
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-1">
                <p class="text-3xl font-black text-blue-600">{{ collect($estatisticas['por_escala'])->sum('plantoes') }}</p>
                <p class="text-xs text-gray-500 font-medium">Total de Plantões</p>
            </div>
            <div class="space-y-1 text-right">
                <p class="text-3xl font-black text-red-500">{{ $estatisticas['total_conflitos'] ?? 0 }}</p>
                <p class="text-xs text-gray-500 font-medium">Conflitos</p>
            </div>
        </div>
    </div>

    {{-- Estatísticas por Local --}}
    <div class="space-y-4">
        <h3 class="text-sm font-bold text-gray-800 px-1">Distribuição por Local</h3>
        
        <div class="space-y-3">
            @forelse($estatisticas['por_escala'] as $item)
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-6 rounded-full" style="background-color: {{ $item['cor'] }}"></div>
                            <span class="font-bold text-gray-800">{{ $item['nome'] }}</span>
                        </div>
                        <span class="text-sm font-bold text-gray-600">{{ $item['plantoes'] }} plantões</span>
                    </div>
                    
                    {{-- Progress Bar --}}
                    <div class="w-full bg-gray-50 h-2.5 rounded-full overflow-hidden">
                        @php
                            $totalMes = collect($estatisticas['por_escala'])->sum('plantoes');
                            $porcentagem = $totalMes > 0 ? ($item['plantoes'] / $totalMes) * 100 : 0;
                        @endphp
                        <div class="h-full rounded-full transition-all duration-700 ease-out" 
                             style="background-color: {{ $item['cor'] }}; width: {{ $porcentagem }}%"></div>
                    </div>
                </div>
            @empty
                <div class="text-center py-10 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                    <p class="text-gray-400 text-sm">Nenhuma escala cadastrada.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Alerta de Conflitos --}}
    @if(($estatisticas['total_conflitos'] ?? 0) > 0)
        <div class="bg-red-50 rounded-2xl p-4 border border-red-100 flex items-start gap-3">
            <div class="p-2 bg-red-100 rounded-lg text-red-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <h4 class="font-bold text-red-900 text-sm">Atenção! {{ $estatisticas['total_conflitos'] }} conflitos encontrados</h4>
                <p class="text-red-700 text-xs mt-0.5 leading-relaxed">Existem dias em que você possui plantões em múltiplos locais ao mesmo tempo.</p>
            </div>
        </div>
    @endif
</div>
