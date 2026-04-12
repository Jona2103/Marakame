<x-auth-shell title="Registro | {{ config('app.name', 'Instituto Marakame') }}" card-max-width="34rem">
    <img class="logo-tarjeta" src="{{ asset('images/login/logo_marakame.png') }}" alt="Instituto Marakame"
         onerror="this.style.display='none'">

    <div class="encabezado-formulario">
        <h1 class="titulo-formulario">Crear cuenta</h1>
        <p class="descripcion-formulario">Registra un nuevo usuario para operar en la plataforma clínica del Instituto Marakame.</p>
    </div>

    @if ($errors->any())
        <div class="alerta alerta-error">Hay errores en el formulario. Revisa la información.</div>
    @endif

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <div class="fila-campos">
            <div class="campo campo-completo">
                <label for="name">Nombre completo</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                @error('name')
                    <div class="error-campo">{{ $message }}</div>
                @enderror
            </div>

            <div class="campo campo-completo">
                <label for="email">Correo institucional</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                @error('email')
                    <div class="error-campo">{{ $message }}</div>
                @enderror
            </div>

            <div class="campo">
                <label for="password">Contraseña</label>
                <input id="password" type="password" name="password" required autocomplete="new-password">
                @error('password')
                    <div class="error-campo">{{ $message }}</div>
                @enderror
            </div>

            <div class="campo">
                <label for="password_confirmation">Confirmar contraseña</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                @error('password_confirmation')
                    <div class="error-campo">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <button type="submit" class="boton-secundario">Registrar cuenta</button>

        <p class="enlace-inferior">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}">Iniciar sesión</a>
        </p>
    </form>
</x-auth-shell>
