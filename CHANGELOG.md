# Registro de cambios

Todos los cambios notables en este proyecto se documentarán en este archivo.

## [v4.0.0](https://github.com/proesio/escrud/compare/v3.0.0...v4.0.0) - 2025-12-25

- Implementación de soporte para <code>PHP</code> 8.2 o superior.
- Implementación de soporte para <code>proesio/pipe</code> 7 o superior.
- Implementación de migraciones en el entorno de pruebas.
- Implementación de archivo CHANGELOG.md.

## [v3.0.0](https://github.com/proesio/escrud/compare/v2.6.7...v3.0.0) - 2025-07-27

- Implementación de soporte para <code>PHP</code> 8.1 o superior.
- Implementación de soporte para <code>proesio/pipe</code> 6 o superior.
- Implementación de propiedad <code>BD_DATOS_DSN</code> en el método <code>inicializar</code> de la clase <code>Escrud\Clases\Configuracion</code>.

## [v2.6.7](https://github.com/proesio/escrud/compare/v2.6.0...v2.6.7) - 2024-03-25

- Implementación de encriptado de configuración.
- Implementación de prefijo escrud en los id de los elementos para evitar sobre escritura de id de terceros.
- Implementación de encabezado <code>Content-Type: application/json; charset=utf-8;</code> en el método <code>_respuesta</code> de la clase <code>Escrud\Clases\Peticion</code>.
- Actualización de propiedad <code>minimum-stability</code> con valor de dev a stable en el archivo <code>composer.json</code>.
- Actualización de variables con nombre atributo por nombre propiedad.
- Solución de error al momento de obtener protocolo https en la función <code>Escrud\Funciones\urlBase</code>.
- Solución de error al momento de obtener el paginado en una tabla con muchos registros.

## [v2.6.0](https://github.com/proesio/escrud/compare/v2.0.0...v2.6.0) - 2023-07-03

- Implementación de método <code>mutadores</code>.
- Implementación de método <code>accesores</code>.
- Implementación visual de la barra de carga al momento de abrir el modal para creación, edición y/o eliminación.
- Implementación visual de número de registros a eliminar en el modal de eliminación.
- Implementación visual de texto que indica la ausencia de registros en la tabla de la base de datos.
- Implementación visual de actualización general de interfaz gráfica.
- Implementación de prefijo escrud en las clases css para evitar sobre escritura de clases de terceros.
- Implementación de soporte para -webkit, -moz y -o en las clases css.
- Implementación de archivo <code>.gitattributes</code>.

## [v2.0.0](https://github.com/proesio/escrud/compare/v1.2.1...v2.0.0) - 2022-02-09

- Implementación de método <code>conexion</code>.
- Implementación de método <code>buscables</code>.
- Implementación de método <code>noBuscables</code>.
- Implementación de método <code>acciones</code>.
- Implementación de método <code>titulo</code>.
- Implementación de <code>COMANDO_INICIAL</code> y <code>OPCIONES</code> en el método <code>inicializar</code> de la clase <code>Configuracion</code>.
- Implementación de archivo <code>entorno.prod.php</code> en el directorio de entorno.
- Implementación de soporte para <code>proesio/pipe</code> 5.x.
- Implementación de excepciones por medio de la clase <code>Escrud</code> y <code>Exception</code>.
- Implementación general de mejora de rendimiento.
- Implementación de selección múltiple de registros para su eliminación.
- Implementación de directorio de pruebas.
- Eliminación de constante <code>BD_CODIFICACION</code> en el método <code>inicializar</code> de la clase <code>Configuracion</code>.

## [v1.2.1](https://github.com/proesio/escrud/compare/v1.2.0...v1.2.1) - 2020-09-15

- Solución de error al momento de renderizar el nombre de los campos en el modal de creación y edición cuando se utiliza el método <code>visibles()</code> y/o <code>ocultos()</code>.

## [v1.2.0](https://github.com/proesio/escrud/compare/v1.1.0...v1.2.0) - 2020-09-10

- Implementación de método <code>ordenarPor()</code> en la clase <code>HTML</code>.

## [v1.1.0](https://github.com/proesio/escrud/compare/v1.0.0...v1.1.0) - 2020-08-27

- Implementación de nombre de campos personalizados en los modales de crear y editar.

## [v1.0.0](https://github.com/proesio/escrud/commit/ce03a7f75d7666a90febb0ffee5a14b3efee3e60) - 2020-08-25

- Lanzamiento de la herramienta Escrud la cual permite crear, consultar, editar y eliminar registros de una tabla en la base de datos por medio de métodos escritos en español implementando una sola línea de código.