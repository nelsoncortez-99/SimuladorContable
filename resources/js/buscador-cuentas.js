function configurarBuscador(prefijo) {
    const input = document.getElementById(`buscar_${prefijo}`);
    const lista = document.getElementById(`lista_${prefijo}`);
    const hidden = document.getElementById(`${prefijo}_cuenta`);
    const seleccion = document.getElementById(`seleccion_${prefijo}`);
    const cuentas = lista.querySelectorAll('.cuenta-opcion');

    input.addEventListener('focus', () => {
        lista.style.display = 'block';
    });

    input.addEventListener('input', () => {
        const texto = input.value.toLowerCase().trim();
        let encontrados = 0;

        cuentas.forEach(cuenta => {
            const mostrar = !texto || cuenta.dataset.texto.includes(texto);

            cuenta.style.display = mostrar ? 'block' : 'none';

            if (mostrar) encontrados++;
        });

        let mensaje = lista.querySelector('.sin-resultados');

        if (!encontrados) {
            if (!mensaje) {
                mensaje = document.createElement('div');
                mensaje.className = 'sin-resultados';
                mensaje.textContent = 'No se encontraron cuentas.';
                lista.appendChild(mensaje);
            }
        } else if (mensaje) {
            mensaje.remove();
        }

        lista.style.display = 'block';
    });

    cuentas.forEach(cuenta => {
        cuenta.addEventListener('click', () => {
            const nombre = cuenta.querySelector('.cuenta-nombre').textContent.trim();

            cuentas.forEach(c => c.classList.remove('seleccionada'));
            cuenta.classList.add('seleccionada');

            hidden.value = cuenta.dataset.id;
            input.value = `${cuenta.dataset.id} ${nombre}`;

            seleccion.style.display = 'block';
            seleccion.innerHTML =
                `<strong>Cuenta seleccionada:</strong> ${cuenta.dataset.id} ${nombre}`;

            lista.style.display = 'none';
        });
    });
}

configurarBuscador('partida');
configurarBuscador('contrapartida');

document.addEventListener('click', e => {
    document.querySelectorAll('.campo-cuenta').forEach(campo => {
        if (!campo.contains(e.target)) {
            campo.querySelector('.lista-cuentas').style.display = 'none';
        }
    });
});
