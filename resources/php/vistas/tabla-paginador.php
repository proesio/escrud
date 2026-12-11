<?php

/**
 * Este archivo es parte del proyecto Escrud.
 * 
 * PHP version 8.
 * 
 * @author    Juan Felipe Valencia Murillo  <juanfe0245@gmail.com>
 * @copyright 2020 - presente  Juan Felipe Valencia Murillo
 * @license   https://opensource.org/licenses/MIT  MIT License
 * @version   GIT:  5.0.0
 * @link      https://escrud.proes.io
 * @since     Fecha inicio de creación del proyecto  2020-05-31
 */

require_once dirname(__DIR__, 1) . '/funciones/tabla.php';

$peticion = file_get_contents('php://input');
$peticion = json_decode($peticion);
$peticion->textos = (array) $peticion->textos;
$elementoId = $peticion->propiedades->elementoId;
$encabezado = json_encode($peticion->encabezado);
$registros = json_encode($peticion->registros);
$propiedades = json_encode($peticion->propiedades);
$config = $peticion->config;
$textos = json_encode($peticion->textos);
$busqueda = json_encode($peticion->busqueda);

$paginadoTotal = $peticion->paginado->total ?? 0;

$ultimaPagina = (
    ($peticion->inicio + $peticion->cantidad) >= $paginadoTotal ? true : false
);

$cantidadPaginas = ($paginadoTotal ? $peticion->inicio + 1 : 0)
    . ' - '
    . ($ultimaPagina ? $paginadoTotal : $peticion->inicio + $peticion->cantidad)
    . ' ' . $peticion->textos['DE']
    . ' ' . $paginadoTotal;
?>

<span><?= $peticion->textos['MOSTRANDO'] . ' ' . $cantidadPaginas . ' ' . $peticion->textos['REGISTROS']; ?></span>

<div class="escrud-tabla-paginador-control">
    <button
        onclick='inicializarTabla({
            inicio: <?= $peticion->inicio - $peticion->cantidad; ?>,
            cantidad: <?= $peticion->cantidad; ?>,
            busqueda: <?= $busqueda; ?>,
            encabezado: <?= $encabezado; ?>,
            propiedades: <?= $propiedades; ?>,
            config: "<?= $config; ?>",
            textos: <?= $textos; ?>,
            urlBase: "<?= $peticion->urlBase; ?>"
        })'
        class="escrud-btn-icono"
        <?= $peticion->inicio < $peticion->cantidad ? 'disabled' : ''; ?>
        <?= $peticion->inicio < $peticion->cantidad ? 'style="cursor: default;"' : ''; ?>>
        <svg viewBox="0 0 24 24">
            <path d="M15 19l-7-7 7-7"></path>
        </svg>
    </button>
    <?php if (isset($peticion->paginado->paginado)) : ?>
        <select
            class="escrud-paginador-selector"
            onchange='inicializarTabla({
                inicio: 0,
                cantidad: this.value,
                busqueda: <?= $busqueda; ?>,
                encabezado: <?= $encabezado; ?>,
                propiedades: <?= $propiedades; ?>,
                config: "<?= $config; ?>",
                textos: <?= $textos; ?>,
                urlBase: "<?= $peticion->urlBase; ?>"
            })'>
            <option value="<?= $peticion->cantidad; ?>"><?= $peticion->cantidad; ?></option>
            <?php foreach ($peticion->paginado->paginado as $paginado) : ?>
                <option
                    value="<?= $paginado; ?>"
                    <?= $paginado == $peticion->cantidad ? 'disabled' : ''; ?>>
                    <?= $paginado; ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>
    <button
        onclick='inicializarTabla({
            inicio: <?= $peticion->inicio + $peticion->cantidad; ?>,
            cantidad: <?= $peticion->cantidad; ?>,
            busqueda: <?= $busqueda; ?>,
            encabezado: <?= $encabezado; ?>,
            propiedades: <?= $propiedades; ?>,
            config: "<?= $config; ?>",
            textos: <?= $textos; ?>,
            urlBase: "<?= $peticion->urlBase; ?>"
        })'
        class="escrud-btn-icono"
        <?= $ultimaPagina ? 'disabled' : ''; ?>
        <?= $ultimaPagina ? 'style="cursor: default;"' : ''; ?>>
        <svg viewBox="0 0 24 24">
            <path d="M9 5l7 7-7 7"></path>
        </svg>
    </button>
</div>
