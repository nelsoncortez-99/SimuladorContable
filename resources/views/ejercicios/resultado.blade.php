<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Resultado</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .navbar {
            background: #1f2937;
            color: white;
            padding: 18px 40px;
            font-size: 22px;
            font-weight: bold;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
        }

        .resultado {
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            font-size: 20px;
            font-weight: bold;
        }

        .correcto {
            background: #dcfce7;
            color: #166534;
        }

        .incorrecto {
            background: #fee2e2;
            color: #991b1b;
        }

        .respuesta {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        .ok {
            color: #16a34a;
        }

        .error {
            color: #dc2626;
        }

        .boton {
            display: inline-block;
            margin-top: 25px;
            padding: 13px 25px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }
    </style>
</head>

<body>

<div class="navbar">
    Simulador Contable
</div>

<div class="container">

    <div class="card">

        <h1>Resultado</h1>

        @if($correctas === 8)

            <div class="resultado correcto">
                ¡Excelente! Todas tus respuestas son correctas.
            </div>

        @else

            <div class="resultado incorrecto">
                Obtuviste {{ $correctas }} de 8 respuestas correctas.
            </div>

        @endif


        <h2>Detalle</h2>

        @foreach($respuestas as $campo => $correcta)

            <div class="respuesta">

                @if($correcta)

                    <span class="ok">
                        ✓ {{ ucwords(str_replace('_', ' ', $campo)) }}
                    </span>

                @else

                    <span class="error">
                        ✗ {{ ucwords(str_replace('_', ' ', $campo)) }}
                    </span>

                @endif

            </div>

        @endforeach


        <a href="{{ route('ejercicios.index') }}" class="boton">
            Nuevo ejercicio
        </a>

    </div>

</div>

</body>
</html>