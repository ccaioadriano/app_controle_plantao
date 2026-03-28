<x-layouts.auth>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-6">Entrar</h2>

        <form action="{{ route('login') }}" method="POST" class="space-y-4 js-auth-form">
            @csrf

            @if(session('erro'))
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3">
                    {{ session('erro') }}
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                <input name="email"
                       type="email"
                       value="{{ old('email') }}"
                       inputmode="email"
                       autocomplete="email"
                       class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-400 @enderror">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
                <input name="senha"
                       type="password"
                       autocomplete="current-password"
                       class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('senha') border-red-400 @enderror">
                @error('senha')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input name="lembrar" type="checkbox" value="1" {{ old('lembrar') ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                Lembrar de mim
            </label>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white font-semibold rounded-xl py-3 text-sm transition-colors">
                <span class="js-label">Entrar</span>
                <span class="js-loading hidden">Entrando...</span>
            </button>

        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Não tem conta?
            <a href="{{ route('registro') }}" class="text-blue-600 font-medium">Criar conta</a>
        </p>
    </div>
</x-layouts.auth>
