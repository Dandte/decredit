<x-guest-layout>
    @section('title', 'Iniciar Sesion')

    <p class="text-slate-500 text-sm text-center mb-6">Ingresa a tu cuenta para gestionar tus creditos.</p>

    <!-- Formulario -->
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-bold text-slate-500 uppercase mb-1">Correo Electronico</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none transition text-sm text-slate-800 placeholder-slate-400 @error('email') border-red-500 @enderror"
                    onfocus="this.style.borderColor='var(--platform-accent)'" onblur="this.style.borderColor=''"
                    placeholder="ejemplo@correo.com">
            </div>
            @error('email')
                <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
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

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-xs">
            <label for="remember_me" class="flex items-center text-slate-600 cursor-pointer hover:text-slate-800 transition">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 shadow-sm mr-2 cursor-pointer" style="color: var(--platform-color);" name="remember">
                <span>Recordarme</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="font-bold transition" style="color: var(--platform-color);">
                    Olvidaste tu contrasena?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full bg-platform text-white font-bold py-3.5 rounded-xl bg-platform-hover transition shadow-lg transform active:scale-95 duration-200 flex items-center justify-center gap-2">
            <span>Iniciar Sesion</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
    </form>

</x-guest-layout>
