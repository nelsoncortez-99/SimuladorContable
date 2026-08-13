<!DOCTYPE html>
<html lang="es">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulador Contable</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            color: #222;
        }

        .navbar {
            background: #1f2937;
            color: white;
            padding: 18px 40px;
            font-size: 22px;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
        }

        h1 { margin: 0 0 25px; }

        .enunciado {
            background: #eef2ff;
            border-left: 5px solid #2563eb;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            font-size: 18px;
            line-height: 1.5;
        }

        .seccion {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .seccion h2 { margin: 0 0 20px; }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .campo {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            margin-bottom: 8px;
        }

        select,
        .buscador {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            background: white;
        }

        select:focus,
        .buscador:focus {
            outline: none;
            border-color: #2563eb;
        }

        .campo-cuenta {
            position: relative;
        }

        .lista-cuentas {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            max-height: 220px;
            overflow-y: auto;
            background: white;
            border: 1px solid #ccc;
            border-radius: 6px;
            z-index: 1000;
            box-shadow: 0 4px 10px rgba(0,0,0,.12);
        }

        .cuenta-opcion {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }

        .cuenta-opcion:hover {
            background: #eef2ff;
        }

        .cuenta-opcion.seleccionada {
            background: #2563eb;
            color: white;
        }

        .cuenta-id {
            font-weight: bold;
        }

        .cuenta-seleccionada {
            display: none;
            margin-top: 10px;
            padding: 10px;
            border-radius: 6px;
            background: #ecfdf5;
            border: 1px solid #10b981;
            color: #065f46;
        }

        .sin-resultados {
            padding: 15px;
            text-align: center;
            color: #777;
        }

        .botones {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        button,
        .btn {
            border: 0;
            padding: 13px 25px;
            border-radius: 7px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-evaluar {
            background: #2563eb;
            color: white;
        }

        .btn-evaluar:hover {
            background: #1d4ed8;
        }

        .btn-nuevo {
            background: #6b7280;
            color: white;
        }

        .btn-nuevo:hover {
            background: #4b5563;
        }

        .sin-ejercicios {
            padding: 20px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 8px;
        }

        @media (max-width: 700px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .botones {
                flex-direction: column;
            }

            button,
            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        Simulador Contable
    </div>

    <div class="container">
        <div class="card">

            <h1>Ejercicio contable</h1>

            @if($ejercicio)

                <div class="enunciado">
                    <strong>Enunciado:</strong><br><br>
                    {{ $ejercicio->enunciado }}
                </div>

                <form method="POST" action="{{ route('ejercicios.evaluar') }}">
                    @csrf

                    <input type="hidden" name="ejercicio_id" value="{{ $ejercicio->id }}">

                    <div class="seccion">
                        <h2>Partida</h2>

                        <div class="grid">

                            <div class="campo">
                                <label>Grupo</label>

                                <select name="partida_grupo" required>
                                    <option value="">Seleccione...</option>
                                    <option value="Activo">Activo</option>
                                    <option value="Pasivo">Pasivo</option>
                                    <option value="Patrimonio">Patrimonio</option>
                                    <option value="Ingreso">Ingreso</option>
                                    <option value="Gasto">Gasto</option>
                                </select>
                            </div>

                            @include('ejercicios.cuenta-buscador', [
                                'prefijo' => 'partida',
                                'cuentas' => $cuentas
                            ])

                            <div class="campo">
                                <label>Variación</label>

                                <select name="partida_variacion" required>
                                    <option value="">Seleccione...</option>
                                    <option value="Aumenta">Aumenta</option>
                                    <option value="Disminuye">Disminuye</option>
                                </select>
                            </div>

                            <div class="campo">
                                <label>Movimiento</label>

                                <select name="partida_movimiento" required>
                                    <option value="">Seleccione...</option>
                                    <option value="Cargo">Cargo</option>
                                    <option value="Abono">Abono</option>
                                </select>
                            </div>

                        </div>
                    </div>


                    <div class="seccion">
                        <h2>Contrapartida</h2>

                        <div class="grid">

                            <div class="campo">
                                <label>Grupo</label>

                                <select name="contrapartida_grupo" required>
                                    <option value="">Seleccione...</option>
                                    <option value="Activo">Activo</option>
                                    <option value="Pasivo">Pasivo</option>
                                    <option value="Patrimonio">Patrimonio</option>
                                    <option value="Ingreso">Ingreso</option>
                                    <option value="Gasto">Gasto</option>
                                </select>
                            </div>

                            @include('ejercicios.cuenta-buscador', [
                                'prefijo' => 'contrapartida',
                                'cuentas' => $cuentas
                            ])

                            <div class="campo">
                                <label>Variación</label>

                                <select name="contrapartida_variacion" required>
                                    <option value="">Seleccione...</option>
                                    <option value="Aumenta">Aumenta</option>
                                    <option value="Disminuye">Disminuye</option>
                                </select>
                            </div>

                            <div class="campo">
                                <label>Movimiento</label>

                                <select name="contrapartida_movimiento" required>
                                    <option value="">Seleccione...</option>
                                    <option value="Cargo">Cargo</option>
                                    <option value="Abono">Abono</option>
                                </select>
                            </div>

                        </div>
                    </div>


                    <div class="botones">
                        <button type="submit" class="btn-evaluar">
                            Evaluar
                        </button>

                        <a href="{{ route('ejercicios.index') }}" class="btn btn-nuevo">
                            Nuevo ejercicio
                        </a>
                    </div>

                </form>

            @else

                <div class="sin-ejercicios">
                    No hay ejercicios registrados.
                </div>

            @endif

        </div>
    </div>


</body>
</html>
