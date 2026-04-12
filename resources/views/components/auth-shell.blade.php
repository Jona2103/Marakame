@props([
    'title' => config('app.name', 'Instituto Marakame'),
    'cardMaxWidth' => '28rem',
])

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --vino: #580016;
            --vino-medio: #7a1428;
            --vino-claro: #a63646;
            --oro: #c9a96e;
            --oro-oscuro: #795f2b;
            --superficie: #fcf9f4;
            --superficie-baja: #f6f3ee;
            --texto: #1c1c19;
            --texto-suave: #574142;
            --borde: #ddbfc0;
            --error: #b42318;
            --exito: #027a48;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            color: var(--texto);
            background: var(--superficie);
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            grid-template-columns: 42% 58%;
            overflow: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .panel-izquierdo {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            grid-template-rows: auto 1fr auto;
            padding: clamp(1.25rem, 3vw, 2.5rem);
            background: linear-gradient(180deg, rgba(252, 249, 244, 0.98), rgba(246, 243, 238, 0.96));
            position: relative;
            z-index: 2;
        }

        .marca-superior {
            display: flex;
            justify-content: center;
            padding-top: clamp(0.5rem, 1.5vh, 1rem);
        }

        .escudo-marca-superior {
            width: clamp(10rem, 18vw, 17rem);
            height: auto;
            object-fit: contain;
            display: block;

        }

        .contenido-panel {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: clamp(3rem, 7vh, 4rem) 0 clamp(1rem, 3vh, 2rem);
        }

        .tarjeta-cristal {
            --ancho-maximo-tarjeta: {{ $cardMaxWidth }};
            width: min(100%, var(--ancho-maximo-tarjeta));
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 0.0625rem solid rgba(255, 255, 255, 0.4);
            border-radius: clamp(1rem, 2vw, 1.5rem);
            padding: clamp(1.5rem, 3vw, 2.5rem);
            box-shadow: 0 25px 50px -12px rgba(28, 28, 25, 0.12);
            animation: tarjeta-entrada 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes tarjeta-entrada {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-tarjeta {
            width: min(72%, 16rem);
            max-height: 18vh;
            height: auto;
            object-fit: contain;
            margin: 0 auto 1rem;
            display: block;
        }

        .titulo-tarjeta {
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: clamp(1.7rem, 3vw, 2.4rem);
            color: var(--vino);
            line-height: 1.1;
            text-align: center;
            margin-bottom: 0.45rem;
        }

        .subtitulo-tarjeta {
            text-align: center;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: var(--oro-oscuro);
            margin-bottom: 1.75rem;
        }

        .encabezado-formulario {
            margin-bottom: 1.25rem;
            text-align: center;
        }

        .encabezado-formulario .titulo-formulario {
            margin: 0;
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: clamp(1.5rem, 2.5vw, 2rem);
            color: var(--vino);
            line-height: 1.15;
        }

        .encabezado-formulario .descripcion-formulario {
            margin: 0.6rem 0 0;
            color: var(--texto-suave);
            line-height: 1.55;
            font-size: 0.95rem;
        }

        .acciones {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            width: 100%;
        }

        .fila-campos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .campo {
            margin-bottom: 0.85rem;
        }

        .campo-completo {
            grid-column: 1 / -1;
        }

        .campo label,
        .recordarme {
            display: block;
            margin-bottom: 0.4rem;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--texto);
        }

        .campo input {
            width: 100%;
            border: 1px solid rgba(221, 191, 192, 0.7);
            border-radius: 0.85rem;
            padding: 0.8rem 0.95rem;
            font-size: 0.95rem;
            outline: none;
            background: #fff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .campo input:focus {
            border-color: var(--vino);
            box-shadow: 0 0 0 3px rgba(88, 0, 22, 0.12);
        }

        .fila-opciones {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            margin: 0.25rem 0 1.25rem;
        }

        .recordarme {
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            color: var(--texto-suave);
        }

        .recordarme input {
            accent-color: var(--vino);
        }

        .alerta {
            border-radius: 0.85rem;
            padding: 0.75rem 0.9rem;
            font-size: 0.92rem;
            margin-bottom: 0.9rem;
            border: 1px solid transparent;
        }

        .alerta-error {
            border-color: #f1c2c8;
            background: #fff3f5;
            color: #8d1f2d;
        }

        .alerta-exito {
            border-color: #b8e0c7;
            background: #edf8f1;
            color: #1f6a3a;
        }

        .error-campo {
            margin-top: 0.35rem;
            font-size: 0.82rem;
            color: var(--error);
        }

        .boton,
        .boton-secundario,
        .boton-contorno {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            border-radius: 0.875rem;
            padding: 0.95rem 1.35rem;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .boton,
        .boton-secundario {
            color: #fff;
            background: var(--vino);
            border: none;
            box-shadow: 0 4px 16px rgba(88, 0, 22, 0.25);
        }

        .boton:hover,
        .boton-secundario:hover {
            background: var(--vino-medio);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(88, 0, 22, 0.3);
        }

        .boton-contorno {
            color: var(--vino);
            background: transparent;
            border: 0.125rem solid rgba(221, 191, 192, 0.6);
        }

        .boton-contorno:hover {
            background: var(--superficie-baja);
            border-color: var(--borde);
        }

        .enlace-texto,
        .enlace-inferior a {
            color: var(--vino);
            text-decoration: none;
            font-weight: 700;
        }

        .enlace-texto:hover,
        .enlace-inferior a:hover,

        .enlace-inferior {
            margin-top: 1rem;
            text-align: center;
            color: var(--texto-suave);
            font-size: 0.92rem;
        }

        .panel-derecho {
            position: relative;
            overflow: hidden;
        }

        .panel-derecho img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(0.2);
        }

        .panel-derecho::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(88, 0, 22, 0.38);
            mix-blend-mode: multiply;
            z-index: 1;
        }

        .panel-derecho::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, rgba(252, 249, 244, 0.95) 0%, transparent 28%);
            z-index: 2;
        }

        .etiqueta-panel-derecho {
            position: absolute;
            bottom: clamp(1.5rem, 5vh, 3rem);
            right: clamp(1.5rem, 4vw, 3rem);
            z-index: 3;
            text-align: right;
        }

        .etiqueta-panel-derecho span {
            display: block;
            font-size: 0.72rem;
            font-weight: 500;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.45);
        }

        .etiqueta-panel-derecho div {
            width: clamp(3rem, 8vw, 5rem);
            height: 0.125rem;
            background: rgba(255, 255, 255, 0.25);
            margin-top: 0.875rem;
            margin-left: auto;
        }

        @media (max-width: 64rem) {
            body {
                grid-template-columns: 1fr;
                overflow-y: auto;
            }

            .panel-izquierdo {
                min-height: 100vh;
                min-height: 100dvh;
            }

            .panel-derecho {
                display: none;
            }

        }

        @media (max-width: 40rem) {
            .fila-campos {
                grid-template-columns: 1fr;
            }

            .fila-opciones {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 30rem) {
            .panel-izquierdo {
                padding-inline: 1rem;
            }

            .escudo-marca-superior {
                width: 4.5rem;
            }
        }
    </style>
</head>

<body>
    <section class="panel-izquierdo">
        <div class="marca-superior">
            <img class="escudo-marca-superior" src="{{ asset('images/login/escudo_sinfondo.png') }}"
                alt="Instituto Marakame">
        </div>

        <main class="contenido-panel" role="main">
            <div class="tarjeta-cristal">
                {{ $slot }}
            </div>
        </main>
    </section>

    <aside class="panel-derecho" aria-hidden="true">
        <img src="{{ asset('images/login/frente.jpeg') }}" alt="Instituto Marakame"
            onerror="this.style.display='none'; this.parentElement.style.background='linear-gradient(135deg, #501018 0%, #7a1428 40%, #a63646 100%)';">

        <div class="etiqueta-panel-derecho">
            <span>Excelencia Clínica</span>
            <div></div>
        </div>
    </aside>
</body>

</html>
