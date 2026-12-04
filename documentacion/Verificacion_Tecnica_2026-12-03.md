# Registro de verificación técnica JANZU

**Fecha:** 3 de diciembre de 2026  
**Versión revisada:** 1.2  
**Entorno de comprobación:** Windows, PHP 8.3.31 de Laragon y Node.js incluido con Codex.

## Comprobaciones ejecutadas

| Verificación | Resultado |
|---|---|
| Sintaxis PHP | 17 archivos revisados con php -l; todos sin errores de sintaxis. |
| Pruebas automatizadas | El chequeo tests/smoke.php terminó con 24 comprobaciones aprobadas. |
| Sintaxis JavaScript | La revisión node --check assets/js/app.js terminó sin errores. |
| Revisión en navegador local | Inicio, catálogo, detalle Morada Street, filtro de categoría y rango `$43.001-$50.000`, agregar/actualizar/quitar unidad de la bolsa y formularios vacíos de acceso/registro/contacto. Se verificaron las respuestas visibles y la bolsa quedó vacía. |
| Correcciones aplicadas | Se habilitó cualquier valor entero para los filtros de precio, los correos vacíos muestran texto según su formulario y CSS/JavaScript renuevan su versión de caché con cada modificación. |
| Confirmación visual | Los precios son más grandes en tarjetas, detalle y bolsa. |

## Alcance de este registro

La prueba de navegador fue de solo lectura para la base de datos: no se crearon cuentas, consultas ni pedidos y no se cambió el inventario. Por ello no equivale a aceptación integral. Los flujos que escriben en MySQL, panel con credenciales válidas, navegadores y resoluciones de la guía, pruebas con participantes y evaluación de accesibilidad todavía requieren ejecución y evidencia real antes de certificar su aprobación.

El intento de ejecutar la compra completa quedó pendiente porque requiere crear datos de prueba persistentes; no se modificó la base de datos del usuario.
