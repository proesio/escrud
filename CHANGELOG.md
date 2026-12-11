# Registro de cambios

Todos los cambios notables en este proyecto se documentarán en este archivo.

## [v5.0.0](https://github.com/proesio/escrud/compare/v4.0.0...v5.0.0) - 2026-12-10

- Implementación de soporte para `PHP` 8.3 o superior.
- Implementación de soporte para `proesio/pipe` 8 o superior.
- Implementación de nueva interfaz visual.
- Implementación de método `marcadores` para establecer `placeholder` en los campos de formularios de creación y edición.
- Implementación de método `porPagina` para definición de registros por página.
- Implementación de organización de columnas dinámicamente por medio del método `alias`.
- Implementación de ordenamiento por posición ordinal en el método `_obtenerCamposTabla` de la clase `Escrud\Renderizador`.
- Actualización de instalación de herramienta como dependencia de tipo `library` en `composer.json` en lugar de `project`.
- Actualización de espacio de nombre `Escrud\Clases` por `Escrud`.
- Actualización de excepción `Escrud\Clases\Excepciones\Escrud` por `Escrud\Excepciones\EscrudExcepcion`.
- Actualización de excepción `Exception` por `Escrud\Excepciones\EscrudExcepcion` en el método `inicializar` de la clase `Escrud\Configuracion`.
- Actualización de nombre de clase `Escrud\HTML` por `Escrud\Renderizador`.

## [v4.0.0](https://github.com/proesio/escrud/compare/v3.0.0...v4.0.0) - 2025-12-25

- Implementación de soporte para `PHP` 8.2 o superior.
- Implementación de soporte para `proesio/pipe` 7 o superior.
- Implementación de migraciones en el entorno de pruebas.
- Implementación de archivo CHANGELOG.md.

## [v3.0.0](https://github.com/proesio/escrud/compare/v2.6.7...v3.0.0) - 2025-07-27

- Implementación de soporte para `PHP` 8.1 o superior.
- Implementación de soporte para `proesio/pipe` 6 o superior.
- Implementación de propiedad `BD_DATOS_DSN` en el método `inicializar` de la clase `Escrud\Configuracion`.

## [v2.6.7](https://github.com/proesio/escrud/compare/v2.6.0...v2.6.7) - 2024-03-25

- Implementación de encriptado de configuración.
- Implementación de prefijo escrud en los id de los elementos para evitar sobre escritura de id de terceros.
- Implementación de encabezado `Content-Type: application/json; charset=utf-8;` en el método `_respuesta` de la clase `Escrud\Peticion`.
- Actualización de propiedad `minimum-stability` con valor de dev a stable en el archivo `composer.json`.
- Actualización de variables con nombre atributo por nombre propiedad.
- Solución de error al momento de obtener protocolo https en la función `Escrud\Funciones\urlBase`.
- Solución de error al momento de obtener el paginado en una tabla con muchos registros.

## [v2.6.0](https://github.com/proesio/escrud/compare/v2.0.0...v2.6.0) - 2023-07-03

- Implementación de método `mutadores`.
- Implementación de método `accesores`.
- Implementación visual de la barra de carga al momento de abrir el modal para creación, edición y/o eliminación.
- Implementación visual de número de registros a eliminar en el modal de eliminación.
- Implementación visual de texto que indica la ausencia de registros en la tabla de la base de datos.
- Implementación visual de actualización general de interfaz gráfica.
- Implementación de prefijo escrud en las clases css para evitar sobre escritura de clases de terceros.
- Implementación de soporte para -webkit, -moz y -o en las clases css.
- Implementación de archivo `.gitattributes`.

## [v2.0.0](https://github.com/proesio/escrud/compare/v1.2.1...v2.0.0) - 2022-02-09

- Implementación de método `conexion`.
- Implementación de método `buscables`.
- Implementación de método `noBuscables`.
- Implementación de método `acciones`.
- Implementación de método `titulo`.
- Implementación de `COMANDO_INICIAL` y `OPCIONES` en el método `inicializar` de la clase `Configuracion`.
- Implementación de archivo `entorno.prod.php` en el directorio de entorno.
- Implementación de soporte para `proesio/pipe` 5.x.
- Implementación de excepciones por medio de la clase `Escrud` y `Exception`.
- Implementación general de mejora de rendimiento.
- Implementación de selección múltiple de registros para su eliminación.
- Implementación de directorio de pruebas.
- Eliminación de constante `BD_CODIFICACION` en el método `inicializar` de la clase `Configuracion`.

## [v1.2.1](https://github.com/proesio/escrud/compare/v1.2.0...v1.2.1) - 2020-09-15

- Solución de error al momento de renderizar el nombre de los campos en el modal de creación y edición cuando se utiliza el método `visibles()` y/o `ocultos()`.

## [v1.2.0](https://github.com/proesio/escrud/compare/v1.1.0...v1.2.0) - 2020-09-10

- Implementación de método `ordenarPor()` en la clase `HTML`.

## [v1.1.0](https://github.com/proesio/escrud/compare/v1.0.0...v1.1.0) - 2020-08-27

- Implementación de nombre de campos personalizados en los modales de crear y editar.

## [v1.0.0](https://github.com/proesio/escrud/commit/ce03a7f75d7666a90febb0ffee5a14b3efee3e60) - 2020-08-25

- Lanzamiento de la herramienta Escrud la cual permite crear, consultar, editar y eliminar registros de una tabla en la base de datos por medio de métodos escritos en español implementando una sola línea de código.