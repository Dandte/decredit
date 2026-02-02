<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ strtoupper($platformName ?? 'DEKREDIT') }} - Inclusion Financiera Real</title>

    @if($platformIcon ?? null)
        <link rel="icon" href="{{ Storage::url($platformIcon) }}">
    @else
        <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='16' fill='{{ urlencode($platformColor ?? '#064E3B') }}'/><rect x='18' y='15' width='12' height='45' rx='3' fill='white'/><path d='M34 40L49 60H65L45 35Z' fill='white'/><path d='M34 33L53 15H69L45 30Z' fill='{{ urlencode($platformAccent ?? '#22C55E') }}'/></svg>" type="image/svg+xml">
    @endif

    <!-- Scripts & Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Manrope', sans-serif; }

        :root {
            --platform-color: {{ $platformColor ?? '#064E3B' }};
            --platform-accent: {{ $platformAccent ?? '#22C55E' }};
            --platform-text: {{ $platformText ?? '#0F172A' }};
        }

        .bg-platform { background-color: var(--platform-color); }
        .text-platform { color: var(--platform-color); }
        .text-platform-accent { color: var(--platform-accent); }
        .border-platform-accent { border-color: var(--platform-accent); }

        /* Animaciones */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 1s cubic-bezier(0.5, 0, 0, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .phone-card { transition: all 0.4s ease; }
        .phone-card:hover { transform: translateY(-10px); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15); }

        .btn-animate { transition: transform 0.2s; }
        .btn-animate:active { transform: scale(0.95); }

        .typing-dot { animation: typing 1s infinite; }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }
        @keyframes typing {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased" x-data="{ mobileMenu: false }">

    <!-- Navbar -->
    <nav id="navbar" class="bg-platform sticky top-0 z-50 border-b border-white/10 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <a href="#" class="flex items-center gap-2 group transform hover:scale-105 transition duration-300">
                    @if($platformLogo ?? null)
                        <img src="{{ Storage::url($platformLogo) }}" alt="{{ $platformName ?? 'Logo' }}" class="h-10 max-w-[180px] object-contain">
                    @else
                        <svg width="140" height="32" viewBox="0 0 350 80" fill="none">
                            <g transform="translate(0, 10)">
                                <rect x="0" y="0" width="16" height="60" rx="4" fill="#FFFFFF"/>
                                <path d="M22 34L42 60H64L38 30L22 34Z" fill="#FFFFFF"/>
                                <path d="M22 26L48 0H70L38 22L22 26Z" fill="{{ $platformAccent ?? '#22C55E' }}"/>
                            </g>
                            <text x="85" y="55" font-family="'Manrope', sans-serif" font-weight="800" font-size="42" letter-spacing="-1" fill="#FFFFFF">{{ strtoupper($platformName ?? 'DEKREDIT') }}</text>
                        </svg>
                    @endif
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#catalogo" class="text-white/80 hover:text-white text-sm font-semibold transition hover:underline decoration-2 underline-offset-4" style="text-decoration-color: var(--platform-accent);">Catalogo</a>
                    <a href="#como-funciona" class="text-white/80 hover:text-white text-sm font-semibold transition hover:underline decoration-2 underline-offset-4" style="text-decoration-color: var(--platform-accent);">Como Funciona</a>
                    <a href="#ventajas" class="text-white/80 hover:text-white text-sm font-semibold transition hover:underline decoration-2 underline-offset-4" style="text-decoration-color: var(--platform-accent);">Nosotros</a>
                    <a href="#contacto" class="text-white/80 hover:text-white text-sm font-semibold transition hover:underline decoration-2 underline-offset-4" style="text-decoration-color: var(--platform-accent);">Contacto</a>
                    <div class="w-px h-5 bg-white/20"></div>
                    <a href="{{ route('login') }}" class="text-white text-sm font-bold transition" style="color: var(--platform-accent);">Mis Pagos</a>
                    <a href="#contacto" class="text-sm font-bold px-5 py-2.5 rounded-lg transition shadow-lg transform hover:-translate-y-0.5 btn-animate" style="background-color: var(--platform-accent); color: var(--platform-color);">
                        Solicitar Equipo
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenu = !mobileMenu" class="md:hidden text-white/80 hover:text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileMenu" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu Dropdown -->
            <div x-show="mobileMenu" x-cloak x-transition class="md:hidden pb-6 pt-2 border-t border-white/10 space-y-3">
                <a href="#catalogo" @click="mobileMenu = false" class="block text-white/80 hover:text-white text-base font-semibold py-2">Catalogo</a>
                <a href="#como-funciona" @click="mobileMenu = false" class="block text-white/80 hover:text-white text-base font-semibold py-2">Como Funciona</a>
                <a href="#ventajas" @click="mobileMenu = false" class="block text-white/80 hover:text-white text-base font-semibold py-2">Nosotros</a>
                <a href="#contacto" @click="mobileMenu = false" class="block text-white/80 hover:text-white text-base font-semibold py-2">Contacto</a>
                <a href="{{ route('login') }}" class="block bg-white/10 text-white text-base font-bold px-4 py-3 rounded-lg text-center mt-4">Mis Pagos</a>
                <a href="#contacto" class="block text-base font-bold px-4 py-3 rounded-lg text-center shadow-lg" style="background-color: var(--platform-accent); color: var(--platform-color);">Solicitar Equipo</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-platform pt-16 pb-32 md:pt-24 md:pb-40">
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-white/5 to-transparent pointer-events-none"></div>
        <div class="absolute top-20 right-20 w-96 h-96 rounded-full blur-[120px] opacity-10 animate-pulse" style="background-color: var(--platform-accent);"></div>

        <div class="absolute -bottom-1 left-0 w-full z-10">
            <svg viewBox="0 0 1440 60" fill="none" class="w-full h-auto text-slate-50"><path d="M0 60V30C240 0 480 0 720 30C960 60 1200 60 1440 30V60H0Z" fill="currentColor"/></svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
            <div class="grid lg:grid-cols-2 gap-12 items-center">

                <div class="text-center lg:text-left space-y-8 fade-in-up">
                    <div class="inline-flex items-center gap-2 bg-white/10 rounded-full px-4 py-1.5 border border-white/5 hover:bg-white/20 transition cursor-default">
                        <span class="w-2 h-2 rounded-full animate-pulse" style="background-color: var(--platform-accent);"></span>
                        <span class="text-green-300 text-xs font-bold uppercase tracking-wider">Inclusion Financiera Real</span>
                    </div>

                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight">
                        Revolucionamos la<br>
                        <span style="color: var(--platform-accent);">financiacion a plazos.</span>
                    </h1>

                    <p class="text-white/70 text-lg md:text-xl max-w-lg mx-auto lg:mx-0 leading-relaxed">
                        Creemos en la inclusion financiera. No somos una Fintech mas, somos tu aliado para que estrenes celular con una <strong>cuota inicial minima</strong> y pagos a tu medida.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="#catalogo" class="btn-animate inline-flex items-center justify-center gap-2 text-base font-bold px-8 py-4 rounded-xl transition shadow-lg" style="background-color: var(--platform-accent); color: var(--platform-color);">
                            Ver Catalogo
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="#contacto" class="btn-animate inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white text-base font-bold px-8 py-4 rounded-xl transition backdrop-blur-sm border border-white/10">
                            Solicitar ahora
                        </a>
                    </div>

                    <!-- Social Proof -->
                    <div class="pt-4 flex items-center justify-center lg:justify-start gap-4 opacity-80">
                        <div class="flex -space-x-3">
                            <img src="https://i.pravatar.cc/100?img=12" alt="User" class="w-10 h-10 rounded-full border-2" style="border-color: var(--platform-color);">
                            <img src="https://i.pravatar.cc/100?img=33" alt="User" class="w-10 h-10 rounded-full border-2" style="border-color: var(--platform-color);">
                            <img src="https://i.pravatar.cc/100?img=59" alt="User" class="w-10 h-10 rounded-full border-2" style="border-color: var(--platform-color);">
                            <div class="w-10 h-10 rounded-full border-2 bg-white flex items-center justify-center text-xs font-bold" style="border-color: var(--platform-color); color: var(--platform-color);">+5k</div>
                        </div>
                        <p class="text-sm text-green-100">Clientes confiando en nosotros</p>
                    </div>
                </div>

                <!-- Hero Visual (Phone Card) -->
                <div class="hidden lg:flex justify-center fade-in-up" style="animation-delay: 0.2s;">
                    <div class="relative group">
                        <div class="absolute -inset-4 rounded-[3rem] opacity-20 blur-3xl animate-pulse group-hover:opacity-40 transition duration-500" style="background-color: var(--platform-accent);"></div>

                        <div class="w-72 h-[480px] rounded-[2.5rem] border-8 border-white/10 bg-gradient-to-br from-slate-900 to-slate-800 p-6 flex flex-col justify-between shadow-2xl relative z-10 transform rotate-3 hover:rotate-0 transition duration-500 hover:translate-y-[-10px]">
                            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-24 h-6 bg-black rounded-b-2xl"></div>

                            <div class="mt-8 space-y-6">
                                <div class="flex justify-between items-center">
                                    <div class="h-8 w-8 rounded-full bg-white/10 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                                    </div>
                                    <div class="h-8 w-8 rounded-full flex items-center justify-center font-bold text-xs" style="background-color: var(--platform-accent); color: var(--platform-color);">SA</div>
                                </div>

                                <div class="text-center">
                                    <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Credito Aprobado</p>
                                    <h3 class="text-4xl font-bold text-white">$4.5M</h3>
                                    <p class="text-green-400 text-xs font-bold mt-1">Usuario Reportado: OK</p>
                                </div>

                                <div class="bg-white/5 rounded-2xl p-4 border border-white/5">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: var(--platform-accent); color: var(--platform-color);">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-white font-bold text-sm">Galaxy S24 Ultra</p>
                                            <p class="text-slate-400 text-xs">Pago Quincenal</p>
                                        </div>
                                    </div>
                                    <div class="w-full bg-slate-700 h-1.5 rounded-full overflow-hidden">
                                        <div class="w-full h-full rounded-full" style="background-color: var(--platform-accent);"></div>
                                    </div>
                                    <div class="flex justify-between mt-2 text-[10px] text-slate-400">
                                        <span>Procesando envio...</span>
                                        <span style="color: var(--platform-accent);">100%</span>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-xl py-3 text-center cursor-pointer transition shadow-lg" style="background-color: var(--platform-accent); color: var(--platform-color);">
                                <span class="font-bold text-sm">Estrenar Ya!</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12 bg-slate-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 divide-x divide-slate-200/50 reveal">
                <div class="text-center px-4 hover:-translate-y-1 transition duration-300">
                    <p class="text-3xl md:text-4xl font-extrabold text-platform">20min</p>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Aprobacion Rapida</p>
                </div>
                <div class="text-center px-4 hover:-translate-y-1 transition duration-300">
                    <p class="text-3xl md:text-4xl font-extrabold text-platform">5k+</p>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Equipos Entregados</p>
                </div>
                <div class="text-center px-4 hover:-translate-y-1 transition duration-300">
                    <p class="text-3xl md:text-4xl font-extrabold text-platform-accent">100%</p>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Reportados OK</p>
                </div>
                <div class="text-center px-4 hover:-translate-y-1 transition duration-300">
                    <p class="text-3xl md:text-4xl font-extrabold text-platform-accent">Baja</p>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Inicial Minima</p>
                </div>
            </div>
        </div>
    </section>

    <!-- IA Recommender Section -->
    <section class="py-16 bg-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(var(--platform-color) 1px, transparent 1px); background-size: 24px 24px;"></div>
        <div class="max-w-4xl mx-auto px-6 relative z-10 text-center reveal">
            <span class="inline-block py-1 px-3 rounded-full text-xs font-bold uppercase tracking-wider mb-4" style="background-color: var(--platform-color); color: var(--platform-accent);">Inteligencia Artificial</span>
            <h2 class="text-3xl font-extrabold text-slate-900 mb-4">No sabes cual elegir?</h2>
            <p class="text-slate-500 mb-8 max-w-xl mx-auto">Dile a nuestra IA que necesitas (ej: "Soy Uber y necesito bateria", "Quiero fotos pro") y te buscaremos el celular perfecto para tu presupuesto quincenal.</p>

            <div class="bg-white p-2 rounded-2xl shadow-xl shadow-green-900/5 flex flex-col md:flex-row gap-2 max-w-2xl mx-auto border border-slate-100 ring-1 ring-slate-100 transition-all" style="--tw-ring-color: var(--platform-accent);">
                <input type="text" id="recommendationInput" placeholder="Ej: Busco un celular con buena camara por menos de 150k quincenal..." class="flex-1 px-6 py-4 rounded-xl text-slate-700 bg-slate-50 focus:outline-none focus:bg-white placeholder-slate-400 border border-transparent transition">
                <button onclick="getRecommendation()" id="btnRecommend" class="btn-animate bg-platform text-white px-8 py-4 rounded-xl font-bold transition flex items-center justify-center gap-2 shadow-lg">
                    <span id="btnText">Recomendar</span>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
                </button>
            </div>

            <div id="recommendationResult" class="hidden mt-8 text-left bg-white p-6 rounded-2xl shadow-xl border border-green-100 animate-[fadeInUp_0.5s]"></div>
        </div>
    </section>

    <!-- Como Funciona -->
    <section id="como-funciona" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 reveal">
                <span class="text-platform-accent font-bold tracking-widest uppercase text-xs">Proceso Simple</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-2">Como obtengo mi equipo?</h2>
                <p class="text-slate-500 mt-4 max-w-xl mx-auto">En solo 3 pasos estaras estrenando tecnologia, incluso si estas reportado.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="relative bg-white rounded-2xl p-8 shadow-sm border border-slate-100 text-center group hover:shadow-xl transition duration-300 reveal">
                    <div class="absolute -top-5 left-1/2 -translate-x-1/2 w-10 h-10 rounded-full flex items-center justify-center text-sm font-extrabold text-white bg-platform shadow-lg border-4 border-slate-50 group-hover:scale-110 transition">1</div>
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6 mt-4 bg-green-50 group-hover:text-white transition" style="color: var(--platform-color);">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
                    </div>
                    <h3 class="font-bold text-xl mb-3 text-slate-900">Solicita Digital</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Llena el formulario o habla con nuestra IA. Solo necesitas tu cedula y demostrar ingresos. <br><strong>Completa tus datos y un asesor se comunicara pronto!</strong></p>
                </div>

                <div class="relative bg-white rounded-2xl p-8 shadow-sm border border-slate-100 text-center group hover:shadow-xl transition duration-300 reveal" style="transition-delay: 100ms;">
                    <div class="absolute -top-5 left-1/2 -translate-x-1/2 w-10 h-10 rounded-full flex items-center justify-center text-sm font-extrabold text-white bg-platform shadow-lg border-4 border-slate-50 group-hover:scale-110 transition">2</div>
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6 mt-4 bg-green-50 group-hover:text-white transition" style="color: var(--platform-color);">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    </div>
                    <h3 class="font-bold text-xl mb-3 text-slate-900">Pago Inicial Minimo</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Paga una pequena cuota inicial para activar tu credito. Sin sorpresas ni costos ocultos.</p>
                </div>

                <div class="relative bg-white rounded-2xl p-8 shadow-sm border border-slate-100 text-center group hover:shadow-xl transition duration-300 reveal" style="transition-delay: 200ms;">
                    <div class="absolute -top-5 left-1/2 -translate-x-1/2 w-10 h-10 rounded-full flex items-center justify-center text-sm font-extrabold text-white bg-platform shadow-lg border-4 border-slate-50 group-hover:scale-110 transition">3</div>
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6 mt-4 bg-green-50 group-hover:text-white transition" style="color: var(--platform-color);">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/></svg>
                    </div>
                    <h3 class="font-bold text-xl mb-3 text-slate-900">Recibe y Disfruta</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Recibe el equipo hoy mismo. Luego, realiza tus pagos comodamente cada quincena.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Catalogo -->
    <section id="catalogo" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 reveal">
                <span class="text-platform-accent font-bold tracking-widest uppercase text-xs">Catalogo</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-2">Equipos Populares</h2>
                <p class="text-slate-500 mt-2">Calculado con financiamiento flexible quincenal.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="phone-card bg-white rounded-3xl p-6 border border-slate-100 shadow-lg relative overflow-hidden group reveal">
                     <div class="h-60 bg-slate-50 rounded-2xl mb-6 flex items-center justify-center relative overflow-hidden p-4">
                        <img src="https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?auto=format&fit=crop&q=80&w=400" alt="Samsung A55" class="object-contain h-full mix-blend-multiply group-hover:scale-110 transition duration-500">
                        <span class="absolute top-4 right-4 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wide" style="background-color: var(--platform-color);">Inicial Baja</span>
                     </div>
                     <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xl font-bold text-slate-900">Samsung A55</h3>
                        <span class="bg-slate-100 text-slate-600 text-xs px-2 py-1 rounded-md font-bold">128GB</span>
                     </div>
                     <p class="text-slate-500 text-xs mb-6">Pantalla Super AMOLED, camara de 50MP y resistencia al agua.</p>
                     <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Quincenal</p>
                            <p class="text-2xl font-extrabold" style="color: var(--platform-color);">$95.000</p>
                        </div>
                        <a href="#contacto" class="p-3 rounded-xl transition shadow-md btn-animate" style="background-color: var(--platform-accent); color: var(--platform-color);">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                     </div>
                </div>

                <div class="phone-card bg-white rounded-3xl p-6 border border-slate-100 shadow-lg relative overflow-hidden group reveal" style="transition-delay: 100ms;">
                     <div class="h-60 bg-slate-50 rounded-2xl mb-6 flex items-center justify-center relative overflow-hidden p-4">
                        <img src="https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?auto=format&fit=crop&q=80&w=400" alt="Samsung S24" class="object-contain h-full mix-blend-multiply group-hover:scale-110 transition duration-500">
                        <span class="absolute top-4 right-4 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wide" style="background-color: var(--platform-accent); color: var(--platform-color);">Top</span>
                     </div>
                     <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xl font-bold text-slate-900">Galaxy S24</h3>
                        <span class="bg-slate-100 text-slate-600 text-xs px-2 py-1 rounded-md font-bold">256GB</span>
                     </div>
                     <p class="text-slate-500 text-xs mb-6">Potencia Galaxy AI y pantalla Dynamic AMOLED 2X.</p>
                     <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Quincenal</p>
                            <p class="text-2xl font-extrabold" style="color: var(--platform-color);">$145.000</p>
                        </div>
                        <a href="#contacto" class="bg-white border p-3 rounded-xl transition btn-animate" style="border-color: var(--platform-accent); color: var(--platform-accent);">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                     </div>
                </div>

                <div class="phone-card bg-white rounded-3xl p-6 border border-slate-100 shadow-lg relative overflow-hidden group reveal" style="transition-delay: 200ms;">
                     <div class="h-60 bg-slate-50 rounded-2xl mb-6 flex items-center justify-center relative overflow-hidden p-4">
                        <img src="https://images.unsplash.com/photo-1598327105666-5b89351aff23?auto=format&fit=crop&q=80&w=400" alt="Xiaomi" class="object-contain h-full mix-blend-multiply group-hover:scale-110 transition duration-500">
                     </div>
                     <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xl font-bold text-slate-900">Redmi Note 13</h3>
                        <span class="bg-slate-100 text-slate-600 text-xs px-2 py-1 rounded-md font-bold">256GB</span>
                     </div>
                     <p class="text-slate-500 text-xs mb-6">Camara de 200MP, carga rapida y diseno premium.</p>
                     <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Quincenal</p>
                            <p class="text-2xl font-extrabold" style="color: var(--platform-color);">$65.000</p>
                        </div>
                        <a href="#contacto" class="bg-white border p-3 rounded-xl transition btn-animate" style="border-color: var(--platform-accent); color: var(--platform-accent);">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                     </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ventajas -->
    <section id="ventajas" class="py-20 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="reveal">
                    <span class="inline-block text-xs font-bold uppercase tracking-widest mb-3 text-platform-accent">Por que {{ strtoupper($platformName ?? 'DEKREDIT') }}?</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-6 text-slate-900">Creemos en la inclusion financiera.</h2>
                    <p class="text-slate-500 mb-8 text-lg">Llegamos para revolucionar la financiacion a plazos. Aprobamos donde otros rechazan.</p>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0" style="color: var(--platform-color);">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Consultamos Datacredito</h4>
                                <p class="text-slate-500">Realizamos consulta en centrales de riesgo como parte del proceso, sin que el reporte negativo afecte tu aprobacion.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0" style="color: var(--platform-color);">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Aliados en todo Colombia</h4>
                                <p class="text-slate-500">Contamos con una amplia red de aliados en todo el pais para brindarte el mejor servicio y entrega rapida.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0" style="color: var(--platform-color);">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Pagos Quincenales</h4>
                                <p class="text-slate-500">Cuotas flexibles cada 15 dias que se ajustan a tu flujo de caja.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0" style="color: var(--platform-color);">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Inicial Minima</h4>
                                <p class="text-slate-500">Solo necesitas un pequeno aporte inicial para llevarte tu equipo hoy mismo.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Visual Card -->
                <div class="hidden lg:block relative reveal" style="transition-delay: 200ms;">
                    <div class="relative rounded-3xl p-8 shadow-2xl bg-gradient-to-br from-slate-50 to-white border border-slate-100 phone-card">
                        <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full opacity-20 blur-3xl" style="background-color: var(--platform-accent);"></div>

                        <div class="flex items-center gap-4 mb-6 pb-6 border-b border-slate-100">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white shadow-md" style="background-color: var(--platform-color);">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/></svg>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-slate-900">Samsung Galaxy S24 Ultra</p>
                                <p class="text-sm text-slate-400">Gama Premium - Titanium</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Precio Lista</span>
                                <span class="font-bold text-slate-900 line-through">$6.800.000</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-500 font-medium">Pago Quincenal</span>
                                <span class="text-2xl font-extrabold" style="color: var(--platform-color);">$240.000</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                <div class="h-full w-[25%]" style="background-color: var(--platform-accent);"></div>
                            </div>
                            <p class="text-xs text-slate-400 text-center">Inicial minima requerida</p>
                        </div>

                        <button class="mt-8 w-full text-white font-bold py-4 rounded-xl transition shadow-lg flex items-center justify-center gap-2 btn-animate" style="background-color: var(--platform-color);">
                            Aplicar a este Credito
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FORMULARIO DE CONTACTO / LEADS -->
    <section id="contacto" class="py-20 bg-slate-50 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">

                <!-- Info -->
                <div class="reveal">
                    <span class="text-platform-accent font-bold tracking-widest uppercase text-xs">Contacto</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-2 mb-4">Quieres tu equipo?</h2>
                    <p class="text-slate-500 text-lg mb-8">Completa el formulario y un asesor se comunicara contigo en menos de 24 horas para guiarte en el proceso.</p>

                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0" style="background-color: color-mix(in srgb, var(--platform-accent) 15%, transparent); color: var(--platform-color);">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            </div>
                            <p class="text-slate-700 font-medium">Sin codeudor ni fiador</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0" style="background-color: color-mix(in srgb, var(--platform-accent) 15%, transparent); color: var(--platform-color);">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            </div>
                            <p class="text-slate-700 font-medium">Solo cedula e ingresos demostrables</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0" style="background-color: color-mix(in srgb, var(--platform-accent) 15%, transparent); color: var(--platform-color);">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            </div>
                            <p class="text-slate-700 font-medium">Aprobacion en 20 minutos</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0" style="background-color: color-mix(in srgb, var(--platform-accent) 15%, transparent); color: var(--platform-color);">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            </div>
                            <p class="text-slate-700 font-medium">Tus datos estan protegidos</p>
                        </div>
                    </div>
                </div>

                <!-- Formulario -->
                <div class="reveal" style="transition-delay: 150ms;">
                    @if(session('lead_success'))
                    <div class="mb-6 p-4 rounded-2xl border text-sm font-medium" style="background-color: color-mix(in srgb, var(--platform-accent) 10%, white); border-color: color-mix(in srgb, var(--platform-accent) 30%, transparent); color: var(--platform-color);">
                        <div class="flex items-center gap-3">
                            <svg class="w-6 h-6 shrink-0" style="color: var(--platform-accent);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p>{{ session('lead_success') }}</p>
                        </div>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('leads.store') }}" class="bg-white rounded-2xl p-6 md:p-8 shadow-xl border border-slate-100" x-data="{ termsAccepted: false, dataAccepted: false }">
                        @csrf

                        <h3 class="text-xl font-bold text-slate-900 mb-6">Solicita informacion</h3>

                        <div class="space-y-4">
                            <!-- Nombre -->
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nombre completo *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Tu nombre completo" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-[--platform-accent] transition">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Telefono -->
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Telefono / WhatsApp *</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="Ej: 300 123 4567" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-[--platform-accent] transition">
                                @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Correo electronico</label>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="tu@correo.com (opcional)" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-[--platform-accent] transition">
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Ciudad -->
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Ciudad</label>
                                <input type="text" name="city" value="{{ old('city') }}" placeholder="Tu ciudad (opcional)" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-[--platform-accent] transition">
                                @error('city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Mensaje -->
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Que equipo te interesa?</label>
                                <textarea name="message" rows="3" placeholder="Ej: Me interesa el Galaxy S24, quiero saber las cuotas..." class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-[--platform-accent] transition resize-none">{{ old('message') }}</textarea>
                                @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Terminos y Condiciones -->
                            <div class="pt-4 border-t border-slate-100 space-y-3">
                                <label class="flex items-start gap-3 cursor-pointer group">
                                    <input type="checkbox" name="accepted_terms" value="1" x-model="termsAccepted" class="mt-1 w-4 h-4 rounded border-slate-300 focus:ring-0" style="accent-color: var(--platform-accent);">
                                    <span class="text-xs text-slate-500 leading-relaxed">
                                        Acepto los <a href="#" onclick="document.getElementById('termsModal').classList.remove('hidden'); return false;" class="font-bold underline" style="color: var(--platform-color);">Terminos y Condiciones</a> del servicio de financiamiento ofrecido por {{ $platformName ?? 'DEKREDIT' }}. *
                                    </span>
                                </label>
                                @error('accepted_terms') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                                <label class="flex items-start gap-3 cursor-pointer group">
                                    <input type="checkbox" name="accepted_data_usage" value="1" x-model="dataAccepted" class="mt-1 w-4 h-4 rounded border-slate-300 focus:ring-0" style="accent-color: var(--platform-accent);">
                                    <span class="text-xs text-slate-500 leading-relaxed">
                                        Autorizo el <a href="#" onclick="document.getElementById('dataModal').classList.remove('hidden'); return false;" class="font-bold underline" style="color: var(--platform-color);">tratamiento de mis datos personales</a> conforme a la Ley 1581 de 2012 y su decreto reglamentario 1377 de 2013, para fines de contacto comercial, evaluacion crediticia y gestion del servicio. *
                                    </span>
                                </label>
                                @error('accepted_data_usage') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                            </div>

                            <!-- Submit -->
                            <button type="submit" :disabled="!termsAccepted || !dataAccepted" class="w-full font-bold py-4 rounded-xl transition shadow-lg flex items-center justify-center gap-2 btn-animate disabled:opacity-40 disabled:cursor-not-allowed" style="background-color: var(--platform-accent); color: var(--platform-color);">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                Enviar Solicitud
                            </button>

                            <p class="text-[10px] text-slate-400 text-center">Tus datos seran tratados de forma confidencial y segura.</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-platform text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-8 border-b border-white/10 pb-8 mb-8">
                <div class="flex items-center gap-2">
                    @if($platformLogo ?? null)
                        <img src="{{ Storage::url($platformLogo) }}" alt="{{ $platformName ?? 'Logo' }}" class="h-8 max-w-[160px] object-contain">
                    @else
                        <svg width="120" height="28" viewBox="0 0 350 80" fill="none">
                            <g transform="translate(0, 10)">
                                <rect x="0" y="0" width="16" height="60" rx="4" fill="#FFFFFF"/>
                                <path d="M22 34L42 60H64L38 30L22 34Z" fill="#FFFFFF"/>
                                <path d="M22 26L48 0H70L38 22L22 26Z" fill="{{ $platformAccent ?? '#22C55E' }}"/>
                            </g>
                            <text x="85" y="55" font-family="'Manrope', sans-serif" font-weight="800" font-size="42" letter-spacing="-1" fill="#FFFFFF">{{ strtoupper($platformName ?? 'DEKREDIT') }}</text>
                        </svg>
                    @endif
                </div>
                <div class="flex gap-8 text-sm font-medium text-white/60">
                    <a href="#" onclick="document.getElementById('termsModal').classList.remove('hidden'); return false;" class="hover:text-white transition">Terminos</a>
                    <a href="#" onclick="document.getElementById('dataModal').classList.remove('hidden'); return false;" class="hover:text-white transition">Privacidad</a>
                    <a href="#catalogo" class="hover:text-white transition">Catalogo</a>
                    <a href="#contacto" class="hover:text-white transition">Contacto</a>
                </div>
            </div>
            <div class="text-center text-white/30 text-xs font-bold uppercase tracking-widest">
                &copy; {{ date('Y') }} {{ strtoupper($platformName ?? 'DEKREDIT') }}. Todos los derechos reservados.
            </div>
        </div>
    </footer>

    <!-- MODAL: Terminos y Condiciones -->
    <div id="termsModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[80vh] overflow-hidden flex flex-col">
            <div class="bg-platform p-6 text-white flex justify-between items-center shrink-0">
                <h3 class="text-lg font-bold">Terminos y Condiciones</h3>
                <button onclick="document.getElementById('termsModal').classList.add('hidden')" class="text-white/60 hover:text-white">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 overflow-y-auto text-sm text-slate-600 space-y-4">
                <p class="font-bold text-slate-900">{{ strtoupper($platformName ?? 'DEKREDIT') }} - Terminos y Condiciones del Servicio</p>
                <p><strong>1. Objeto:</strong> Los presentes terminos regulan la relacion entre {{ $platformName ?? 'DEKREDIT' }} y el usuario que solicita el servicio de financiamiento para adquisicion de equipos tecnologicos (celulares).</p>
                <p><strong>2. Requisitos:</strong> El solicitante debe ser mayor de edad, presentar documento de identidad vigente y demostrar capacidad de pago mediante comprobantes de ingresos.</p>
                <p><strong>3. Financiamiento:</strong> {{ $platformName ?? 'DEKREDIT' }} ofrece planes de financiamiento con pagos quincenales. Las tasas, plazos y condiciones seran informados previo a la firma del contrato.</p>
                <p><strong>4. Cuota Inicial:</strong> Se requiere el pago de una cuota inicial minima, cuyo monto depende del equipo seleccionado y la evaluacion crediticia realizada.</p>
                <p><strong>5. Obligaciones del Usuario:</strong> El usuario se compromete a realizar los pagos en las fechas acordadas. El incumplimiento podra generar intereses moratorios y reporte a centrales de riesgo.</p>
                <p><strong>6. Consulta en Centrales de Riesgo:</strong> Al aceptar estos terminos, el usuario autoriza expresamente a {{ $platformName ?? 'DEKREDIT' }} a consultar su informacion en centrales de riesgo (Datacredito, TransUnion, etc.) como parte del proceso de evaluacion.</p>
                <p><strong>7. Entrega:</strong> Una vez aprobado el credito y realizado el pago inicial, el equipo sera entregado en los tiempos establecidos.</p>
                <p><strong>8. Modificaciones:</strong> {{ $platformName ?? 'DEKREDIT' }} se reserva el derecho de modificar estos terminos, notificando previamente a los usuarios.</p>
                <p class="text-xs text-slate-400">Ultima actualizacion: {{ date('d/m/Y') }}</p>
            </div>
            <div class="p-4 border-t border-slate-100 shrink-0">
                <button onclick="document.getElementById('termsModal').classList.add('hidden')" class="w-full font-bold py-3 rounded-xl transition" style="background-color: var(--platform-accent); color: var(--platform-color);">Entendido</button>
            </div>
        </div>
    </div>

    <!-- MODAL: Politica de Datos -->
    <div id="dataModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[80vh] overflow-hidden flex flex-col">
            <div class="bg-platform p-6 text-white flex justify-between items-center shrink-0">
                <h3 class="text-lg font-bold">Politica de Tratamiento de Datos</h3>
                <button onclick="document.getElementById('dataModal').classList.add('hidden')" class="text-white/60 hover:text-white">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 overflow-y-auto text-sm text-slate-600 space-y-4">
                <p class="font-bold text-slate-900">Politica de Tratamiento de Datos Personales</p>
                <p><strong>Responsable:</strong> {{ $platformName ?? 'DEKREDIT' }} Fintech S.A., en cumplimiento de la Ley 1581 de 2012 y el Decreto 1377 de 2013.</p>
                <p><strong>Finalidad del Tratamiento:</strong> Los datos personales recopilados seran utilizados para:</p>
                <ul class="list-disc pl-5 space-y-1">
                    <li>Contactar al titular para ofrecer informacion sobre productos y servicios de financiamiento.</li>
                    <li>Realizar evaluacion de riesgo crediticio, incluyendo consulta en centrales de riesgo.</li>
                    <li>Gestionar la relacion comercial y contractual.</li>
                    <li>Enviar comunicaciones relacionadas con el servicio, ofertas y promociones.</li>
                    <li>Cumplir con obligaciones legales y regulatorias.</li>
                </ul>
                <p><strong>Derechos del Titular:</strong> El titular de los datos tiene derecho a conocer, actualizar, rectificar y solicitar la supresion de sus datos personales, asi como revocar la autorizacion otorgada.</p>
                <p><strong>Seguridad:</strong> {{ $platformName ?? 'DEKREDIT' }} implementa medidas tecnicas, administrativas y fisicas para proteger los datos personales contra acceso no autorizado, perdida o alteracion.</p>
                <p><strong>Transferencia:</strong> Los datos podran ser compartidos con aliados comerciales y entidades financieras unicamente para los fines descritos y con las garantias de seguridad adecuadas.</p>
                <p><strong>Vigencia:</strong> Los datos seran conservados durante el tiempo necesario para cumplir las finalidades descritas y las obligaciones legales aplicables.</p>
                <p class="text-xs text-slate-400">Ultima actualizacion: {{ date('d/m/Y') }}</p>
            </div>
            <div class="p-4 border-t border-slate-100 shrink-0">
                <button onclick="document.getElementById('dataModal').classList.add('hidden')" class="w-full font-bold py-3 rounded-xl transition" style="background-color: var(--platform-accent); color: var(--platform-color);">Entendido</button>
            </div>
        </div>
    </div>

    <!-- Chat Widget -->
    <div id="aiChatWidget" class="fixed bottom-6 right-6 z-50 flex flex-col items-end">
        <div id="chatWindow" class="hidden bg-white w-80 md:w-96 rounded-2xl shadow-2xl border border-slate-200 overflow-hidden mb-4 transform origin-bottom-right transition-all duration-300">
            <div class="bg-platform p-4 flex justify-between items-center text-white">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs" style="background-color: var(--platform-accent); color: var(--platform-color);">AI</div>
                    <div>
                        <h4 class="font-bold text-sm">Asistente {{ $platformName ?? 'DEKREDIT' }}</h4>
                        <p class="text-[10px] text-green-200 flex items-center gap-1"><span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span> En linea</p>
                    </div>
                </div>
                <button onclick="toggleChat()" class="text-green-200 hover:text-white"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <div id="chatMessages" class="h-80 overflow-y-auto p-4 bg-slate-50 space-y-3">
                <div class="flex items-start gap-2">
                    <div class="w-6 h-6 rounded-full flex-shrink-0 flex items-center justify-center font-bold text-[10px] mt-1" style="background-color: var(--platform-accent); color: var(--platform-color);">AI</div>
                    <div class="bg-white p-3 rounded-2xl rounded-tl-none shadow-sm border border-slate-100 text-sm text-slate-700">
                        Hola! Tienes dudas sobre como sacar tu celular si estas reportado? Preguntame lo que quieras.
                    </div>
                </div>
            </div>
            <div class="p-3 bg-white border-t border-slate-100 flex gap-2">
                <input type="text" id="chatInput" placeholder="Escribe tu duda..." class="flex-1 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none" style="--tw-border-opacity: 1;" onkeypress="handleChatEnter(event)">
                <button onclick="sendChatMessage()" class="text-white p-2 rounded-lg transition" style="background-color: var(--platform-color);">
                    <svg class="w-4 h-4 transform rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </button>
            </div>
        </div>
        <button onclick="toggleChat()" class="p-4 rounded-full shadow-lg transition transform hover:scale-110 flex items-center justify-center relative group border-4 border-white btn-animate" style="background-color: var(--platform-accent); color: var(--platform-color);">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            <span class="absolute -top-1 -right-1 flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500 border-2" style="border-color: var(--platform-accent);"></span>
            </span>
        </button>
    </div>

    <script>
        // Navbar Scroll
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (!nav) return;
            if (window.scrollY > 10) {
                nav.classList.add('shadow-md');
                nav.style.backgroundColor = 'color-mix(in srgb, var(--platform-color) 95%, transparent)';
            } else {
                nav.classList.remove('shadow-md');
                nav.style.backgroundColor = '';
            }
        });

        // Reveal Animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add('active'); });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Gemini API Config
        const apiKey = "";
        const platformName = "{{ $platformName ?? 'DEKREDIT' }}";

        async function callGeminiAPI(prompt, systemInstruction = "") {
            try {
                const response = await fetch(`https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key=${apiKey}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ contents: [{ parts: [{ text: prompt }] }], systemInstruction: { parts: [{ text: systemInstruction }] } })
                });
                const data = await response.json();
                return data.candidates[0].content.parts[0].text;
            } catch (error) { return "Error de conexion. Intenta de nuevo."; }
        }

        // Recommender
        async function getRecommendation() {
            const input = document.getElementById('recommendationInput');
            const resultDiv = document.getElementById('recommendationResult');
            const btnText = document.getElementById('btnText');
            const query = input.value.trim();
            if (!query) return;

            btnText.innerText = "Pensando...";
            input.disabled = true;
            resultDiv.innerHTML = `<div class="flex items-center gap-2 text-slate-500"><span class="w-2 h-2 bg-slate-400 rounded-full typing-dot"></span> Analizando inventario...</div>`;
            resultDiv.classList.remove('hidden');

            const systemPrompt = `Experto ventas celulares ${platformName}. Recomienda 1 modelo. Inventario: Xiaomi Note 13, Samsung A55/S24, Motorola G84. Formato: **Nombre**, 1 frase motivo, precio quincenal estimado. Breve.`;
            const recommendation = await callGeminiAPI(query, systemPrompt);

            resultDiv.innerHTML = `<div class="flex gap-4"><div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-2xl flex-shrink-0">📱</div><div><h4 class="font-bold text-lg mb-1" style="color: var(--platform-color);">Recomendacion:</h4><div class="text-slate-700 text-sm leading-relaxed">${recommendation.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/\n/g, '<br>')}</div><a href="#catalogo" class="mt-4 block text-xs font-bold uppercase" style="color: var(--platform-accent);">Ver en catalogo →</a></div></div>`;
            btnText.innerText = "Recomendar";
            input.disabled = false;
        }

        // Chatbot
        function toggleChat() { document.getElementById('chatWindow').classList.toggle('hidden'); }
        function handleChatEnter(e) { if (e.key === 'Enter') sendChatMessage(); }
        async function sendChatMessage() {
            const input = document.getElementById('chatInput');
            const msgs = document.getElementById('chatMessages');
            const text = input.value.trim();
            if (!text) return;

            msgs.innerHTML += `<div class="flex items-start gap-2 flex-row-reverse"><div class="text-white p-3 rounded-2xl rounded-tr-none text-sm" style="background-color: var(--platform-color);">${text}</div></div>`;
            input.value = ''; msgs.scrollTop = msgs.scrollHeight;

            const loadId = 'l-'+Date.now();
            msgs.innerHTML += `<div id="${loadId}" class="flex items-start gap-2"><div class="bg-white p-3 rounded-2xl rounded-tl-none border border-slate-100 text-sm flex gap-1"><span class="w-1.5 h-1.5 bg-slate-400 rounded-full typing-dot"></span><span class="w-1.5 h-1.5 bg-slate-400 rounded-full typing-dot"></span></div></div>`;

            const prompt = `Asistente ${platformName}. Vendes celulares a credito a reportados. Requisitos: cedula e ingresos. No codeudor. Entrega inmediata. Breve.`;
            const reply = await callGeminiAPI(text, prompt);

            document.getElementById(loadId).remove();
            msgs.innerHTML += `<div class="flex items-start gap-2"><div class="bg-white p-3 rounded-2xl rounded-tl-none border border-slate-100 text-sm text-slate-700">${reply}</div></div>`;
            msgs.scrollTop = msgs.scrollHeight;
        }
    </script>
</body>
</html>
