# Registro de verificación técnica JANZU

**Fecha:** 6 de diciembre de 2026  
**Versión:** copia local del código JANZU con correcciones de esta revisión; sincronizada con `main` al publicar.  
**Sistema:** Windows; PHP 8.3.31, MySQL 8.0.30 y Node.js 24.21.0.  
**Navegador disponible:** Microsoft Edge 158.0.4370.45.  
**Datos:** copia temporal de la base `database/janzu.sql` en un servidor MySQL aislado; no se usó la base activa de Laragon.

## Resultados ejecutados

| Comprobación | Resultado observado |
|---|---|
| Sintaxis PHP | 20 archivos; 0 errores con `php -l`. |
| Pruebas básicas | `php tests/smoke.php`: **40 comprobaciones aprobadas**. |
| Sintaxis JavaScript | `node --check assets/js/app.js`: aprobada. |
| Prueba de integración PHP/MySQL | **80 de 80 comprobaciones aprobadas** en la copia desechable: registro y duplicado, inicio/salida, permisos, bolsa y stock, pedidos, historial, contraseñas, filtros/paginación, secciones del panel, cargas JPG/PNG/WEBP, rechazo de GIF/archivo grande, contacto y escape de HTML. |
| Páginas y recursos enlazados | **29 destinos internos** recorridos; 0 respuestas inesperadas. Los accesos privados se comprobaron aparte con sesión de visitante/cliente. |
| Filtros | La combinación Adultos, `$43.001–$50.000`, disponibles y menor precio devolvió 3 resultados válidos, en orden ascendente. |
| Reflujo en Edge | 15 capturas de cinco páginas a 1440 × 900, 768 × 1024 y 390 × 844, más 3 vistas de la bolsa con Morada Street. Sin desbordamiento horizontal en los tamaños comprobados. |
| Bolsa lateral y teclado | Morada Street, 2 unidades, imagen cargada y subtotal `$102.000`; Escape cierra el diálogo y devuelve el foco al enlace de la bolsa. |
| HTML con W3C Nu Validator | Inicio, catálogo y detalle Morada Street: **0 errores y 0 advertencias** cada uno tras las correcciones de HTML. |
| Errores PHP visibles | No se encontraron errores fatales, warnings, notices ni deprecaciones en el registro del servidor de prueba. |

## Cambio aplicado durante la verificación

Las pruebas detectaron que la bolsa limitaba la cantidad sin explicarlo. Al añadir o editar unidades por encima del inventario, ahora informa el nombre del producto y el máximo disponible. La base confirmó que la bolsa no conserva unidades inexistentes, que el catálogo mantiene los filtros al paginar y que una reapertura sin stock no cambia el pedido ni el inventario. Se verificaron cargas JPG, PNG y WEBP válidas, GIF/texto rechazados y archivos mayores a 2 MB. También se corrigieron el rol ARIA del diálogo lateral, el nombre accesible del grupo de imágenes del inicio y la jerarquía de encabezados del catálogo.

## Evidencia

Las capturas y la matriz de resultados están en [`evidencia/2026-12-06/`](evidencia/2026-12-06/). Se adjuntan 18 PNG y los registros `matriz.json`, `enlaces.json` e `interaccion-bolsa.json`.

## Alcance y resultados aún no medidos

- Chrome y Firefox no están instalados en el entorno de verificación; esta revisión visual se hizo con Edge únicamente.
- W3C Nu respondió con HTTP 503 al enviar las páginas de bolsa, contacto, marca, acceso y registro. Esas páginas no se cuentan como validadas por W3C.
- Se probó Escape y el retorno del foco del diálogo de bolsa; no se ejecutó zoom real del navegador al 200 %, revisión completa con teclado/lector de pantalla ni evaluación manual de accesibilidad.
- Las entrevistas, encuestas, pruebas con participantes y consentimientos deben corresponder a personas reales; no se simularon.
- La fecha real del cronograma del curso, los nombres del responsable/docente y las firmas del acta deben confirmarse antes de una entrega oficial.

El resultado de este informe cubre pruebas técnicas reproducibles. No representa aprobación del docente ni certifica investigación o aceptación de usuarios que no se haya realizado.
