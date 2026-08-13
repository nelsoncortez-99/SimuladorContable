<div class="campo campo-cuenta">

    <label>Cuenta</label>

    <input
        type="text"
        id="buscar_{{ $prefijo }}"
        class="buscador"
        placeholder="Buscar cuenta por nombre o código..."
        autocomplete="off"
    >

    <input
        type="hidden"
        name="{{ $prefijo }}_cuenta"
        id="{{ $prefijo }}_cuenta"
        required
    >

    <div id="lista_{{ $prefijo }}" class="lista-cuentas">

        @foreach($cuentas as $cuenta)

            <div
                class="cuenta-opcion"
                data-id="{{ $cuenta->id }}"
                data-texto="{{ strtolower($cuenta->id . ' ' . $cuenta->cuenta) }}"
            >

                <span class="cuenta-id">
                    {{ $cuenta->id }}
                </span>

                <span class="cuenta-nombre">
                    - {{ $cuenta->cuenta }}
                </span>

            </div>

        @endforeach

    </div>

    <div
        id="seleccion_{{ $prefijo }}"
        class="cuenta-seleccionada"
    ></div>

</div>