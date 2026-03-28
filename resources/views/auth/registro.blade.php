<x-layouts.auth>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-6">Criar conta</h2>

        <form action="{{ route('registro') }}" method="POST" class="space-y-4 js-auth-form">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nome</label>
                <input name="nome"
                       type="text"
                       value="{{ old('nome') }}"
                       autocomplete="name"
                       class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nome') border-red-400 @enderror">
                @error('nome')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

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
                       autocomplete="new-password"
                       class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('senha') border-red-400 @enderror">
                @error('senha')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar senha</label>
                <input name="senha_confirmation"
                       type="password"
                       autocomplete="new-password"
                       class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white font-semibold rounded-xl py-3 text-sm transition-colors">
                <span class="js-label">Criar conta</span>
                <span class="js-loading hidden">Criando...</span>
            </button>

        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Já tem conta?
            <a href="{{ route('login') }}" class="text-blue-600 font-medium">Entrar</a>
        </p>
    </div>
</x-layouts.auth>
