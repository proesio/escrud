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
 * Renderiza la interfaz de la tabla.
 *
 * @param object datos
 * 
 * @return void
 */
function renderizarTabla(datos) {
  const elementoId = datos.propiedades.elementoId;
  const url = `${datos.urlBase}php/vistas/tabla-estructura.php`;

  const xhr = new XMLHttpRequest();
  xhr.open('POST', url, true);
  xhr.setRequestHeader('content-type', 'application/json; charset=UTF-8');
  xhr.send(JSON.stringify(datos));
  xhr.onreadystatechange = () => {
    if (xhr.readyState == 4) {
      document.getElementById(`escrud-tabla-estructura-${elementoId}`).innerHTML = xhr.responseText;
      document.getElementById(`escrud-cargador-inicial-${elementoId}`).classList.remove('escrud-activo');
      document.getElementById(`escrud-cargador-${elementoId}`).classList.remove('escrud-activo');
      document.getElementById(`escrud-contenedor-${elementoId}`).classList.add('escrud-activo');

      if (datos.busqueda && datos.busqueda.valor) {
        const busqueda = document.getElementById(`escrud-busqueda-${datos.busqueda.campo}-${elementoId}`);

        busqueda.value = datos.busqueda.valor;
        busqueda.focus();
      }
    }
  }
}

/**
 * Renderiza la interfaz de la paginación de la tabla.
 *
 * @param object datos
 * 
 * @return void
 */
function renderizarPaginador(datos) {
  const elementoId = datos.propiedades.elementoId;
  const url = `${datos.urlBase}php/vistas/tabla-paginador.php`;

  const xhr = new XMLHttpRequest();
  xhr.open('POST', url, true);
  xhr.setRequestHeader('content-type', 'application/json; charset=UTF-8');
  xhr.send(JSON.stringify(datos));
  xhr.onreadystatechange = () => {
    if (xhr.readyState == 4) {
      document.getElementById(`escrud-tabla-paginador-${elementoId}`).innerHTML = xhr.responseText;
    }
  }
}
