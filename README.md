# JANZU · Headwear Collection

Tienda en línea de gorras en PHP y MySQL, sin frameworks externos. Preparada para Laragon, Apache, MySQL/MariaDB y HeidiSQL.

## Requisitos

- PHP 8.0 o superior, con `PDO MySQL`, `mbstring`, `fileinfo`, sesiones y JSON habilitados.
- MySQL 5.7+ o MariaDB 10.3+ con tablas InnoDB.
- Apache incluido con Laragon.

## Instalación nueva en Laragon

1. Descomprime la carpeta `janzu` en `C:\laragon\www\janzu`.
2. Abre Laragon y selecciona **Iniciar todo**.
3. En HeidiSQL, ejecuta `database/janzu.sql`. El archivo crea la base de datos y agrega el catálogo de muestra. No contiene `DROP TABLE`.
4. Abre `http://janzu.test` o `http://localhost/janzu`.
5. Crea tu cuenta desde **Entrar → Crear una cuenta**.
6. Para habilitar esa cuenta como administradora, selecciona la base `janzu` en HeidiSQL y ejecuta:

   ```sql
   UPDATE usuarios SET rol = 'admin' WHERE email = 'tu-correo@ejemplo.com';
   ```

7. Cierra sesión y vuelve a entrar para abrir **Panel** en la navegación.

No se incluye una contraseña universal de administrador. Usa una cuenta propia y una contraseña fuerte.

## Actualizar una base existente sin perder datos

1. En HeidiSQL, exporta primero la base `janzu` como respaldo SQL.
2. Ejecuta `database/migrations/001_catalogo_y_consultas.sql`.
3. Ejecuta `database/migrations/002_textos_catalogo.sql`.
4. Ejecuta `database/migrations/003_imagen_morada_street.sql` para asociar la foto a **Morada Street**.
5. Ejecuta `database/migrations/004_recuperacion_contrasena.sql` para habilitar los enlaces de recuperación.
6. Copia la versión actualizada del proyecto a Laragon. No vuelvas a importar el SQL de instalación sobre tu base existente.

La primera migración añade la columna de fotos y algunos índices solo si faltan. La segunda amplía las descripciones de los productos de muestra únicamente cuando aún tienen el texto original; también asigna dos fotos locales si coinciden los nombres. La tercera actualiza únicamente la foto y el tono de `Morada Street` (id 6). La cuarta crea la tabla de tokens de recuperación sin modificar las cuentas existentes. Ninguna elimina tablas ni registros.

Si tu base ya tenía cuentas de muestra, entra a **Mi cuenta → Cambiar contraseña** y actualiza la contraseña antes de presentar el proyecto.

## Conexión a MySQL

La configuración local por defecto apunta a `127.0.0.1`, base `janzu`, usuario `root` y contraseña vacía, que es la configuración habitual de una instalación local de Laragon. Si tu MySQL utiliza otros datos, puedes definir las variables `JANZU_DB_HOST`, `JANZU_DB_NAME`, `JANZU_DB_USER` y `JANZU_DB_PASS`, o crear `config/database.local.php` a partir de `config/database.local.example.php`.

El archivo local de configuración está excluido de Git. No subas contraseñas ni credenciales a un repositorio.

## Publicación en Railway

El repositorio incluye un `Dockerfile` para PHP 8.3 y Apache y un `railway.json` que lo selecciona explícitamente. Conecta el servicio web de Railway a `gomezjhan-spec/Janzu`, rama `main`. Usa para JANZU un servicio MySQL independiente con `MYSQL_DATABASE=janzu`. En el servicio web, enlaza `JANZU_DB_HOST`, `JANZU_DB_PORT`, `JANZU_DB_USER` y `JANZU_DB_PASS` con las variables `MYSQLHOST`, `MYSQLPORT`, `MYSQLUSER` y `MYSQLPASSWORD` del servicio `JanzuDB`; define `JANZU_DB_NAME` con `JanzuDB.MYSQLDATABASE`. Mantén el usuario limitado que Railway crea para esa base.

Antes de iniciar Apache, el contenedor valida la conexión y ejecuta `database/janzu.sql` dentro de la base asignada a JANZU. La importación fija UTF-8, las tablas se crean con `IF NOT EXISTS` y el catálogo inicial usa `INSERT IGNORE`; no borra pedidos ni cambios posteriores. Las fotos que se cargan desde el panel deben guardarse en un volumen Railway montado en `/data/janzu/uploads`, con `JANZU_UPLOAD_DIR=/data/janzu/uploads`. Genera un dominio público para el servicio web. No conectes JANZU al esquema de otra aplicación.

Para crear el primer administrador en una base nueva, define `JANZU_BOOTSTRAP_ADMIN_EMAIL` y `JANZU_BOOTSTRAP_ADMIN_PASSWORD` como variables privadas del servicio. El arranque crea esa cuenta solo cuando la tabla `usuarios` está vacía. Usa una contraseña temporal única, guárdala de forma segura y cámbiala al entrar. Si no defines esas variables, el visitante podrá registrarse y el propietario puede promover su cuenta con HeidiSQL o el cliente MySQL.

La base local de Laragon no se carga automáticamente en Railway. Antes de copiar datos reales, respalda la base y revisa los datos personales que contiene; importa solo el catálogo que quieras publicar. El SQL inicial contiene productos de demostración, precios e inventario de muestra.

## Recuperación de contraseña

La pantalla **¿Olvidaste tu contraseña?** envía un enlace de un solo uso, válido durante 30 minutos. Para entregar los correos debes configurar un proveedor SMTP con TLS en el servicio JANZU. Guarda estos datos como variables privadas en Railway (o como variables de entorno locales); nunca los subas al repositorio:

- `JANZU_SMTP_HOST`: servidor SMTP del proveedor.
- `JANZU_SMTP_PORT`: normalmente `587` para STARTTLS o `465` para TLS implícito.
- `JANZU_SMTP_SECURE`: `tls` (puerto 587) o `ssl` (puerto 465).
- `JANZU_SMTP_USER` y `JANZU_SMTP_PASS`: credenciales SMTP del proveedor.
- `JANZU_SMTP_FROM`: dirección remitente verificada.
- `JANZU_SMTP_FROM_NAME`: nombre que verá el destinatario (opcional).
- `JANZU_PUBLIC_URL`: dominio público completo, por ejemplo `https://janzu-production.up.railway.app`. Railway también proporciona automáticamente el dominio del servicio.

Usa una contraseña de aplicación o credenciales SMTP del proveedor, no la contraseña normal de tu correo personal. El servicio limita las solicitudes por cuenta, almacena solo el hash del token y no revela si una dirección está registrada.

## Qué incluye

- Identidad JANZU en negro `#151515`, marfil `#F7F6F2`, arena `#D8D0C4`, gris `#747474` y blanco.
- Inicio editorial, colecciones por categoría y páginas de producto con descripciones ampliadas.
- Catálogo con búsqueda, categoría, rango de precio, disponibilidad, orden y paginación.
- Bolsa lateral y contador de unidades. Añadir una gorra mantiene al cliente en la página actual.
- Cantidades, subtotales, total, ajuste de inventario y creación transaccional de pedidos.
- Registro, acceso, perfil, cambio de contraseña e historial de pedidos.
- Panel de administración con indicadores, productos, fotos, inventario, ventas, clientes, pedidos y mensajes.
- Formularios con token CSRF, consultas PDO preparadas, escape HTML, control por rol y sesión endurecida.
- Cancelar un pedido devuelve las unidades al inventario; reabrirlo vuelve a comprobar existencias.
- Diseño adaptable a celular, tableta y escritorio; navegación por teclado y soporte de movimiento reducido.
- Los errores de formulario nombran el dato que falta o debe corregirse y se muestran junto al campo.
- Los precios tienen mayor tamaño en tarjetas, detalle de producto y bolsa para facilitar su lectura.

## Módulos funcionales

El sistema se entrega con **7 módulos funcionales**:

1. **Inicio y marca:** presentación de JANZU y acceso a las colecciones.
2. **Catálogo y filtros:** búsqueda, categorías, rango de precios, disponibilidad, orden y paginación.
3. **Ficha de producto:** descripción, precio, existencia, fotografía y selección de unidades.
4. **Bolsa, checkout y pedidos:** cantidades, subtotales, datos de entrega, confirmación e historial del estado.
5. **Cuentas de cliente:** registro, acceso, cierre de sesión, perfil, contraseña e historial personal.
6. **Administración:** catálogo, fotografías, inventario, pedidos, clientes y consultas.
7. **Contacto:** recepción y consulta administrativa de mensajes.

La base de datos, la seguridad, los componentes de interfaz y la configuración son servicios compartidos por los módulos, no módulos adicionales.

## Imágenes de productos

Desde el panel se pueden subir imágenes JPG, PNG o WEBP de hasta 2 MB. El sistema verifica el tipo y el tamaño real del archivo. Las piezas sin foto usan una ilustración neutra para que el catálogo no se rompa.

## Pruebas

Abre una terminal de Laragon en la carpeta del proyecto y ejecuta:

```powershell
php tests/smoke.php
```

El chequeo ejecuta **40 comprobaciones** sobre salida, precios, rutas, CSRF, bolsa, filtros y validaciones. En la revisión del 6 de diciembre de 2026 también pasaron 20 archivos de sintaxis PHP, la sintaxis JavaScript y **80 comprobaciones de integración** sobre una copia temporal y aislada de MySQL. El 7 de diciembre se comprobó además el acceso administrativo, el alta y retiro de Morada Street en la bolsa, un pedido visible en la cuenta, la validación vacía del registro y el cambio de versión de CSS en la misma sesión, todo con datos ficticios y una segunda base desechable. La matriz Edge de cinco páginas y tres tamaños corresponde al 6 de diciembre; la tarjeta de Morada y el formulario vacío tienen capturas del 7 de diciembre. Ver `documentacion/Verificacion_Tecnica_2026-12-07.md` y las carpetas `documentacion/evidencia/2026-12-06/` y `documentacion/evidencia/2026-12-07/`.

Los recursos CSS y JavaScript llevan una versión derivada de su fecha de modificación para que el navegador aplique correcciones sin conservar archivos viejos en caché. El smoke test fija un directorio raíz y una ruta temporal de sesiones para ejecutarse desde CLI sin depender de Laragon.

## Entrega académica DCIU

La memoria completa del proyecto, alineada con las cinco etapas de la guía del curso, está en [`documentacion/PROYECTO_JANZU_DCIU.md`](documentacion/PROYECTO_JANZU_DCIU.md). Incluye planificación, requisitos funcionales y no funcionales, roles, casos de uso, historias de usuario, modelo de datos, estrategia de contenido UX, casos de prueba, manuales y matriz de correspondencia con la guía.

La revisión técnica adjunta resultados reproducibles y capturas auténticas de Edge. Antes de afirmar aceptación académica, el equipo debe registrar entrevistas y pruebas con participantes reales, confirmar nombres/fechas/firma del acta, realizar la revisión manual de teclado/zoom/lector de pantalla y validar los navegadores que no estén disponibles en esta estación. No se presentan resultados ficticios.

El protocolo ampliado de validación está en [`tests/acceptance-checklist.md`](tests/acceptance-checklist.md). Las acciones que cambian pedidos, inventario o cuentas se deben probar en una base aislada con respaldo.

## Documentos de entrega

- [Datos de entrega en Word](documentacion/Datos_de_Entrega_JANZU.docx)
- [Acta de entrega en PDF](documentacion/Acta_de_Entrega_JANZU.pdf)
- [Registro de verificación técnica](documentacion/Verificacion_Tecnica_2026-12-06.md)
- [Pruebas finales de flujo de pedido](documentacion/Verificacion_Tecnica_2026-12-07.md)
- [Capturas de aceptación por módulo y tamaño de pantalla](documentacion/evidencia/2026-12-06/README.md)
- [Evidencia adicional de pruebas finales](documentacion/evidencia/2026-12-07/README.md)

## Alcance del pago y el envío

El sitio registra pedidos y reserva el inventario. No se conectó una pasarela de pago ni un operador logístico; el pago y el envío se coordinan con el cliente antes de despachar.

## Estructura

```text
admin/                 panel de administración
assets/css, assets/js  estilos e interacción del sitio
assets/img             logotipo auxiliar y fotografías
auth/                  registro, acceso y salida
cliente/               perfil, contraseña e historial
config/                conexión MySQL local
database/              instalación y migraciones SQL
includes/              componentes, sesión y funciones comunes
tests/                 chequeos y lista de aceptación
```
