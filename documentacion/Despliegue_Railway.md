# JANZU en Railway

## Arquitectura aislada

El servicio web de JANZU corre en PHP 8.3 y Apache desde el `Dockerfile` de la raíz, seleccionado explícitamente en `railway.json`. JANZU necesita su propio servicio MySQL y un volumen para las fotos que se suban desde administración. No debe conectarse a la base usada por otro proyecto ni compartir su esquema.

## Variables privadas del servicio web

| Variable | Valor |
| --- | --- |
| `JANZU_DB_HOST` | Referencia privada a `MYSQLHOST` del servicio JANZU MySQL |
| `JANZU_DB_PORT` | Referencia privada a `MYSQLPORT` del servicio JANZU MySQL |
| `JANZU_DB_NAME` | `janzu` |
| `JANZU_DB_USER` | Referencia privada a `MYSQLUSER` del servicio JANZU MySQL |
| `JANZU_DB_PASS` | Referencia privada a `MYSQLPASSWORD` del servicio JANZU MySQL |
| `JANZU_UPLOAD_DIR` | `/data/janzu/uploads` |
| `JANZU_BOOTSTRAP_ADMIN_EMAIL` | Correo del propietario que administrará la tienda |
| `JANZU_BOOTSTRAP_ADMIN_PASSWORD` | Contraseña temporal privada de al menos 16 caracteres |

Configura el healthcheck como `/healthcheck`; es un archivo estático que confirma que el servidor HTTP escucha sin depender de PHP ni de MySQL. Apache inicia primero; un proceso secundario espera MySQL, crea la base `janzu` si falta e importa el esquema de forma idempotente. Los productos de muestra solo se insertan si no existían. El volumen debe estar montado exactamente en `/data/janzu/uploads` para conservar las imágenes cargadas entre despliegues.

## Puesta en marcha y cuidado de datos

1. Crear el servicio MySQL de JANZU, separado de cualquier otra aplicación y con volumen persistente. El inicializador del servicio web crea la base `janzu` si todavía no existe; el usuario de MySQL referenciado debe poder crear bases y tablas.
2. Crear el servicio web conectado a `gomezjhan-spec/Janzu`, rama `main`; seleccionar `Dockerfile` como constructor si Railway no lo detecta automáticamente.
3. Configurar las variables anteriores mediante referencias privadas y mantener las credenciales fuera del repositorio.
4. Montar el volumen de imágenes y generar el dominio público del servicio web.
5. Revisar el estado del despliegue, abrir el inicio, el catálogo, el producto, la bolsa y el panel. Probar un pedido solo en un entorno de prueba con inventario de prueba.

La base remota debe partir vacía. La importación no elimina tablas, pero el catálogo de muestra ocupa identificadores de producto concretos y los usuarios/pedidos son datos personales. No importes la base de Laragon sin respaldo y revisión. Las pruebas de venta deben hacerse en una base aislada para no contaminar pedidos reales ni alterar inventario comercial.
