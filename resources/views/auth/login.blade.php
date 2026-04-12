<x-auth-shell title="Acceso | {{ config('app.name', 'Instituto Marakame') }}" card-max-width="30rem">
    <img class="logo-tarjeta" src="{{ asset('images/login/logo_marakame.png') }}" alt="Instituto Marakame"
         onerror="this.style.display='none'">

    <div class="encabezado-formulario">
        <h1 class="titulo-formulario">Iniciar sesión</h1>
        <p class="descripcion-formulario">Ingresa con tu cuenta institucional para acceder al sistema.</p>
    </div>

    @if (session('status'))
        <div class="alerta alerta-exito">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alerta alerta-error">Verifica tus credenciales e intenta nuevamente.</div>
    @endif

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="campo">
            <label for="email">Correo institucional</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <div class="error-campo">{{ $message }}</div>
            @enderror
        </div>

        <div class="campo">
            <label for="password">Contrasena</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
            @error('password')
                <div class="error-campo">{{ $message }}</div>
            @enderror
        </div>

        <div class="fila-opciones">
            <label class="recordarme" for="remember_me">
                <input id="remember_me" type="checkbox" name="remember">
                <span>Recordarme</span>
            </label>

            @if (Route::has('password.request'))
                <a class="enlace-texto" href="{{ route('password.request') }}">Olvidaste tu contrasena?</a>
            @endif
        </div>

        <button type="submit" class="boton-secundario">Entrar al sistema</button>

        @if (Route::has('register'))
            <p class="enlace-inferior">
                No tienes cuenta?
                <a href="{{ route('register') }}">Solicitar acceso</a>
            </p>
        @endif
    </form>
</x-auth-shell>
