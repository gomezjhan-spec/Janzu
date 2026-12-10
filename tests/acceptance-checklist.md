# Protocolo de aceptación de JANZU

Completa este protocolo sobre la versión que se entregará. Las pruebas que crean pedidos, cambian inventario, usuarios o mensajes deben ejecutarse en una copia de base de datos. No marques una casilla hasta registrar el resultado observado.

## Registro de ejecución

- Versión / commit: revisión local JANZU del 2026-12-07; el SHA publicado se registra en el historial de GitHub.
- Última fecha de ejecución: 2026-12-07 (conserva resultados visuales y de integración del 2026-12-06, identificados por fecha).
- Responsable de prueba: ejecución técnica asistida; aceptación académica y firma del responsable pendientes.
- Sistema operativo: Windows; la versión exacta no quedó registrada.
- PHP y extensiones: PHP 8.3.31; PDO MySQL y mbstring funcionales en la sesión de prueba. El guardado de sesión del servidor local se aisló dentro de `work/php-sessions-20261207`.
- MySQL/MariaDB: MySQL 8.0.30 en instancias temporales aisladas; puerto 33306 (integración previa) y 33307 (prueba de pedido 2026-12-07).
- Navegador y versión: Microsoft Edge 158.0.4370.45; la matriz de resoluciones corresponde al 2026-12-06 y la captura de tarjeta al 2026-12-07.
- URL y tamaño de pantalla: `http://127.0.0.1:8088/`; tarjeta de catálogo a 1440 × 1500. La matriz previa cubre 1440 × 900, 768 × 1024 y 390 × 844.
- Base de pruebas / respaldo: instancia desechable inicializada desde `database/janzu.sql`; no se tocó la base activa de Laragon.

## 4.1 Pruebas funcionales

| ID | Módulo y escenario | Preparación y pasos | Respuesta esperada | Observado / veredicto |
|---|---|---|---|---|
| CP01 | Inicio | Abrir la página principal. | Cargan navegación, marca, destacados e imágenes sin avisos PHP. | **Aprobado** · HTTP 200; Edge en tres tamaños; sin overflow ni errores PHP registrados. |
| CP02 | Búsqueda | Buscar un nombre que exista y luego una cadena sin coincidencia. | Coincidencias correctas; estado vacío con forma de continuar. | **Aprobado** · “Morada” devuelve Morada Street; una búsqueda sin coincidencias muestra el estado vacío. |
| CP03 | Filtros | Combinar categoría, precio, disponibilidad y orden. | Cada resultado cumple filtros; el orden corresponde a selección. | **Aprobado** · Adultos, $43.001–$50.000, disponible y menor precio: 3 resultados válidos. |
| CP04 | Paginación | Cargar suficientes productos y cambiar de página. | No hay mezcla de filtros y orden entre páginas; no hay error PDO. | **Aprobado** · Con 13 productos: 12 en página 1 y 1 en página 2; conserva rango y orden. |
| CP05 | Detalle | Abrir producto activo, inexistente e inactivo. | Activo muestra datos; otros estados se manejan sin error técnico. | **Aprobado** · Producto activo abre; id inexistente e inactivo regresan a colección sin error PHP. |
| CP06 | Añadir a bolsa | Añadir desde tarjeta y detalle. | Contador aumenta por unidades; subtotal y bolsa coinciden. | **Parcial** · Se añadieron 2 unidades desde el detalle en Edge; el formulario de la tarjeta Morada Street se comprobó y su POST AJAX agregó 1 unidad por $51.000 en MySQL aislado. El clic físico en la tarjeta queda sin registrar. |
| CP07 | Límite de stock | Intentar añadir más unidades que las disponibles. | Sistema informa límite; no confirma unidades que no existen. | **Aprobado** · Al añadir/editar 99 unidades, informa máximo 20 y limita la bolsa a 20. |
| CP08 | Actualizar / quitar bolsa | Cambiar cantidades y eliminar un artículo. | Totales se recalculan; producto retirado desaparece. | **Parcial** · Se comprobó que el botón dedicado se renderiza; su acción `quitar=6` devolvió bolsa vacía y total $0 en la instancia aislada. La actualización de cantidad a 0 también pasó. El clic físico en el botón no quedó registrado. |
| CP09 | Visitante y pedido | Con sesión cerrada, preparar bolsa e intentar crear pedido. | Puede preparar la bolsa; se solicita autenticación para confirmar. | **Aprobado** · Visitante conserva la bolsa y recibe el acceso antes de confirmar. |
| CP10 | Pedido válido | En base aislada, usar cliente, dirección y teléfono válidos. | Se registra pedido y detalle juntos; inventario disminuye una vez. | **Aprobado** · Pedido, detalle y total $102.000 guardados; stock bajó 2 unidades. |
| CP11 | Pedido inválido | Probar bolsa vacía, dirección corta, teléfono inválido y stock agotado. | Cada caso muestra motivo y no deja pedido parcial. | **Aprobado** · Los cuatro casos se rechazaron; ningún pedido parcial y el inventario quedó íntegro. |
| CP12 | Registro | Probar datos válidos, correo inválido y duplicado. | Válido crea cliente; inválidos se explican; correo duplicado no se inserta. | **Aprobado** · Registro válido, formato de correo inválido y duplicado comprobados. |
| CP13 | Acceso / salida | Probar clave correcta e incorrecta; salir con token. | Acceso correcto asigna rol; error no revela existencia; salir cierra sesión. | **Aprobado** · Clave incorrecta usa mensaje genérico; acceso válido y salida con CSRF funcionan. |
| CP14 | Perfil / contraseña | Guardar perfil; probar clave actual errada, confirmación distinta y clave válida. | Sólo datos válidos se guardan; la clave requiere validación actual. | **Aprobado** · Perfil, clave actual incorrecta, confirmación distinta y nueva clave válida probados. |
| CP15 | Cuenta e historial | Iniciar como cliente A y abrir pedidos; cambiar id o URL a pedido de cliente B. | Sólo se presentan pedidos propios. | **Aprobado** · Otro cliente no puede consultar el pedido del primero. |
| CP16 | Contacto | Enviar campos válidos, correo mal formado y texto con etiquetas HTML. | Válido queda en mensajes; inválido se rechaza; HTML se muestra escapado. | **Aprobado** · Mensaje válido persistido; correo inválido rechazado sin guardar; `<script>` se escapa en el panel. |
| CP17 | Acceso a administración | Abrir panel como visitante, cliente y administrador. | Sólo administrador autorizado ve datos y acciones del panel. | **Aprobado** · Visitante redirigido; cliente bloqueado; administrador ficticio abre el panel. |
| CP18 | Catálogo administrativo | Crear y editar producto; cambiar destacado/activo; probar errores de precio/stock. | Se guarda estado válido y el catálogo refleja activo/inactivo. | **Aprobado** · Crear/editar, activar/desactivar y rechazar precio/stock inválidos. |
| CP19 | Carga de imagen | Probar JPG, PNG, WEBP <=2 MB, extensión inválida y archivo >2 MB. | Sólo tipos válidos y tamaño admitido se guardan. | **Aprobado** · JPG/PNG/WEBP válidos aceptados; GIF/contenido falso y archivo >2 MB rechazados. |
| CP20 | Cambio de pedido | En base aislada, cancelar pedido y repetir cancelación. | Stock se reintegra una sola vez; estado coincide. | **Aprobado** · Cancelar y repetir restituye exactamente el stock debido; no duplica el reintegro. |
| CP21 | Reapertura | Cancelar pedido, reducir stock y volver a confirmar. | No reabre sin stock; no deja valor negativo ni cambio parcial. | **Aprobado** · Con stock suficiente reabre y reserva; sin stock conserva cancelado e inventario. |
| CP22 | Mensajes admin | Abrir mensaje y marcarlo leído. | Estado se actualiza; se mantiene el texto recibido. | **Aprobado** · El mensaje temporal quedó marcado como leído. |
| CP23 | Foto Morada Street | Abrir `producto.php?id=6` y revisar tarjeta, detalle y bolsa. | Se muestra `morada-street.png`; imagen nítida, sin estirarse y asociada al producto correcto. | **Aprobado visual** · La captura Edge del 2026-12-07 muestra Morada Street en la tarjeta de catálogo; detalle y bolsa se documentaron el 2026-12-06. Ver `documentacion/evidencia/2026-12-07/catalogo-tarjeta-morada-street.png`. |
| CP24 | Iconos de navegación | Revisar cabecera, bolsa, cuenta, panel, pestañas de cuenta, menú admin y pie en escritorio/móvil. | Los SVG mantienen tamaño y trazo; las etiquetas siguen claras y los iconos decorativos no duplican la lectura del lector de pantalla. | **Parcial** · Inspección visual en cinco páginas y tres tamaños; lectura completa con lector de pantalla pendiente. |
| CP25 | Acciones superiores | Revisar cabecera como cliente y como admin en escritorio y móvil. | Cerrar sesión queda separado de cuenta; panel y bolsa mantienen espacio, orden y acceso legible. | **Aprobado visual** · Espaciado y acciones visibles en Edge escritorio/móvil. |

Para cada caso que no pase, registrar: paso reproducible, dato ficticio usado, resultado actual, resultado esperado, captura anonimizada, severidad, responsable y corrección vinculada a versión.

### CP26. Mensajes específicos en formularios

Enviar cada formulario vacío y probar un correo inválido, una contraseña demasiado corta y una confirmación distinta. El mensaje debe nombrar el dato que requiere atención, aparecer junto al control, ser anunciado por tecnología de asistencia y desaparecer al corregir el valor.

**Resultado 2026-12-07:** además de las pruebas anteriores, en Edge se enviaron vacíos los tres campos obligatorios del registro. Cada control mostró un mensaje asociado y quedó marcado con `aria-invalid`; el mensaje usa `role="alert"`. La captura [`validacion-registro-campos-vacios.png`](../documentacion/evidencia/2026-12-07/validacion-registro-campos-vacios.png) muestra nombre y correo; el registro de ejecución verificó los tres. Sigue parcial: no se probaron todos los campos de todos los formularios ni el anuncio con lector de pantalla.

### CP27. Lectura de precios

Revisar el precio en una tarjeta, en una ficha de producto, en la bolsa y en la bolsa lateral, en escritorio y móvil. Debe tener mayor presencia y no desbordar el diseño.

**Resultado 2026-12-07:** aprobado en los contextos disponibles: la tarjeta y la ficha muestran $51.000; el POST de bolsa devolvió subtotal $51.000, y las capturas del 2026-12-06 documentan bolsa lateral y bolsa completa sin desborde.

### CP28. Filtros de precio en pesos enteros

Probar límites como `$43.001` y `$50.000`, junto con categoría y orden. Ambos valores deben aceptarse como enteros y los resultados deben quedar dentro del rango aplicado.

**Resultado 2026-12-06:** aprobado en Edge: valores 43001 y 50000 con categoría Adultos, disponibilidad y orden menor a mayor devolvieron 3 piezas dentro del rango.

### CP29. Actualización de recursos

Después de cambiar CSS o JavaScript, recargar una página ya visitada. El navegador debe recibir la versión actual de los archivos y reflejar el cambio sin borrar manualmente toda la caché.

**Resultado 2026-12-07:** aprobado. En dos solicitudes con la misma sesión, el parámetro `v` de `style.css` cambió de `1796617597` a `1796617612` al avanzar temporalmente la fecha del archivo; el contenido del CSS no se modificó y se restauró su fecha original.

## 4.2 Validación de enlaces

- [x] Inicio → Tienda, Nosotros y Contacto; 29 destinos internos sin respuestas inesperadas.
- [x] Producto → detalle → añadir a bolsa; Morada Street y dos unidades verificadas.
- [x] Bolsa lateral → página de bolsa; conteo, imagen y subtotal `$102.000`; teclado Escape cierra y devuelve el foco.
- [x] Registro ↔ Entrar; salir y retorno a navegación pública.
- [x] Mi cuenta → perfil e historial.
- [x] Administración → resumen, productos, pedidos, clientes y mensajes.
- [x] Paginación conserva rango y orden con 13 resultados temporales.
- [x] Fotos, CSS y JavaScript responden; no se detectaron respuestas inesperadas.
- [x] Revisión fechada 2026-12-06; el detalle de destinos está en `documentacion/evidencia/2026-12-06/enlaces.json`.

## 4.3 Validación de resolución y reflujo

| Viewport | Inicio | Catálogo | Detalle | Bolsa | Administración | Desplazamiento horizontal |
|---|---|---|---|---|---|---|
| 1440 x 900 | Aprobado | Aprobado | Aprobado | Aprobado | Aprobado | No |
| 768 x 1024 | Aprobado | Aprobado | Aprobado | Aprobado | Aprobado | No |
| 390 x 844 | Aprobado | Aprobado | Aprobado | Aprobado | Aprobado | No |

Capturas PNG Edge 158.0.4370.45, fecha 2026-12-06, con viewport y URL, en `documentacion/evidencia/2026-12-06/`. La orientación comprobada fue vertical para tableta y móvil. Zoom real al 200 % no probado; Escape y retorno de foco de la bolsa sí.

## 4.4 Validación de navegadores

| Navegador | Versión / fecha | Flujos revisados | Incidencias / resultado |
|---|---|---|---|
| Chrome | No instalado | No probado | Sin resultado |
| Edge | 158.0.4370.45 · 2026-12-06 | Inicio, catálogo, detalle, bolsa, panel; cinco módulos en tres viewports | Sin desbordamiento horizontal en las vistas registradas |
| Firefox | No instalado | No probado | Sin resultado |

## 4.5 Validación de seguridad

- [x] Rutas de administración protegidas por rol: visitante y cliente bloqueados; admin habilitado.
- [x] Formularios POST rechazan token CSRF ausente (HTTP 419).
- [x] Salidas escapan texto introducido por usuario (`<script>` en mensaje).
- [x] Consultas usan parámetros preparados; filtros y orden se validaron con valores reales.
- [x] Contraseñas se prueban con hash y nunca se mostraron en las páginas de administración.
- [x] Carga de archivo valida contenido y tamaño: JPG/PNG/WEBP aceptados; GIF/contenido falso y >2 MB rechazados.
- [x] Pedido, cancelación y reapertura respetan stock y transacción, incluido inventario insuficiente.
- [x] Base temporal aislada y usuario ficticio; no se usaron datos reales ni credenciales de producción.
- [x] No se hallaron errores fatales, warnings, notices, SQL ni stack traces visibles en la revisión local.
- [x] Evidencia y entorno detallados en `documentacion/Verificacion_Tecnica_2026-12-06.md`.

## 4.6 Evaluación de usabilidad

**Estado:** no se realizaron pruebas con participantes humanos para esta versión. No se inventan sesiones, consentimiento, tiempos ni opiniones. Los nombres de Jhan Gomez, Antonella Insuasti y Juan Daniel identifican al equipo del proyecto, no a participantes.

**Recorridos técnicos que sí cuentan con evidencia:**

| Tarea | Resultado técnico observado | Evidencia |
|---|---|---|
| Encontrar una gorra por categoría y precio | 3 resultados válidos con filtros de Adultos, rango de precio, disponibilidad y orden ascendente. | `documentacion/Verificacion_Tecnica_2026-12-06.md` |
| Interpretar detalle, disponibilidad y precio | Tarjeta de Morada Street con foto y precio verificada. | `documentacion/evidencia/2026-12-07/catalogo-tarjeta-morada-street.png` |
| Añadir unidades y explicar el subtotal | 2 unidades y subtotal `$102.000`; Escape cierra la bolsa y devuelve el foco; vista móvil 390 px. | `documentacion/evidencia/2026-12-06/interaccion-bolsa.json` y capturas |
| Crear un pedido con datos ficticios | El pedido se guardó y el stock pasó de 20 a 19 en una base aislada. | `documentacion/evidencia/2026-12-07/integracion-pedido-2026-12-07.json` |
| Encontrar el historial de pedidos | El pedido de prueba aparece en la cuenta ficticia. | `documentacion/Verificacion_Tecnica_2026-12-07.md` |

Estos resultados son verificaciones técnicas, no pruebas de usabilidad con usuarios. No se midieron finalización sin ayuda, tiempos, dificultad ni satisfacción.

## Evaluación automática del sitio

La guía solicita anexar resultados de W3C/TAW3/Cynthia Says. Ejecutar el validador elegido sobre una URL accesible para la herramienta (o validar HTML exportado), registrar nombre/versión del servicio, URL/fecha, errores y advertencias, y adjuntar el reporte real. Un resultado automático no sustituye las pruebas de teclado, contraste, zoom, lector de pantalla ni usabilidad con personas.

| Evaluador | URL de prueba / fecha | Errores | Advertencias | Archivo adjunto |
|---|---|---:|---:|---|
| W3C Nu Validator | `/`, `/tienda.php`, `/producto.php?id=6` · 2026-12-06 | 0 en cada página | 0 en cada página | `documentacion/Verificacion_Tecnica_2026-12-06.md` |

W3C respondió HTTP 503 al solicitar bolsa, contacto, marca, acceso y registro; esas rutas no se cuentan como validadas.

## Veredicto de aceptación

- Casos aprobados en la prueba de integración aislada: 80 / 80. Los estados de CP01–CP29 están indicados por separado en cada fila.
- Casos manuales parciales/no ejecutados: indicados en cada fila; principales pendientes: arch