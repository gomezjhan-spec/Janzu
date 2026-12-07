# Verificación técnica final · JANZU

**Fecha:** 7 de diciembre de 2026  
**Proyecto:** JANZU Headwear Collection  
**Entorno:** copia de trabajo, MySQL 8.0.30 desechable en el puerto 33307 y PHP 8.3.31 en el puerto 8088. Las sesiones PHP se guardaron en una carpeta temporal dentro del área de trabajo.  
**Datos:** cuenta `@example.invalid`, dirección y pedido ficticios. No se usó ni modificó la base activa de Laragon.

## Resultados nuevos

| Verificación | Resultado observado | Evidencia |
|---|---|---|
| Acceso administrativo | Inicio con la cuenta de QA y apertura del panel: HTTP 200. | Registro de integración del 7 de diciembre. |
| Tarjeta Morada Street | La búsqueda devuelve la tarjeta del producto 6, con foto y precio de $51.000. | `evidencia/2026-12-07/catalogo-tarjeta-morada-street.png`. |
| Añadir a la bolsa | El envío del formulario de la tarjeta devuelve 1 unidad y subtotal de $51.000. | `evidencia/2026-12-07/integracion-pedido-2026-12-07.json`. |
| Retirar de la bolsa | El botón dedicado está presente; su solicitud `quitar=6` devuelve 0 unidades y subtotal $0. La página muestra el estado vacío. | Registro JSON anterior. El POST equivalente fue probado; no se registró un clic físico en navegador. |
| Crear y consultar pedido | El pedido ficticio queda en `pedidos` y `pedido_items`, el inventario del producto 6 pasa de 20 a 19 y el historial de cuenta muestra el pedido y la dirección de prueba. | Registro JSON anterior y comprobación SQL en la base desechable. |
| Validación vacía de registro | En Edge se disparan mensajes para los tres campos obligatorios; cada uno presenta un mensaje, `aria-invalid="true"` y un elemento `role="alert"`. | `evidencia/2026-12-07/validacion-registro-campos-vacios.png` y `validacion-registro-2026-12-07.json`. |
| Actualización de CSS | En dos solicitudes de la misma sesión, `style.css?v=` pasó de `1796617597` a `1796617612` al avanzar temporalmente la fecha de archivo. El contenido no cambió y la fecha original se restauró. | `evidencia/2026-12-07/cache-busting-2026-12-07.json`. |

La evidencia de bolsa y pedido se obtuvo mediante los formularios y endpoints HTTP del proyecto, con cookie de sesión, token CSRF y la misma cuenta ficticia. El código de formulario y la respuesta del servidor se verificaron; el informe distingue esos resultados de un clic observado en navegador.

## Resultados conservados del 6 de diciembre

Se mantienen los resultados anteriores: 40 comprobaciones de humo; 20 archivos PHP sin errores de sintaxis; JavaScript válido; 80/80 comprobaciones de integración en MySQL aislado; 29 destinos internos sin respuestas inesperadas; matriz Edge con cinco páginas en tres tamaños, sin desbordamiento horizontal en las 15 vistas; y tres páginas con cero errores y advertencias en W3C Nu. Están detallados en [`Verificacion_Tecnica_2026-12-06.md`](Verificacion_Tecnica_2026-12-06.md) y [`evidencia/2026-12-06/`](evidencia/2026-12-06/).

## Alcance que sigue sujeto a validación humana

- No se realizó una prueba de usabilidad con cinco participantes, consentimiento ni entrevistas; esos resultados no se pueden generar de forma técnica ni inventar.
- La navegación completa con lector de pantalla no se probó. La prueba de campos vacíos cubrió el formulario de registro, no cada campo de todos los formularios.
- Google Chrome y Mozilla Firefox no estaban instalados en el entorno de validación. El zoom real al 200 % tampoco se midió.
- La guía requiere la revisión y aceptación del docente y la firma del estudiante en el acta. Los campos de firma permanecen en blanco hasta que las personas correspondientes los completen.

