<x-auth-shell :title="config('app.name', 'Instituto Marakame')" card-max-width="28rem">
    <img class="logo-tarjeta" src="{{ asset('images/login/logo_marakame.png') }}" alt="Instituto Marakame"
         onerror="this.style.display='none'">
    <p class="subtitulo-tarjeta">Plataforma Clínica</p>

    @if (Route::has('login'))
        <div class="acciones">
            @auth
                <a href="{{ route('dashboard') }}" class="boton">Ir al Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="boton">Iniciar Sesión</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="boton-contorno">Crear Cuenta</a>
                @endif
            @endauth
        </div>
    @endif
</x-auth-shell>