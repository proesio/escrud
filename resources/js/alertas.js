/**
 * Este archivo es parte del proyecto Escrud.
 * 
 * @author    Juan Felipe Valencia Murillo  <juanfe0245@gmail.com>
 * @copyright 2020 - presente  Juan Felipe Valencia Murillo
 * @license   https://opensource.org/licenses/MIT  MIT License
 * @version   GIT:  5.0.0
 * @link      https://escrud.proes.io
 * @since     Fecha inicio de creación del proyecto  2020-05-31
 */

/**
 * Muestra una alerta según la configuración suministrada.
 *
 * @param object datos
 * 
 * @return void
 */
function alerta(datos) {
  datos = validarDatos(datos);

  const alerta = document.getElementById(
    `escrud-alerta-${datos.elementoId}`
  );

  const iconos = {
    exito: `<svg viewBox="0 0 24 24">
      <path d="M20 6L9 17l-5-5" />
    </svg>`,

    info: `<svg viewBox="0 0 24 24">
      <circle cx="12" cy="12" r="9" />
      <path d="M12 11v5M12 8h.01" />
    </svg>`,

    adv: `<svg viewBox="0 0 24 24">
      <path d="M12 3L2.5 20h19L12 3z" />
      <path d="M12 9v4M12 16h.01" />
    </svg>`,

    error: `<svg viewBox="0 0 24 24">
      <circle cx="12" cy="12" r="9" />
      <path d="M15 9l-6 6M9 9l6 6" />
    </svg>`
  };

  const icono = iconos[datos.tipo] || iconos.info;

  alerta.style.display = 'flex';

  alerta.innerHTML = `
    <div class="escrud-alerta escrud-alerta-${datos.tipo}">
      <div class="escrud-icono">
        ${icono}
      </div>

      <div class="escrud-contenido">
        ${datos.texto}
      </div>

      <button
        type="button"
        class="escrud-cerrar-alerta"
        onclick="cerrarAlerta(${datos.elementoId})"
        aria-label="Cerrar alerta"
      >&times;</button>
    </div>
  `;

  setTimeout(() => {
    cerrarAlerta(datos.elementoId);
  }, datos.tiempo);
}

/**
 * Valida los datos de la configuración para la alerta.
 *
 * @param object datos
 * 
 * @return object
 */
function validarDatos(datos) {
  datos.texto = datos.texto ? datos.texto : '';
  datos.tipo = datos.tipo ? datos.tipo : 'info';
  datos.tiempo = datos.tiempo ? datos.tiempo : 5000;

  return datos;
}

/**
 * Cierra una alerta.
 *
 * @param number elementoId
 * 
 * @return void
 */
function cerrarAlerta(elementoId) {
  const alerta = document.getElementById(`escrud-alerta-${elementoId}`);

  if (alerta) {
    alerta.style.display = 'none';
  }
}
