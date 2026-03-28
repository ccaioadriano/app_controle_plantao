<x-layouts.app>
    <div class="p-4">

        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('escalas') }}" class="text-gray-400 hover:text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="text-lg font-semibold text-gray-800">
                {{ $escala ? 'Editar Escala' : 'Nova Escala' }}
            </h2>
        </div>

        <form action="{{ $escala ? route('escalas.atualizar', $escala) : route('escalas.salvar') }}"
              method="POST"
              class="space-y-4">
            @csrf
            @if($escala)
                @method('PUT')
            @endif

            {{-- Nome --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nome do trabalho</label>
                <input type="text" name="nome"
                       value="{{ old('nome', $escala->nome ?? '') }}"
                       placeholder="Ex: UPA, Clínica Julia"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nome') border-red-400 @enderror">
                @error('nome') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Tipo de escala --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de escala</label>
                <select name="tipo_escala" id="tipo-escala"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @php $tipoAtual = old('tipo_escala', $escala->tipo_escala ?? '12_36') @endphp
                    <option value="12_36" {{ $tipoAtual === '12_36' ? 'selected' : '' }}>12/36 (1 dia trabalha, 1 dia folga)</option>
                    <option value="12_60" {{ $tipoAtual === '12_60' ? 'selected' : '' }}>12/60 (1 dia trabalha, 2 dias folga)</option>
                    <option value="customizado" {{ $tipoAtual === 'customizado' ? 'selected' : '' }}>Customizado</option>
                </select>
                @error('tipo_escala') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Ciclo customizado --}}
            <div id="ciclo-dias-container" class="{{ $tipoAtual !== 'customizado' ? 'hidden' : '' }}">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ciclo em dias (total do ciclo)</label>
                <input type="number" name="ciclo_dias"
                       value="{{ old('ciclo_dias', $escala && $escala->tipo_escala === 'customizado' ? $escala->ciclo_dias : '') }}"
                       placeholder="Ex: 4 para 1 trabalha / 3 folga" min="2"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('ciclo_dias') border-red-400 @enderror">
                <p class="text-xs text-gray-400 mt-1">O primeiro dia do ciclo sempre será dia de trabalho.</p>
                @error('ciclo_dias') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Data do primeiro plantão --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Data do primeiro plantão</label>
                <input type="date" name="data_inicio"
                       value="{{ old('data_inicio', $escala ? $escala->data_inicio->format('Y-m-d') : '') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('data_inicio') border-red-400 @enderror">
                @error('data_inicio') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Cor --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cor</label>
                @php $corAtual = old('cor', $escala->cor ?? '#3B82F6') @endphp
                <input type="hidden" name="cor" id="cor-input" value="{{ $corAtual }}">
                <div class="flex gap-3 flex-wrap">
                    @foreach(['#3B82F6','#10B981','#F59E0B','#EF4444','#8B5CF6','#EC4899','#06B6D4','#84CC16'] as $opcaoCor)
                        <button type="button"
                                data-cor="{{ $opcaoCor }}"
                                class="js-cor-btn w-8 h-8 rounded-full border-2 transition-all {{ $corAtual === $opcaoCor ? 'border-gray-800 scale-110' : 'border-transparent' }}"
                                style="background-color: {{ $opcaoCor }}">
                        </button>
                    @endforeach
                </div>
                @error('cor') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Botão salvar --}}
            <button type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-3 rounded-xl mt-2 hover:bg-blue-700 transition-colors">
                {{ $escala ? 'Salvar alterações' : 'Cadastrar escala' }}
            </button>

        </form>

    </div>
</x-layouts.app>
