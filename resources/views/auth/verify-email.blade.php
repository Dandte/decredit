<x-guest-layout>
    @section('title', 'Verificar Email')

    <p class="text-slate-500 text-sm text-center mb-6">Gracias por registrarte! Verifica tu correo electronico haciendo clic en el enlace que te enviamos. Si no lo recibiste, te enviaremos otro.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-lg p-3 text-sm font-medium" style="background-color: color-mix(in srgb, var(--platform-accent) 10%, white); color: color-mix(in srgb, var(--platform-color) 80%, black);">
            Se ha enviado un nuevo enlace de verificacion a tu correo electronico.
        </div>
    @endif

    <div class="flex items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="bg-platform text-white font-bold py-3 px-6 rounded-xl bg-platform-hover transition shadow-lg transform active:scale-95 duration-200 text-sm">
                Reenviar Verificacion
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-bold transition" style="color: var(--platform-color);">
                Cerrar Sesion
            </button>
        </form>
    </div>
</x-guest-layout>
