<x-guest-layout>
    @section('title', 'Confirmar Contrasena')

    <p class="text-slate-500 text-sm text-center mb-6">Esta es un area segura. Confirma tu contrasena antes de continuar.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <label for="password" class="block text-xs font-bold text-slate-500 uppercase mb-1">Contrasena</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none transition text-sm text-slate-800 placeholder-slate-400 @error('password') border-red-500 @enderror"
                    onfocus="this.style.borderColor='var(--platform-accent)'" onblur="this.style.borderColor=''"
                    placeholder="••••••••">
            </div>
            @error('password')
                <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="w-full bg-platform text-white font-bold py-3.5 rounded-xl bg-platform-hover transition shadow-lg transform active:scale-95 duration-200 flex items-center justify-center gap-2">
            <span>Confirmar</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </button>
    </form>
</x-guest-layout>
