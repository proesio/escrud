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
 * Abre un modal para la creación de un registro.
 *
 * @param object datos
 * 
 * @return void
 */
function abrirModalCrear(datos) {
  const elementoId = datos.propiedades.elementoId;
  const url = `${datos.urlBase}php/vistas/modal-crear.php`;

  document.getElementById(`escrud-cargador-${elementoId}`).classList.add('escrud-activo');

  abrirModal(datos, url, elementoId);
}

/**
 * Abre un modal para la edición de un registro.
 *
 * @param object datos
 * 
 * @return void
 */
async function abrirModalEditar(datos) {
  const elementoId = datos.propiedades.elementoId;
  const url = `${datos.urlBase}php/vistas/modal-editar.php`;

  document.getElementById(`escrud-cargador-${elementoId}`).classList.add('escrud-activo');

  const respuesta = await obtenerRegistro(datos);
  datos.registro = respuesta.datos;

  abrirModal(datos, url, elementoId);
}

/**
 * Abre un modal para la eliminación de un registro.
 *
 * @param object datos
 * 
 * @return void
 */
function abrirModalEliminar(datos) {
  const elementoId = datos.propiedades.elementoId;
  const url = `${datos.urlBase}php/vistas/modal-eliminar.php`;

  document.getElementById(`escrud-cargador-${elementoId}`).classList.add('escrud-activo');

  if (datos.masivo) {
    let i = 0;

    datos.valorLlavesPrimarias = [];

    registrosTabla.forEach((elemento) => {
      const check = document.getElementById(
        `escrud-check-${elementoId}${elemento[datos.propiedades.llavePrimaria]}`
      );

      if (check.checked) {
        datos.valorLlavesPrimarias[i] = isNaN(elemento[datos.propiedades.llavePrimaria])
          ? elemento[datos.propiedades.llavePrimaria] : Number(elemento[datos.propiedades.llavePrimaria]);
        i++;
      }
    });
  }

  abrirModal(datos, url, elementoId);
}

/**
 * Abre un modal.
 *
 * @param object datos
 * @param string url
 * @param string elementoId
 * 
 * @return void
 */
function abrirModal(datos, url, elementoId) {
  const xhr = new XMLHttpRequest();
  xhr.open('POST', url, true);
  xhr.setRequestHeader('content-type', 'application/json; charset=UTF-8');
  xhr.send(JSON.stringify(datos));
  xhr.onreadystatechange = () => {
    if (xhr.readyState == 4) {
      const modal = document.getElementById(
        `escrud-modal-${elementoId}`
      );

      modal.innerHTML = xhr.responseText;

      modal.classList.add('escrud-activo');

      document.getElementById(`escrud-cargador-${elementoId}`).classList.remove('escrud-activo');
    }
  }
}

/**
 * Cierra un modal.
 *
 * @param string elementoId
 * 
 * @return void
 */
function cerrarModal(elementoId) {
  const modal = document.getElementById(`escrud-modal-${elementoId}`);

  if (modal) {
    modal.classList.remove('escrud-activo');
  }
}
