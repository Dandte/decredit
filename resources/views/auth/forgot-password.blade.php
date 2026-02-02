<x-guest-layout>
    @section('title', 'Recuperar Contrasena')

    <p class="text-slate-500 text-sm text-center mb-6">Olvidaste tu contrasena? Ingresa tu correo y te enviaremos un enlace para restablecerla.</p>

    @if (session('status'))
        <div class="mb-4 rounded-lg p-3 text-sm font-medium" style="background-color: color-mix(in srgb, var(--platform-accent) 10%, white); color: color-mix(in srgb, var(--platform-color) 80%, black);">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-xs font-bold text-slate-500 uppercase mb-1">Correo Electronico</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none transition text-sm text-slate-800 placeholder-slate-400 @error('email') border-red-500 @enderror"
                    onfocus="this.style.borderColor='var(--platform-accent)'" onblur="this.style.borderColor=''"
                    placeholder="ejemplo@correo.com">
            </div>
            @error('email')
                <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="w-full bg-platform text-white font-bold py-3.5 rounded-xl bg-platform-hover transition shadow-lg transform active:scale-95 duration-200 flex items-center justify-center gap-2">
            <span>Enviar Enlace</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </button>
    </form>

    <div class="mt-6 text-center pt-4 border-t border-slate-100">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1 font-bold transition uppercase text-xs tracking-wider" style="color: var(--platform-accent);">
            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/></svg>
            Volver al Login
        </a>
    </div>
</x-guest-layout>
