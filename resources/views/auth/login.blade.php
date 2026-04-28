@php
    $isRegisterMode = ($initialMode ?? 'login') === 'register';
@endphp

<x-auth-shell title="Acceso | {{ config('app.name', 'Instituto Marakame') }}" card-max-width="34rem">
    <img class="logo-tarjeta" src="{{ asset('images/logos/logo_marakame.png') }}" alt="Instituto Marakame"
         onerror="this.style.display='none'">

    <div class="encabezado-formulario">
        <h1 class="titulo-formulario" id="auth-title">{{ $isRegisterMode ? 'Crear cuenta' : 'Iniciar sesión' }}</h1>
        <p class="descripcion-formulario" id="auth-description">
            {{ $isRegisterMode
                ? 'Registra un nuevo usuario para operar en la plataforma clínica del Instituto Marakame.'
                : 'Ingresa con tu cuenta institucional para acceder al sistema.' }}
        </p>
    </div>

    @if (session('status'))
        <div class="alerta alerta-exito">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alerta alerta-error">
            {{ $isRegisterMode ? 'Hay errores en el formulario. Revisa la información.' : 'Verifica tus credenciales e intenta nuevamente.' }}
        </div>
    @endif

    <div id="login-panel" style="display: {{ $isRegisterMode ? 'none' : 'block' }};">
        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            <div class="campo">
                <label for="login_email">Correo institucional</label>
                <input id="login_email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                @error('email')
                    <div class="error-campo">{{ $message }}</div>
                @enderror
            </div>

            <div class="campo">
                <label for="login_password">Contraseña</label>
                <input id="login_password" type="password" name="password" required autocomplete="current-password">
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
                    <a class="enlace-texto" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                @endif
            </div>

            <button type="submit" class="boton-secundario">Entrar al sistema</button>
        </form>

        @if (Route::has('register'))
            <p class="enlace-inferior">
                ¿No tienes cuenta?
                <a href="{{ route('register') }}" id="open-register">Crear cuenta</a>
            </p>
        @endif
    </div>

    <div id="register-panel" style="display: {{ $isRegisterMode ? 'block' : 'none' }};">
        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <div class="fila-campos">
                <div class="campo campo-completo">
                    <label for="register_name">Nombre completo</label>
                    <input id="register_name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
                    @error('name')
                        <div class="error-campo">{{ $message }}</div>
                    @enderror
                </div>

                <div class="campo campo-completo">
                    <label for="register_email">Correo institucional</label>
                    <input id="register_email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                    @error('email')
                        <div class="error-campo">{{ $message }}</div>
                    @enderror
                </div>

                <div class="campo">
                    <label for="register_password">Contraseña</label>
                    <input id="register_password" type="password" name="password" required autocomplete="new-password">
                    @error('password')
                        <div class="error-campo">{{ $message }}</div>
                    @enderror
                </div>

                <div class="campo">
                    <label for="register_password_confirmation">Confirmar contraseña</label>
                    <input id="register_password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                    @error('password_confirmation')
                        <div class="error-campo">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="boton-secundario">Registrar cuenta</button>
        </form>

        <p class="enlace-inferior">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" id="open-login">Iniciar sesión</a>
        </p>
    </div>

    <script>
        (function() {
            const loginPanel = document.getElementById('login-panel');
            const registerPanel = document.getElementById('register-panel');
            const authTitle = document.getElementById('auth-title');
            const authDescription = document.getElementById('auth-description');
            const openRegister = document.getElementById('open-register');
            const openLogin = document.getElementById('open-login');

            if (!loginPanel || !registerPanel || !authTitle || !authDescription) {
                return;
            }

            const setMode = (mode) => {
                const isRegister = mode === 'register';
                loginPanel.style.display = isRegister ? 'none' : 'block';
                registerPanel.style.display = isRegister ? 'block' : 'none';
                authTitle.textContent = isRegister ? 'Crear cuenta' : 'Iniciar sesión';
                authDescription.textContent = isRegister
                    ? 'Registra un nuevo usuario para operar en la plataforma clínica del Instituto Marakame.'
                    : 'Ingresa con tu cuenta institucional para acceder al sistema.';
            };

            if (openRegister) {
                openRegister.addEventListener('click', function(event) {
                    event.preventDefault();
                    setMode('register');
                    window.history.replaceState({}, '', '{{ route('login') }}?mode=register');
                });
            }

            if (openLogin) {
                openLogin.addEventListener('click', function(event) {
                    event.preventDefault();
                    setMode('login');
                    window.history.replaceState({}, '', '{{ route('login') }}');
                });
            }
        })();
    </script>
</x-auth-shell>
