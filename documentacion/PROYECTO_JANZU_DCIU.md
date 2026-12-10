# Proyecto JANZU

## Memoria de planificación, diseño, desarrollo, pruebas y lanzamiento

**Asignatura:** Diseño de Contenido para Interfaces de Usuario (DCIU)  
**Programa:** Tecnología en Desarrollo de Software  
**Sede:** Norte del Cauca  
**Institución:** Universidad del Valle  
**Docente:** Julián A. Balanta S., MSc  
**Estudiantes / equipo:** Jhan Gomez, Antonella Insuasti y Juan Daniel  
**Fecha de actualización y entrega prevista:** 10 de diciembre de 2026  
**Versión del documento:** 1.3

## Resumen ejecutivo

JANZU es un prototipo funcional de comercio electrónico para explorar y pedir gorras desde una interfaz editorial, adaptable y en español. La solución reúne catálogo, filtros, detalle de producto, bolsa lateral, creación de pedidos, cuentas de cliente, contacto y administración. La propuesta de contenido prioriza etiquetas reconocibles, instrucciones concretas, estados visibles y mensajes de validación específicos ubicados junto al campo que necesita atención.

La aplicación usa PHP, MySQL/MariaDB, PDO, HTML, CSS y JavaScript; funciona localmente en Laragon y está publicada en Railway en `https://janzu-production.up.railway.app/`. La recuperación de contraseña genera enlaces de un solo uso, pero el envío de esos enlaces requiere credenciales SMTP que no están configuradas. El pago y la logística se coordinan fuera del prototipo: el sistema registra pedidos y descuenta inventario, pero no procesa pagos ni genera guías de envío.

Este expediente organiza el trabajo según las cinco etapas de la guía DCIU e identifica a sus integrantes. Incluye los resultados técnicos que cuentan con registros y distingue esos recorridos de una prueba de usabilidad con personas. No se atribuyen entrevistas, consentimientos, tiempos ni opiniones que no estén respaldados por evidencia.

## Ficha de entrega

| Campo | Información |
|---|---|
| Proyecto | JANZU Headwear Collection |
| Módulos | 7 módulos funcionales; inventario en la sección siguiente |
| Requerimientos relacionados | RF01–RF15, definidos en este documento |
| Historias relacionadas | HU01–HU10, definidas en este documento |
| Responsable de entrega | Equipo JANZU DCIU: Jhan Gomez, Antonella Insuasti y Juan Daniel. Las firmas se registran en el acta. |
| Fecha de actualización y entrega prevista | 10 de diciembre de 2026 |
| Versión del documento | 1.3 |
| URL local | `http://localhost/janzu/` o `http://janzu.test/` |
| URL publicada | `https://janzu-production.up.railway.app/` |

### Módulos funcionales entregados (7)

| N.º | Módulo | Funciones incluidas |
|---:|---|---|
| 1 | Inicio y marca | Presentación, navegación y acceso a colecciones. |
| 2 | Catálogo y filtros | Búsqueda, categoría, rango de precio, disponibilidad, orden y páginas. |
| 3 | Ficha de producto | Descripción, precio, existencia, fotografía y selección de unidades. |
| 4 | Bolsa, checkout y pedidos | Cantidades, totales, datos de entrega, confirmación e historial de estado. |
| 5 | Cuenta del cliente | Registro, acceso, perfil, pedidos propios y solicitud de recuperación con enlace de un solo uso; el envío de correo depende de la configuración SMTP. |
| 6 | Administración | Catálogo, fotos, inventario, pedidos, clientes y consultas recibidas. |
| 7 | Contacto | Envío de consultas y gestión administrativa de mensajes. |

**Gestión del proyecto y documentación:** https://github.com/gomezjhan-spec/Janzu/tree/main/documentacion

La base de datos, la seguridad, la configuración y los componentes de interfaz son servicios transversales; no se cuentan como módulos funcionales separados.

## 1. Planificación

### 1.1 Empresa desarrolladora

#### 1.1.1 Nombre y razón social

**Nombre para el proyecto académico:** Equipo de desarrollo JANZU DCIU.  
**Razón social:** No aplica; el equipo desarrolla un prototipo académico y no se presenta como una sociedad legalmente constituida.  
**Integrantes:** Jhan Gomez, Antonella Insuasti y Juan Daniel.
**Programa:** Tecnología en Desarrollo de Software.
**Responsabilidades:** compartidas por el equipo; no se suministró una asignación individual verificable.

#### 1.1.2 Elementos de identificación

La identidad principal implementada corresponde al producto cliente **JANZU Headwear Collection**. Para evitar confundir al desarrollador con el cliente, el equipo académico se identifica en documentos como “Equipo de desarrollo JANZU DCIU”. No se atribuye al equipo una marca comercial ni un logotipo empresarial registrado.

**Frase de trabajo del equipo:** “Diseño y contenido para compras digitales más claras”. Es una frase descriptiva para el ejercicio académico, no un eslogan comercial registrado.

#### 1.1.3 Quiénes somos

Somos el equipo académico JANZU DCIU integrado por Jhan Gomez, Antonella Insuasti y Juan Daniel. El proyecto reúne análisis, diseño, desarrollo y verificación técnica de un prototipo de comercio electrónico. Las responsabilidades se presentan como compartidas porque no se informó una distribución individual.

#### 1.1.4 Visión

Construir soluciones digitales sencillas de aprender, mantenibles y respetuosas con las necesidades de las personas, aplicando criterios de accesibilidad y contenido claro desde el diseño hasta las pruebas.

#### 1.1.5 Portafolio de servicios del equipo

- Análisis de necesidades y requisitos para productos digitales.
- Investigación exploratoria y preparación de pruebas de usabilidad.
- Arquitectura de información, wireframes y prototipos de interfaz.
- Estrategia de contenido, microcopias y mensajes de interacción.
- Desarrollo de prototipos web con PHP y MySQL.
- Pruebas funcionales, documentación y mantenimiento del prototipo.

Este portafolio describe las capacidades ejercitadas en el curso; no es una oferta comercial de una empresa constituida.

#### 1.1.6 Organigrama y responsabilidades

| Rol | Responsable | Responsabilidades |
|---|---|---|
| Coordinación / responsable de entrega | Jhan Gomez, Antonella Insuasti y Juan Daniel (responsabilidad compartida) | Alcance, cronograma, comunicación con docente y consolidación de entregables. |
| Análisis y contenido UX | Jhan Gomez, Antonella Insuasti y Juan Daniel (responsabilidad compartida) | Requisitos, entrevistas, arquitectura, voz, microcopias y manual editorial. |
| Diseño de interfaz y accesibilidad | Jhan Gomez, Antonella Insuasti y Juan Daniel (responsabilidad compartida) | Sistema visual, wireframes, adaptación a tamaños y revisión de teclado. |
| Desarrollo e integración | Jhan Gomez, Antonella Insuasti y Juan Daniel (responsabilidad compartida) | PHP, JavaScript, CSS, base de datos e integración. |
| Pruebas y documentación | Jhan Gomez, Antonella Insuasti y Juan Daniel (responsabilidad compartida) | Casos de prueba, registro de resultados, manuales y anexos. |

El equipo indicado comparte las responsabilidades; el documento no asigna tareas individuales sin una confirmación de sus integrantes.

#### 1.1.7 Proveedores

Para el prototipo, “proveedores” significa proveedores de herramientas y plataforma; no se identificaron proveedores comerciales de gorras.

| Servicio o herramienta | Uso en el proyecto | Dependencia |
|---|---|---|
| Laragon | Entorno local integrado para Windows. | Apache, PHP y MySQL/MariaDB configurados. |
| Apache | Servir las páginas PHP en el entorno local. | Incluido en Laragon. |
| PHP y extensión PDO MySQL | Lógica de aplicación y acceso a datos. | PHP 8.0 o superior con extensiones requeridas. |
| MySQL o MariaDB | Persistencia de cuentas, catálogo, pedidos y mensajes. | Motor compatible y tablas InnoDB. |
| HeidiSQL | Administración e importación de SQL local. | Acceso local al servicio de base de datos. |
| Git y GitHub | Control de versiones y repositorio del proyecto. | Conectividad para sincronizar cambios. |

#### 1.1.8 Infraestructura física y tecnológica

El proyecto se desarrolla en Windows con Laragon y también está publicado en Railway mediante HTTPS en `https://janzu-production.up.railway.app/`. La aplicación usa PHP 8.0 o superior, PDO MySQL, `mbstring`, `fileinfo`, sesiones y JSON; la base requiere MySQL 5.7+ o MariaDB 10.3+ e InnoDB. La recuperación de contraseña incluye enlaces de un solo uso; el envío de mensajes requiere configurar credenciales SMTP privadas, que no están cargadas en el servicio al actualizar este documento.

#### 1.1.9 Desarrollos y logros del equipo

El resultado técnico documentado para el curso es el prototipo JANZU descrito en las etapas 2 y 3: catálogo con filtros, bolsa de compra, cuentas, gestión de inventario y pedidos, administración y formularios de contacto. La sección de logros no atribuye métricas de ventas ni usuarios reales porque el prototipo no se presenta como comercio activo.

### 1.2 Cliente

#### 1.2.1 Nombre y razón social

**Nombre de marca usado en el prototipo:** JANZU Headwear Collection.  
**Razón social:** No se aportó documentación que acredite una empresa registrada. En esta entrega, JANZU se trata como marca de un caso académico, no como una sociedad comercial verificada.

#### 1.2.2 Elementos de marca del cliente

| Elemento | Definición aplicada |
|---|---|
| Nombre | JANZU |
| Descriptor | Headwear Collection |
| Frase de marca | “Diseño para llevar todos los días”. |
| Voz | Serena, segura, directa, útil e incluyente. |
| Negro tinta | `#151515`; titulares, navegación y acciones principales. |
| Marfil | `#F7F6F2`; fondo base. |
| Arena | `#D8D0C4`; superficies y acentos suaves. |
| Gris | `#747474`; texto secundario y metadatos. |
| Blanco | `#FFFFFF`; tarjetas y contraste de superficies. |
| Tipografía editorial | Georgia para títulos y encabezados. |
| Tipografía de lectura | Inter con alternativas Helvetica Neue y Arial; texto de interfaz sans serif. |

#### 1.2.3 Portafolio de productos

La tienda organiza gorras por categorías de edad: Adultos, Jóvenes y Niños. Los productos de ejemplo representan siluetas clásicas, urbanas, deportivas, trucker e infantiles. Nombres, precios, colores e inventario de la base SQL son datos de muestra y deben revisarse antes de una presentación pública o una venta real.

### 1.3 Definición del proyecto

#### 1.3.1 Problema o necesidad

Un cliente necesita conocer la oferta de gorras, comparar opciones y consultar disponibilidad sin depender de una conversación informal para cada producto. El equipo necesita un prototipo que permita recorrer ese proceso con mensajes comprensibles y un mecanismo consistente para registrar los pedidos.

#### 1.3.2 Descripción general del problema

Cuando la información del catálogo, el inventario y los pedidos se presenta de forma dispersa, la persona puede dudar sobre qué comprar, qué datos entregar o si el pedido quedó registrado. La solución agrupa el contenido, los pasos de compra y la administración en una aplicación web con estados y acciones identificables.

#### 1.3.3 Situación actual

El código implementa un sitio PHP/MySQL que funciona en Laragon y está publicado en Railway. El catálogo consulta productos y categorías; la bolsa se conserva en sesión; los pedidos se guardan con sus líneas en una transacción; el panel permite gestionar catálogo, clientes, pedidos y mensajes. La aplicación no se conecta a una pasarela de pago ni a un operador de envíos.

#### 1.3.4 Situación esperada

Una persona visitante puede entender qué ofrece JANZU, encontrar productos, revisar disponibilidad y preparar una bolsa. Al autenticarse, puede registrar un pedido, consultar su historial y actualizar sus datos. El administrador autorizado puede mantener el catálogo, revisar pedidos y mensajes, y gestionar el inventario sin dejar que el stock sea negativo.

#### 1.3.5 Justificación de la solución

Una tienda web permite reunir catálogo, filtros, información del producto y pedido en una experiencia verificable en navegador. PHP y MySQL se ajustan al entorno Laragon disponible y al nivel de complejidad académica. PDO con consultas preparadas, sesiones y transacciones atiende operaciones sensibles sin añadir un framework que complique la instalación local.

#### 1.3.6 Alcance del producto

**Incluye:** navegación, catálogo con filtros, ficha de producto, bolsa, pedidos, registro, inicio de sesión, perfil, historial, solicitud de restablecimiento de contraseña con token de un solo uso, contacto, administración de productos, inventario, clientes y mensajes, MySQL y migraciones. La entrega de correos de recuperación requiere configurar SMTP.

**Fuera del alcance actual:** pagos en línea, facturación electrónica, integración de transportadoras, seguimiento de envío, reembolsos automáticos y gestión comercial/legal de inventario real. El dominio está publicado en Railway; el envío de correos de recuperación permanece pendiente de credenciales SMTP. El pago y despacho se coordinan por un canal externo.

#### 1.3.7 Responsables e involucrados

| Nombre | Tipo | Rol / interés |
|---|---|---|
| Jhan Gomez | Responsable | Integrante del equipo académico JANZU DCIU. |
| Antonella Insuasti | Responsable | Integrante del equipo académico JANZU DCIU. |
| Juan Daniel | Responsable | Integrante del equipo académico JANZU DCIU. |


| Julián A. Balanta S. | Involucrado | Docente de la asignatura DCIU; orientación y evaluación académica. |
| Participantes de pruebas | Involucrado | No se registraron participantes ni consentimientos en esta versión. |
| Cliente / representante de JANZU | Involucrado | No informado; no se atribuye validación externa. |

#### 1.3.8 Restricciones y supuestos

- El prototipo se ejecuta en Laragon y está publicado en Railway; el dominio es de demostración académica.
- Los nombres, precios e inventario iniciales son datos de demostración; no representan compromisos comerciales.
- El desarrollo está condicionado por el plazo académico y el equipo indicado en la portada.
- No se realiza cobro ni despacho dentro de la aplicación.
- El administrador inicial se habilita manualmente modificando el rol de una cuenta; no hay creación pública de cuentas administradoras.
- La privacidad de usuarios reales exige autorización, uso mínimo de datos y eliminación de información de prueba al cerrar la evaluación.
- La compatibilidad con navegadores y la conformidad de accesibilidad se deben declarar únicamente después de ejecutar las pruebas definidas en la etapa 4.

#### 1.3.9 Objetivo general

Diseñar, implementar y validar un prototipo de tienda web de gorras que permita descubrir el catálogo y registrar pedidos mediante una interfaz adaptable, accesible y con contenido claro para sus usuarios.

### 1.4 Comunicación interna y externa

| Canal | Uso | Responsable | Evidencia |
|---|---|---|---|
| Correo institucional | Entregas y comunicaciones con el docente indicado en la guía. | Jhan Gomez, Antonella Insuasti y Juan Daniel (responsabilidad compartida). | No se adjuntó registro de envío en esta memoria. |
| Reunión presencial o virtual | Revisión de requisitos, decisiones y avances del equipo. | Jhan Gomez, Antonella Insuasti y Juan Daniel (responsabilidad compartida). | No se adjuntaron actas de reunión. |
| Repositorio GitHub | Control y revisión del código; no usar para contraseñas ni datos personales reales. | Jhan Gomez, Antonella Insuasti y Juan Daniel (responsabilidad compartida). | https://github.com/gomezjhan-spec/Janzu |
| Canal acordado con participantes | No se realizaron invitaciones para esta versión. | Jhan Gomez, Antonella Insuasti y Juan Daniel. | No hay consentimientos ni notas de participantes adjuntos. |

Se eligen canales institucionales para evaluaciones y entregas formales, reuniones con acta para conservar decisiones, y Git para auditar cambios del código.

### 1.5 Cronograma de referencia

El cronograma siguiente es una referencia de ocho semanas; no se suministraron las fechas reales del calendario académico. Los responsables del equipo están identificados en la sección 1.1.6.

| Actividad | S1 | S2 | S3 | S4 | S5 | S6 | S7 | S8 |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| Planeación, alcance y perfiles | X |  |  |  |  |  |  |  |
| Revisión de documentos e investigación | X | X |  |  |  |  |  |  |
| Requisitos, historias y casos de uso |  | X | X |  |  |  |  |  |
| Arquitectura, modelo de datos y wireframes |  |  | X | X |  |  |  |  |
| Diseño de contenido y accesibilidad |  |  | X | X | X |  |  |  |
| Desarrollo e integración |  |  |  | X | X | X |  |  |
| Pruebas funcionales, de enlaces y dispositivos |  |  |  |  |  | X | X |  |
| Evaluación de usabilidad y ajustes |  |  |  |  |  |  | X | X |
| Manuales, anexos y entrega final |  |  |  |  |  |  | X | X |

## 2. Diseño e investigación de contenido

### 2.1 Ciclo de vida

Se adopta un ciclo iterativo e incremental. Cada incremento entrega una parte verificable: primero navegación y catálogo; luego cuenta, bolsa y pedido; después administración, seguridad y documentación. Al cierre de cada incremento se revisan requisitos, contenido, interfaz, funcionamiento y defectos. Los cambios de alcance se registran con fecha y motivo.

### 2.2 Investigación y revisión documental

La guía DCIU, el código PHP, el esquema SQL y la evidencia técnica existente se revisaron como fuentes documentales. Se preparó un protocolo de tareas; no se realizaron entrevistas ni sesiones con participantes humanos para esta versión.

**Estado de evidencia:** no se realizaron entrevistas, encuestas ni pruebas con participantes; tampoco se aportaron consentimientos. Las capturas y verificaciones técnicas de escritorio, tableta y móvil documentan el comportamiento del sistema, pero no se presentan como opiniones o resultados de usuarios.

**Preguntas de investigación**

1. ¿Qué información necesita una persona para decidir si una gorra le sirve?
2. ¿Cómo espera encontrar una pieza entre varias categorías y precios?
3. ¿Qué le genera confianza antes de registrar un pedido?
4. ¿Qué términos usa para describir talla, ajuste, material y estado del pedido?
5. ¿Qué barreras experimenta al comprar desde un teléfono o con teclado?

**Guion breve de entrevista**

- Cuéntame la última vez que buscaste una gorra o un accesorio en línea.
- ¿Qué información revisaste antes de decidirte?
- ¿Qué te hizo continuar o abandonar la compra?
- ¿Qué esperas ver al añadir un producto a la bolsa?
- ¿Qué esperas que ocurra al confirmar un pedido?
- ¿Hay algo de la experiencia que sea difícil de leer, entender o usar?

**Registro de entrevistas:** no hay sesiones humanas registradas en esta entrega; no se consignan participantes, consentimientos, citas ni hallazgos inventados.

**Revisión de documentos realizada:** guía de proyecto DCIU y estructura entregada de la aplicación (páginas PHP, hojas CSS/JS, SQL de instalación, migraciones y pruebas). La guía del curso se usa para ordenar esta memoria y su lista de comprobación.

### 2.3 Especificación de requisitos de software

Prioridades: **Alta** = esencial para el flujo principal; **Media** = aporta gestión o claridad; **Baja** = mejora que no bloquea el flujo de compra.

#### 2.3.1 Requisitos funcionales

| ID | Funcionalidad | Descripción verificable | Usuario | Tipo |
|---|---|---|---|---|
| RF01 | Explorar inicio | Mostrar propuesta de marca, acceso a colecciones y productos destacados activos. | Visitante / cliente | Esencial |
| RF02 | Consultar catálogo | Listar productos activos y paginar resultados. | Visitante / cliente | Esencial |
| RF03 | Buscar y filtrar | Buscar por texto y filtrar por categoría, precio y disponibilidad; ordenar por destacados, recientes, precio o nombre. | Visitante / cliente | Esencial |
| RF04 | Ver producto | Presentar nombre, imagen, descripción, precio, categoría y stock disponible. | Visitante / cliente | Esencial |
| RF05 | Gestionar bolsa | Añadir, cambiar cantidad y quitar productos; limitar unidades al stock y recalcular totales. | Visitante / cliente | Esencial |
| RF06 | Crear cuenta | Registrar nombre, correo, contraseña y datos de contacto validados; rechazar correos duplicados. | Visitante | Esencial |
| RF07 | Acceder y recuperar la cuenta | Iniciar sesión, salir con acción protegida y solicitar un enlace de restablecimiento de un solo uso; el correo requiere configuración SMTP. | Cliente / administrador | Esencial |
| RF08 | Registrar pedido | Exigir una cuenta, dirección y teléfono válidos; guardar pedido y líneas en una transacción y descontar el inventario disponible. | Cliente | Esencial |
| RF09 | Consultar cuenta e historial | Consultar pedidos propios, actualizar perfil y cambiar contraseña verificando la actual. | Cliente | Esencial |
| RF10 | Enviar consulta | Validar y guardar nombre, correo, asunto y mensaje desde el formulario de contacto. | Visitante / cliente | Media |
| RF11 | Mantener productos | Crear y actualizar productos, categoría, precio, stock, color, estado, destacado e imagen; ocultar/activar un producto. | Administrador | Esencial |
| RF12 | Gestionar pedidos | Consultar pedidos y cambiar estado; cancelar devuelve inventario una sola vez, y reabrir valida stock disponible. | Administrador | Esencial |
| RF13 | Consultar clientes | Ver cuentas con rol cliente y datos de actividad resumidos. | Administrador | Media |
| RF14 | Gestionar mensajes | Consultar mensajes recibidos y marcar un mensaje como leído. | Administrador | Media |
| RF15 | Proteger operaciones | Validar CSRF en acciones de escritura y limitar rutas administrativas por rol. | Sistema | Esencial |

#### 2.3.1.1 Clasificación y detalle de requisitos

| ID | Nombre | Descripción / criterios principales | Prioridad |
|---|---|---|---|
| RF01 | Inicio editorial | El inicio orienta a tienda, categorías e información institucional; sólo muestra productos activos. | Alta |
| RF02 | Catálogo paginado | La lista respeta estado activo y la página elegida; una página vacía ofrece volver a explorar. | Alta |
| RF03 | Búsqueda, filtros y orden | Combina filtros válidos y conserva los criterios al pasar de página; ignora valores de orden no permitidos. | Alta |
| RF04 | Detalle de producto | Si el id no existe o el producto está inactivo, informa que no está disponible y ofrece volver al catálogo. | Alta |
| RF05 | Bolsa | Conserva la selección en sesión; para producto agotado o cantidad superior al stock informa el límite y no crea unidades inválidas. | Alta |
| RF06 | Registro | Normaliza entradas, valida formato de correo y longitud de contraseña; los errores se muestran junto al campo. | Alta |
| RF07 | Acceso y salida | Verifica hashes de contraseñas; tras autenticar regenera la sesión y conserva rol y cuenta; las acciones de escritura requieren token. | Alta |
| RF08 | Pedido | Requiere usuario autenticado, dirección de mínimo 8 caracteres, teléfono y bolsa no vacía; bloquea productos, valida stock y confirma todo junto o revierte todo. | Alta |
| RF09 | Cuenta | El cliente sólo consulta sus pedidos; cambio de contraseña pide contraseña actual, coincidencia y longitud mínima establecida en interfaz. | Alta |
| RF10 | Contacto | Valida campos y persiste en tabla `mensajes`; confirma recepción sin exponer error SQL ni datos internos. | Media |
| RF11 | Administración de catálogo | Sólo rol `admin`; valida categoría y precio/stock; archivo se limita a JPG, PNG o WEBP hasta 2 MB. | Alta |
| RF12 | Administración de pedidos | Las transiciones se confirman con control transaccional de inventario; cancelación repetida no reintegra stock dos veces. | Alta |
| RF13 | Administración de clientes | El panel consulta rol cliente; no expone contraseña ni permite consultar cuentas fuera del permiso administrativo. | Media |
| RF14 | Mensajes | El panel presenta información recibida y permite cambiar `leido`; escritura con POST protegido por CSRF. | Media |
| RF15 | Controles de seguridad | Todas las salidas se escapan, consultas se preparan, formularios de escritura incluyen token CSRF y el panel verifica privilegio. | Alta |

### 2.3.2 Requisitos no funcionales

Las cifras de tiempo siguientes son objetivos de diseño y deben medirse en una prueba con base y equipo documentados; no se presentan como rendimiento ya medido.

| Código / atributo | Requisito verificable |
|---|---|
| RNF01 Usabilidad | Una persona que use tiendas web debería completar búsqueda, filtro y añadir a la bolsa en menos de 3 minutos durante una sesión guiada, sin asistencia. Registrar tiempo y errores. |
| RNF02 Claridad de contenido | Etiquetas, instrucciones y errores deben estar en español claro, nombrar el campo o la acción y sugerir un paso de recuperación. |
| RNF03 Confiabilidad | La creación de pedido y ajuste de stock se confirman o revierten juntos; no debe quedar un pedido parcial por error de base de datos. |
| RNF04 Integridad | Un pedido no puede descontar más unidades que el stock disponible. La cancelación reintegra unidades una vez. |
| RNF05 Seguridad | Contraseñas almacenadas como hash; consultas PDO preparadas; tokens CSRF en escritura; rol admin requerido para panel; salida HTML escapada. |
| RNF06 Privacidad | Recopilar sólo nombre, correo, teléfono y dirección necesarios para cuenta/pedido; usar datos ficticios en demostración y retirar datos de pruebas. |
| RNF07 Eficiencia | Objetivo local: 95 % de solicitudes de páginas públicas con 1000 productos de prueba en menos de 2 s en el equipo de referencia; medir con caché y versión documentadas. |
| RNF08 Capacidad | Prototipo académico validado con una instancia local y catálogo de muestra; concurrencia de producción no está certificada. Como objetivo de prueba, validar 10 sesiones de lectura concurrentes sin error HTTP. |
| RNF09 Portabilidad | El mismo código debe ejecutarse en Laragon para Windows con PHP 8.0+ y MySQL/MariaDB compatibles, sin rutas absolutas al directorio personal. |
| RNF10 Mantenibilidad | Configuración local fuera de Git; funciones comunes en `includes/`; SQL de instalación separado de migraciones numeradas; instrucciones para respaldo y actualización. |
| RNF11 Soportabilidad | La instalación debe poder completarse con el README; registrar error, página, paso y hora para reproducir incidentes; las respuestas no deben mostrar stack traces a usuario final. |
| RNF12 Operatividad | Aplicación detrás de Apache; base de datos InnoDB; en despliegue real usar HTTPS, usuario SQL de privilegio mínimo, respaldos probados y registro de errores protegido. |
| RNF13 Accesibilidad | Objetivo de diseño: cubrir principios WCAG 2.2 nivel AA para etiquetas, teclado, foco visible, contraste y reflujo; declarar conformidad sólo tras evaluación manual y automática completa. |
| RNF14 Compatibilidad | Probar en Chrome, Edge y Firefox actualizados y en vistas de 1440 px, 768 px y 390 px; anotar dispositivo, versión y resultado real. |

### 2.4 Usuarios y roles

#### 2.4.1 Visitante

Persona sin sesión autenticada. Puede explorar páginas públicas, buscar y filtrar el catálogo, consultar productos, preparar la bolsa y enviar un mensaje. Para crear un pedido, la interfaz le solicita iniciar sesión o registrarse.

#### 2.4.2 Cliente

Persona con cuenta autenticada. Puede completar el pedido, consultar su historial, editar su nombre y datos de contacto y cambiar la contraseña. Sólo puede consultar sus propios pedidos.

#### 2.4.3 Administrador

Persona autenticada con rol `admin`, habilitada por el responsable de base de datos. Puede usar el panel para mantener productos, revisar pedidos, consultar clientes, ver mensajes y marcar mensajes como leídos. El rol no se concede mediante registro público.

#### 2.4.4 Responsable de operación

Rol organizativo del proyecto, no rol separado de la aplicación. Revisa que el catálogo de demostración esté actualizado, que los datos de cuenta sean ficticios durante la evaluación y que los pedidos de prueba se limpien sólo después de respaldarlos.

### 2.5 Diagrama de casos de uso

#### 2.5.1 Diagrama general

```mermaid
flowchart LR
  V[Visitante] --> U1((Explorar tienda))
  V --> U2((Buscar y filtrar catálogo))
  V --> U3((Consultar producto))
  V --> U4((Gestionar bolsa))
  V --> U5((Registrarse / iniciar sesión))
  V --> U6((Enviar consulta))
  C[Cliente] --> U4
  C --> U7((Crear pedido))
  C --> U8((Consultar historial))
  C --> U9((Actualizar cuenta))
  A[Administrador] --> U10((Gestionar catálogo))
  A --> U11((Gestionar pedidos e inventario))
  A --> U12((Consultar clientes))
  A --> U13((Gestionar mensajes))
  U7 -. requiere .-> U5
  U11 -. protegido por rol .-> A
```

#### 2.5.2 Subsistemas específicos

**Catálogo y compra:** explorar → filtrar → consultar detalle → añadir unidades → revisar bolsa → autenticarse → completar dirección y teléfono → crear pedido → recibir confirmación y consultar el estado. Si el stock no alcanza, el sistema informa la cantidad disponible y conserva un estado coherente.

**Administración:** iniciar sesión como administrador → abrir tablero → elegir productos, pedidos, clientes o mensajes → validar formulario → confirmar cambio → actualizar tablero. La transición que afecta inventario se procesa en transacción y bloquea stock insuficiente.

Los diagramas específicos son una descomposición de los flujos del diagrama general; los nombres de casos coinciden con los requisitos RF.

### 2.6 Historias de usuario

| ID / peso | Historia | Flujo principal | Criterios de aceptación |
|---|---|---|---|
| HU01 / 5 | Como visitante, quiero crear una cuenta para guardar mis datos y registrar pedidos. | Abrir registro → diligenciar campos → enviar → cuenta creada o errores asociados a campos. | A1: correo válido y único crea cuenta cliente. A2: correo duplicado muestra solución sin crear registro. A3: contraseña menor a 10 caracteres se rechaza. |
| HU02 / 5 | Como cliente, quiero iniciar y cerrar sesión para acceder a mis funciones de manera segura. | Abrir acceso → ingresar correo y clave → validar → entrar; salir desde acción POST. | A1: credenciales válidas abren cuenta. A2: inválidas muestran mensaje genérico, no revelan qué cuenta existe. A3: la salida termina la sesión. A4: cuenta cliente no abre administración. |
| HU03 / 5 | Como visitante, quiero encontrar una gorra por nombre, categoría, precio o disponibilidad. | Abrir tienda → elegir filtros/orden → revisar resultados/paginación. | A1: los filtros combinados devuelven resultados que cumplen todos. A2: orden muestra secuencia solicitada. A3: búsqueda sin coincidencias muestra estado vacío y forma de limpiar filtros. |
| HU04 / 5 | Como visitante, quiero ver los detalles de una gorra y añadirla a la bolsa. | Abrir tarjeta → revisar detalle → indicar unidades → añadir. | A1: detalle presenta nombre, imagen alternativa, precio y stock. A2: unidades válidas actualizan contador y subtotal. A3: agotado o cantidad superior a stock no se puede añadir. |
| HU05 / 5 | Como cliente, quiero confirmar un pedido para que la tienda registre los productos elegidos. | Revisar bolsa → ingresar dirección y teléfono → confirmar → ver mensaje y pedido en historial. | A1: bolsa vacía no crea pedido. A2: teléfono/dirección inválidos producen mensaje claro. A3: si stock cambia antes del envío, no hay pedido parcial ni stock negativo. A4: pedido correcto aparece con total e ítems correctos. |
| HU06 / 4 | Como cliente, quiero revisar mis datos y pedidos para conocer el estado de mis compras. | Abrir cuenta → ver perfil o pedidos → actualizar datos o cambiar contraseña. | A1: se muestran sólo pedidos de la cuenta autenticada. A2: cambio de perfil guarda los campos válidos. A3: contraseña nueva requiere verificar la actual y confirmar coincidencia. |
| HU07 / 3 | Como visitante, quiero enviar una consulta para recibir orientación sobre la tienda. | Abrir contacto → completar campos → enviar → recibir confirmación. | A1: correo inválido o campos obligatorios vacíos se rechazan. A2: mensaje válido queda visible en administración. A3: texto introducido no se ejecuta como HTML. |
| HU08 / 5 | Como administrador, quiero crear, actualizar y ocultar productos para mantener el catálogo vigente. | Entrar como admin → catálogo → editar campos/subir imagen → guardar. | A1: rol cliente recibe acceso denegado. A2: datos válidos se guardan y aparecen en catálogo si activo. A3: archivo distinto a JPG/PNG/WEBP o mayor a 2 MB se rechaza. |
| HU09 / 5 | Como administrador, quiero cambiar estados de pedidos y mantener el inventario consistente. | Abrir pedido → elegir estado → confirmar cambio. | A1: cancelación reintegra stock sólo una vez. A2: reabrir pedido valida existencias. A3: envío/entrega no se cancelan por un estado no permitido. A4: fallos revierten el cambio completo. |
| HU10 / 3 | Como administrador, quiero revisar clientes y consultas para responder desde el canal operativo. | Abrir sección → consultar lista → marcar mensaje leído. | A1: el panel sólo muestra sus datos permitidos. A2: el mensaje marcado cambia de estado una vez. A3: una persona no administradora no accede a la sección. |

### 2.7 Diagrama de clases y modelo conceptual

La aplicación actual usa PHP procedural y funciones compartidas, no clases de dominio. El siguiente diagrama representa las entidades conceptuales y relaciones de persistencia, no una afirmación de que existan clases PHP con estos nombres.

```mermaid
classDiagram
  class Usuario { +id; +nombre; +email; +password_hash; +telefono; +direccion; +rol; +creado }
  class Categoria { +id; +nombre; +slug; +descripcion }
  class Producto { +id; +categoria_id; +nombre; +descripcion; +precio; +stock; +color; +destacado; +activo; +imagen }
  class Pedido { +id; +usuario_id; +total; +estado; +direccion; +telefono; +creado }
  class PedidoItem { +id; +pedido_id; +producto_id; +cantidad; +precio_capturado }
  class Mensaje { +id; +nombre; +email; +asunto; +mensaje; +leido; +creado }
  Categoria "1" --> "0..*" Producto : clasifica
  Usuario "1" --> "0..*" Pedido : realiza
  Pedido "1" *-- "1..*" PedidoItem : contiene
  Producto "1" --> "0..*" PedidoItem : aparece en
```

**Reglas de datos:** `usuarios.email` es único; `productos.categoria_id` refiere a categorías; pedidos pertenecen a usuarios; cada línea conserva el precio aplicado en el momento de compra; InnoDB mantiene relaciones y transacciones; mensajes no requieren cuenta.

### 2.8 Herramientas y tecnologías

| Tecnología | Uso | Versión / condición |
|---|---|---|
| PHP | Lógica de páginas y formularios. | 8.0+; se recomienda usar la versión configurada en Laragon y registrarla en pruebas. |
| PDO MySQL | Consultas preparadas, transacciones y conexión SQL. | Extensión `pdo_mysql` activa. |
| MySQL / MariaDB | Datos persistentes y motor transaccional. | MySQL 5.7+ o MariaDB 10.3+; tablas InnoDB. |
| Apache / Laragon | Servidor local y entorno de demostración. | Configuración local descrita en README. |
| HTML5 / CSS | Estructura semántica y estilos adaptables. | Sin framework UI externo. |
| JavaScript | Menú móvil, bolsa lateral y mejoras de interacción. | Degradación funcional apoyada por formularios HTML. |
| HeidiSQL | Importar SQL y administrar base local. | Herramienta de administración. |
| Git / GitHub | Versionamiento y colaboración. | Nunca almacenar credenciales en el repositorio. |

### 2.9 Arquitectura de información

```text
Inicio
├── Tienda
│   ├── Colección / categorías
│   ├── Búsqueda, filtros y orden
│   └── Producto
│       └── Añadir a bolsa
├── Tu bolsa
│   └── Crear pedido (requiere sesión)
├── Nosotros
├── Contacto
├── Entrar
│   ├── Crear cuenta
│   └── Mi cuenta
│       ├── Mis datos / contraseña
│       └── Mis pedidos
└── Panel (sólo administrador)
    ├── Resumen
    ├── Productos
    ├── Pedidos
    ├── Clientes
    └── Mensajes
```

La navegación mantiene enlaces principales de tienda, marca y contacto; cuenta y bolsa se presentan como acciones del encabezado. El menú cambia a control accesible en pantallas pequeñas. Las rutas administrativas sólo se ofrecen al rol autorizado.

### 2.10 Diseño de interfaz gráfica

El diseño usa marfil, negro tinta, arena y gris; Georgia para títulos y una sans serif para lectura. La navegación incorpora iconos SVG lineales y pequeños junto a las etiquetas de colección, categorías, cuenta, bolsa, panel, perfil, pedidos y administración; usan `currentColor`, mantienen los nombres visibles y se marcan como decorativos para no repetirlos con lector de pantalla. Las acciones superiores agrupan cerrar sesión, cuenta, panel y bolsa; el cierre queda separado por un divisor y el grupo se compacta en pantallas estrechas. El encabezado, la bolsa lateral, las tarjetas y los formularios mantienen etiquetas y acciones consistentes. La jerarquía prioriza imagen, nombre, precio y acción de compra. En móvil, navegación y contenido se reorganizan; CSS define puntos de adaptación en 1000, 760 y 480 px. Los estados usan texto además del color.

### 2.11 Planificación de interfaces UI/UX

| Interfaz | Propósito y contenido | Acción principal | Estado o ayuda |
|---|---|---|---|
| Inicio | Presentar la marca, colecciones y productos destacados. | Explorar colección. | Mensaje de marca y atajos a categorías. |
| Tienda | Buscar, filtrar, ordenar y paginar productos. | Ver producto / añadir. | Estado vacío con salida para limpiar o volver. |
| Producto | Describir producto, precio, imagen y existencia. | Añadir unidades. | Límite de cantidad y agotado identificables. |
| Bolsa lateral | Confirmar rápidamente artículos y subtotal. | Revisar bolsa. | Anuncio accesible de actualización y opción de cerrar. |
| Bolsa | Cambiar cantidades, revisar total y datos de entrega. | Crear pedido. | Requiere sesión; validación junto al campo. |
| Registro / acceso | Crear cuenta, iniciar sesión y solicitar recuperación de contraseña. | Crear cuenta / entrar / recuperar. | Errores específicos; el envío del enlace requiere SMTP. |
| Mi cuenta | Editar perfil, cambiar contraseña y revisar pedidos. | Guardar cambios. | Mensaje de resultado y rutas propias. |
| Contacto | Recibir nombre, correo, asunto y mensaje. | Enviar consulta. | Confirmación o error claro sin borrar entradas útiles. |
| Administración | Mantener productos, estados, clientes y mensajes. | Guardar / actualizar. | Restricción de rol y confirmación de cambios. |

### 2.12 Diseño del contenido de interfaz de usuario

#### 2.12.1 Investigación de usuarios

El perfil inicial de diseño es una hipótesis de trabajo: personas que comparan gorras desde teléfono o escritorio y necesitan saber estilo, precio, disponibilidad y pasos del pedido. La hipótesis debe validarse con entrevistas reales descritas en 2.2. Registrar número de personas, contexto, preguntas, hallazgos y cambios de diseño; no presentar este perfil como resultado estadístico.

#### 2.12.2 Consideraciones de contenido

- Poner nombre, precio, descripción y disponibilidad cerca de la acción de compra.
- Usar nombres de categorías comprensibles y no sólo códigos internos.
- Informar pronto que el pedido no se paga en línea y que envío/pago se acuerdan externamente.
- Conservar filtros al navegar páginas de resultados.
- Explicar por qué se solicita cada dato de entrega y limitar su captura a lo necesario.
- Usar instrucciones breves, etiquetas persistentes y mensajes asociados al campo con error.

#### 2.12.3 Principios de usabilidad de Jakob Nielsen

| Principio | Aplicación en JANZU |
|---|---|
| Visibilidad del estado | Contador, notificación de bolsa, disponibilidad y estado de pedido. |
| Relación con el mundo real | “Tu bolsa”, “Unidades”, “Dirección de entrega” y “Mis pedidos”. |
| Control y libertad | Cambiar o quitar unidades; cerrar bolsa lateral; volver al catálogo. |
| Consistencia y estándares | Navegación, formularios, botones y mensajes se repiten con el mismo significado. |
| Prevención de errores | Límite de cantidad por stock, confirmación de formulario y validación de campos. |
| Reconocimiento | Precio, disponibilidad, filtros elegidos y datos de perfil visibles. |
| Flexibilidad y eficiencia | Filtros combinables, orden, bolsa lateral y búsqueda. |
| Diseño minimalista | Paleta contenida, jerarquía editorial y contenido priorizado por tarea. |
| Ayuda ante errores | Mensaje explica el problema y una acción posible, por ejemplo reducir unidades. |
| Ayuda y documentación | Instrucciones de compra y manual del sistema anexos a esta entrega. |

#### 2.12.4 Características de inclusión

El prototipo contempla lenguaje español, etiquetas ligadas a campos, jerarquía semántica, texto alternativo de imágenes, control de teclado, foco visible, mensajes anunciables, menú móvil con estado `aria-expanded` y respeto por `prefers-reduced-motion`. La apariencia adaptable se implementa con CSS. Esto no prueba por sí mismo conformidad WCAG 2.2 AA; la etapa 4 define las verificaciones manuales y automáticas pendientes.

#### 2.12.5 Voz y adaptación del tono

**Voz estable:** serena, cercana, segura, breve e incluyente.  
**Tono:** informativo en catálogo; cálido en bienvenida; directo y respetuoso ante errores; preciso en pagos, datos y administración.  
**Evitar:** urgencia falsa, culpa, tecnicismos, promesas de envío o pago no soportadas y lenguaje que presuponga género.

| Contexto | Ejemplo de contenido |
|---|---|
| Descubrimiento | “Diseño para llevar todos los días”. |
| Acción | “Añadir a la bolsa”. |
| Confirmación | “Tu pedido quedó registrado. El pago y el envío se coordinan antes del despacho”. |
| Error recuperable | “Solo quedan 2 unidades. Ajusta la cantidad para continuar”. |
| Sin resultados | “No encontramos gorras con esos filtros. Prueba con otra categoría o limpia la búsqueda”. |

#### 2.12.6 Manual de estilo de redacción UX

1. Escribir en español latinoamericano, con tildes y signos correctos.
2. Preferir verbos concretos en botones: “Guardar”, “Entrar”, “Crear pedido”.
3. Usar “tú” de forma consistente y respetuosa; no infantilizar ni culpabilizar.
4. Mantener nombres de navegación breves y reconocer primero el destino.
5. En errores, describir qué pasó y cómo continuar; evitar “error desconocido” si hay una explicación segura.
6. No prometer pagos, despachos, tiempos ni devoluciones que el prototipo no gestione.
7. Presentar precios en pesos colombianos con separador legible y disponibilidad en unidades reales.
8. Usar mayúsculas en nombres propios y siglas; evitar títulos enteros en mayúsculas en mensajes.
9. No comunicar estado sólo con color; acompañarlo con texto.
10. Probar las frases con personas usuarias antes de declarar que son comprendidas.

#### 2.12.7 Microcopias, navegación y etiquetado

| Elemento | Etiqueta recomendada |
|---|---|
| Navegación | Inicio · Tienda · Nosotros · Contacto |
| Cuenta | Entrar · Crear una cuenta · Mi cuenta · Mis pedidos |
| Catálogo | Buscar · Categoría · Precio desde · Precio hasta · Disponibles ahora · Ordenar por |
| Producto | Ver producto · Añadir · Unidades · Agotado |
| Bolsa | Tu bolsa · Seguir explorando · Revisar bolsa · Crear pedido · Quitar producto |
| Administración | Resumen · Productos · Pedidos · Clientes · Mensajes |
| Confirmación | Pedido registrado · Cambios guardados · Consulta recibida |

#### 2.12.8 Formularios, errores y confirmaciones

Los formularios usan etiqueta visible, formato adecuado (`email`, `tel`, `password`), límites de longitud cuando se conocen y validación del servidor. Un mensaje de error se ubica junto al campo y se marca con una región accesible. La respuesta no incluye SQL, rutas internas ni credenciales. Ejemplos: “Escribe un correo con formato nombre@dominio.com”; “La contraseña actual no coincide. Revísala e inténtalo de nuevo”; “No hay existencias suficientes para esa cantidad”. Los mensajes deben probarse con un lector de pantalla y en móvil.

#### 2.12.9 Instrucciones y textos extensos

**Cómo hacer un pedido:** elige una categoría o usa búsqueda; abre una gorra para revisar detalles; añade las unidades disponibles; revisa la bolsa y ajusta cantidades; inicia sesión o crea una cuenta; completa dirección y teléfono; confirma el pedido. La aplicación registra el pedido y reserva unidades. El pago y el envío se coordinan con la tienda fuera del prototipo.

**Cómo contactar:** completa nombre, correo, asunto y mensaje. Revisa la confirmación en pantalla. El mensaje queda en el panel de administración; el prototipo no envía una respuesta automática por correo.

**Ayuda para administración:** usa el panel únicamente con una cuenta autorizada. Antes de editar un pedido verifica el número y el estado. Antes de una actualización de base, realiza respaldo. No copies contraseñas o datos personales al repositorio.

### 2.13 Diseño de interfaz gráfica

#### 2.13.1 Bocetos iniciales

Los bocetos se representan como diagramas de estructura, no como captura de la interfaz final. Sirven para acordar jerarquía y flujo antes de revisar fotografías, tamaños y contenido real. La jerarquía conserva el encabezado, el objetivo de página, el contenido principal y la acción siguiente.

#### 2.13.2 Wireframes y mockups

El mockup de escritorio debe mostrar encabezado fijo, bloque editorial principal, acceso a colección y grilla de productos. El de catálogo debe reservar filtros antes de resultados; en móvil el menú se colapsa y filtros y tarjetas se ordenan en una columna legible. La bolsa lateral se abre desde el contador y deja una ruta clara hacia la página completa de bolsa. Adjuntar capturas reales de 1440, 768 y 390 px después de abrir el sistema local y anotar navegador y fecha.

![Wireframe de referencia para inicio y catálogo en escritorio y móvil](figuras/wireframes.png)

## 3. Desarrollo

### 3.1 Casos de uso implementados

Los casos de uso de compra se relacionan con RF01–RF10; el panel se relaciona con RF11–RF15. Formularios POST protegidos por CSRF implementan acciones de escritura. La navegación pública y la administración comparten componentes de cabecera, pie, mensajes y funciones de sesión.

### 3.2 Diseño de base de datos

La base `janzu` incluye las tablas `usuarios`, `categorias`, `productos`, `pedidos`, `pedido_items` y `mensajes`. Los pedidos y sus líneas se relacionan por claves foráneas; los productos pertenecen a categoría; un pedido se asocia con usuario; una línea registra cantidad y precio al momento de pedido. El SQL de instalación evita `DROP TABLE`; las migraciones numeradas se usan para ampliar una base existente.

**Archivos de implementación:** `database/janzu.sql`, `database/migrations/001_catalogo_y_consultas.sql`, `database/migrations/002_textos_catalogo.sql` y `database/migrations/003_imagen_morada_street.sql`. El producto `Morada Street` usa la foto local `assets/img/productos/morada-street.png`. Para una base existente, respaldar primero y aplicar sólo las migraciones indicadas en el README; no reimportar el SQL de instalación sobre datos activos.

### 3.3 Codificación

| Área | Archivo principal | Responsabilidad |
|---|---|---|
| Experiencia pública | `index.php`, `tienda.php`, `producto.php`, `nosotros.php`, `contacto.php` | Inicio, búsqueda, catálogo, detalle e información de marca. |
| Compra | `carrito.php`, `includes/funciones.php` | Bolsa en sesión, validación de stock, registro transaccional y cálculo de importes. |
| Identidad y cuenta | `auth/`, `cliente/index.php` | Registro, acceso, salida, perfil, contraseña e historial. |
| Administración | `admin/index.php` | Productos, inventario, estados de pedido, clientes y mensajes. |
| Datos y configuración | `config/`, `database/` | Conexión PDO, SQL de instalación y migraciones seguras. |
| Componentes e interfaz | `includes/`, `assets/css/style.css`, `assets/js/app.js` | Cabecera, pie, sesión, seguridad, estilos adaptables e interacciones. |

Las consultas usan PDO; los valores de entrada se validan en servidor; el HTML se escapa antes de mostrarlo; contraseñas se guardan con funciones de hash de PHP; token CSRF protege escrituras; transacciones InnoDB agrupan operaciones de pedido e inventario.

### 3.4 Integración

La interfaz común carga los activos y controles compartidos. El catálogo consulta la base; la bolsa guarda ids y cantidades en sesión y vuelve a validar producto/stock desde base de datos; los pedidos se guardan junto con sus líneas; el administrador trabaja sobre las mismas tablas. Para instalar, seguir el README de Laragon. No versionar `config/database.local.php`, contraseñas o credenciales del hosting.

## 4. Pruebas

### 4.1 Módulos y casos de prueba

Ejecutar mutaciones de pedidos, stock y usuarios sólo en una base de prueba con respaldo. La matriz vigente de ejecución, con resultados observados y veredictos por escenario, es `tests/acceptance-checklist.md` (CP01–CP29). La siguiente tabla conserva la cobertura de diseño inicial; sus nombres de módulo no reemplazan los códigos de la matriz vigente.

| Módulo | Caso | Datos y precondición | Pasos | Resultado esperado |
|---|---|---|---|---|
| Catálogo | Búsqueda coincidente | Catálogo con al menos un producto cuyo nombre coincida. | Abrir tienda, buscar texto conocido, enviar. | Muestra coincidencias y mantiene texto de búsqueda. |
| Catálogo | Sin coincidencias | Texto que no aparece. | Buscar una cadena aleatoria. | Estado vacío claro; no hay error PHP/SQL; se puede limpiar filtro. |
| Catálogo | Filtros y paginación | Al menos 13 productos activos para varias páginas. | Aplicar categoría, precio, stock y orden; pasar página. | Conteo y orden coherentes; filtros se conservan. |
| Bolsa | Añadir una unidad | Producto activo con stock > 0 y token vigente. | Añadir desde tarjeta y desde detalle. | Contador y cantidades aumentan; permanece en el flujo. |
| Bolsa | Superar el stock | Producto con stock conocido. | Enviar cantidad mayor al disponible. | La operación se rechaza o limita; nunca muestra cantidad no disponible como confirmada. |
| Pedido | Cliente y dirección válidos | Cuenta cliente, bolsa disponible y datos de prueba. | Confirmar pedido y revisar historial/admin. | Pedido, líneas, total e inventario quedan sincronizados. |
| Pedido | Inventario insuficiente / fallo | Base aislada; reducir stock antes de confirmar o provocar error controlado. | Enviar pedido. | Se revierte la transacción; no hay pedido parcial ni stock negativo. |
| Cuenta | Registro duplicado | Correo existente en base de prueba. | Enviar registro con correo repetido. | Mensaje claro; no se duplica usuario. |
| Seguridad | Rol cliente abre admin | Sesión cliente válida. | Solicitar `admin/index.php`. | Acceso denegado o redirigido sin datos del panel. |
| Seguridad | Token CSRF ausente | Sesión de prueba. | Enviar POST sin token a una acción protegida. | Rechazo seguro; ningún dato cambia. |
| Admin | Cargar imagen permitida | Cuenta admin; JPG/PNG/WEBP válido de menos de 2 MB. | Subir en producto. | Imagen se almacena y se muestra asociada al producto. |
| Admin | Archivo no permitido | Cuenta admin; SVG/PDF o archivo >2 MB. | Intentar subir. | Rechazo y mensaje útil; no se sirve el archivo. |
| Pedidos | Cancelación repetida | Pedido pendiente, stock conocido. | Cancelar; repetir transición de cancelado. | Stock se devuelve una sola vez y queda el estado correcto. |
| Pedidos | Reapertura sin stock | Pedido cancelado; stock menor a las unidades requeridas. | Cambiar a estado activo. | Transición rechazada sin stock negativo ni cambio parcial. |
| Contacto | Mensaje válido | Campos con datos de prueba. | Enviar formulario y revisar admin. | Mensaje guardado y marcado inicialmente como no leído. |

**Ficha de ejecución por caso:** código, entorno, navegador, precondiciones, datos ficticios, pasos, resultado esperado y observado, veredicto y evidencia están registrados en `tests/acceptance-checklist.md`. Completar allí cualquier ejecución adicional para mantener una sola matriz de resultados.

#### 4.1.1 Pruebas automatizadas reproducibles

Desde la carpeta del proyecto y con PHP disponible, ejecutar:

```powershell
php tests/smoke.php
```

El script comprueba funciones comunes, escape de HTML, CSRF, formato de precios, contenido y coherencia de rutas/bolsa. Para análisis de sintaxis ejecutar:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

Registrar salida y versión de PHP con la entrega. Las pruebas automatizadas no sustituyen transacciones reales en base de prueba ni evaluación con personas.

#### 4.1.2 Registro de resultados de la revisión técnica

| Verificación | Resultado disponible | Límite |
|---|---|---|
| Sintaxis PHP | 20 archivos con PHP 8.3.31; 0 errores. | La sintaxis no sustituye pruebas de todos los entornos del curso. |
| `php tests/smoke.php` | `OK: 40 comprobaciones básicas pasaron.` | Pruebas locales de contratos, rutas, precios, formularios y seguridad. |
| Sintaxis JavaScript | `node --check assets/js/app.js`: aprobada. | No reemplaza pruebas con lector de pantalla. |
| Integración PHP/MySQL | 80 de 80 comprobaciones aprobadas en una copia temporal aislada de `database/janzu.sql`. Se probaron registro, permisos, límites de bolsa, pedido/inventario, paginación, contraseñas, formatos de imagen, perfil, contacto y panel. | Los datos fueron ficticios y la instancia de integración estuvo aislada de la base activa de Laragon. |
| Enlaces y recursos internos | 29 destinos revisados; 0 respuestas inesperadas. | La sesión anónima sólo ve las rutas públicas; las rutas privadas se comprobaron aparte con visitante/cliente. |
| Edge y reflujo | 15 capturas de cinco páginas/módulos a 1440 × 900, 768 × 1024 y 390 × 844, más tres vistas de la bolsa con producto; 18 PNG en total y sin desbordamiento horizontal en esas vistas. | No equivale a prueba de zoom real al 200 %. |
| W3C Nu Validator | Inicio, catálogo y detalle Morada Street: 0 errores y 0 advertencias cada uno. | El servicio respondió HTTP 503 para cinco rutas adicionales; teclado, contraste y lector de pantalla siguen sin revisión manual. |

La prueba de stock detectó y corrigió un mensaje insuficiente al limitar la cantidad pedida: ahora informa el producto y el máximo disponible, tanto al añadir como al editar. La comprobación posterior probó en una segunda base desechable el acceso administrativo, el alta y retiro de Morada Street en la bolsa, la creación del pedido y su aparición en la cuenta; también verificó el cambio de versión del CSS en la misma sesión. El registro más reciente está en `documentacion/Verificacion_Tecnica_2026-12-07.md` y `documentacion/evidencia/2026-12-07/`.

### 4.2 Validación de enlaces

En la revisión del 6 de diciembre se recorrieron 29 destinos internos de páginas y recursos: no hubo respuestas inesperadas. El registro está en `documentacion/evidencia/2026-12-06/enlaces.json`. Las páginas privadas se comprobaron separadamente con sesión anónima y de cliente; el panel administrativo se abrió con un usuario ficticio de la base temporal.

### 4.3 Validación de resolución

| Ancho de referencia | Uso | Verificaciones |
|---:|---|---|
| 1440 px | Escritorio | Encabezado, filtros, rejilla, bolsa lateral y panel no se recortan. |
| 768 px | Tableta | Navegación adaptable, productos y formularios mantienen lectura. |
| 390 px | Móvil | Menú, filtros, bolsa, acciones y errores no causan desplazamiento horizontal. |

Las quince capturas de la matriz y tres capturas adicionales de la bolsa con Morada Street están en `documentacion/evidencia/2026-12-06/`. El ancho del documento no superó el viewport en las quince comprobaciones. El 7 de diciembre se agregó una captura de la tarjeta Morada Street y otra de la validación vacía del registro, en `documentacion/evidencia/2026-12-07/`. El zoom real al 200 % y el reflujo de texto bajo ese zoom quedan sin medir.

### 4.4 Validación de navegadores

| Navegador objetivo | Estado a registrar |
|---|---|
| Microsoft Edge | 158.0.4370.45, 2026-12-06; inicio, catálogo filtrado, Morada Street, bolsa y panel en 1440 × 900, 768 × 1024 y 390 × 844; sin desbordamiento horizontal. |
| Google Chrome | No está instalado en el entorno; no probado. |
| Mozilla Firefox | No está instalado en el entorno; no probado. |

### 4.5 Validación de seguridad

Se verificó el acceso al panel con visitante, cliente y administrador ficticio; el rechazo de POST sin CSRF; el escape de texto HTML; las consultas preparadas; los errores de acceso y registro; los formatos y límites de carga de imágenes; la integridad de inventario al crear, cancelar y reabrir pedidos; y el aislamiento de pedidos por cliente. No se encontraron errores PHP ni stack traces visibles en el registro de la instancia de prueba. Las pruebas de escritura se realizaron con datos ficticios y una base temporal aislada, sin usar credenciales reales.

### 4.6 Evaluación del prototipo y test de usabilidad

**Estado de pruebas con personas:** no se realizaron sesiones con participantes para esta versión. Los tres nombres de la portada corresponden al equipo del proyecto; no se presentan como personas evaluadoras. Por esa razón no se reportan consentimiento, tasa de éxito sin ayuda, tiempos, dificultad percibida ni opiniones.

**Recorridos técnicos documentados:** las tareas siguientes se verificaron mediante pruebas de integración, solicitudes de la aplicación y capturas de interfaz. Confirman el funcionamiento visible y técnico de los recorridos; no miden la facilidad de uso observada en participantes.

| Tarea | Resultado técnico observado | Evidencia |
|---|---|---|
| Encontrar una gorra por categoría y precio | Filtro de Adultos, rango `$43.001–$50.000`, disponibilidad y menor precio devolvió 3 resultados válidos en orden ascendente. | `documentacion/Verificacion_Tecnica_2026-12-06.md`; `documentacion/evidencia/2026-12-06/` |
| Interpretar detalle, disponibilidad y precio | La tarjeta y el detalle de Morada Street mostraron fotografía, precio y disponibilidad del producto. | `documentacion/evidencia/2026-12-07/catalogo-tarjeta-morada-street.png` |
| Añadir unidades y revisar el subtotal | La bolsa mostró 2 unidades de Morada Street y subtotal `$102.000`; la prueba también verificó cierre con Escape y retorno del foco, en escritorio y móvil de 390 px. | `documentacion/evidencia/2026-12-06/interaccion-bolsa.json`; capturas de bolsa |
| Completar datos y crear un pedido | Se creó un pedido de prueba en una base aislada; el inventario pasó de 20 a 19 unidades. La revisión fue técnica y usó datos ficticios. | `documentacion/Verificacion_Tecnica_2026-12-07.md`; `documentacion/evidencia/2026-12-07/integracion-pedido-2026-12-07.json` |
| Consultar el historial del pedido | El pedido ficticio quedó visible en la cuenta de prueba después de su registro. | `documentacion/Verificacion_Tecnica_2026-12-07.md`; registro de integración del 7 de diciembre |

**Protocolo preparado para una evaluación con participantes:** invitar al menos a cinco personas voluntarias que representen usuarios potenciales, solicitar consentimiento y usar códigos anónimos. Proponer, sin enseñar los pasos, las cinco tareas de la tabla. Registrar por participante si completó cada tarea sin ayuda, tiempo, errores o retrocesos, dificultad percibida de 1 a 5 y comentario anónimo. No registrar nombres, correos ni otros datos innecesarios.

**Conclusión respaldada:** las evidencias disponibles muestran que los recorridos técnicos funcionan en los entornos capturados. No permiten concluir que una persona nueva los complete sin ayuda ni afirmar satisfacción o facilidad de uso. La evaluación con participantes debe documentarse aparte si se realiza.

## 5. Lanzamiento y mantenimiento

### 5.1 Plan de mantenimiento y actualizaciones

| Frecuencia / evento | Actividad | Responsable | Evidencia |
|---|---|---|---|
| Antes de actualizar | Exportar respaldo SQL y copiar archivos/configuración local protegida. | Administrador técnico: Jhan Gomez, Antonella Insuasti y Juan Daniel (responsabilidad compartida). | Nombre, fecha, tamaño y ubicación segura del respaldo. |
| En cada versión | Ejecutar migraciones pendientes de manera numerada; revisar log y conteos antes/después. | Administrador técnico: Jhan Gomez, Antonella Insuasti y Juan Daniel (responsabilidad compartida). | Migración, fecha, resultado y verificación. |
| Mensual o antes de demo | Revisar enlaces, permisos, catálogo, stock de muestra, errores PHP y estado del entorno. | Operación: Jhan Gomez, Antonella Insuasti y Juan Daniel (responsabilidad compartida). | Lista de comprobación firmada. |
| Al reportar defecto | Registrar ruta, pasos, resultado actual/esperado, versión y severidad; corregir y repetir el caso de prueba. | Responsable de desarrollo: Jhan Gomez, Antonella Insuasti y Juan Daniel (responsabilidad compartida). | Incidente y cambio asociado en Git. |
| Al cerrar la evaluación | Retirar cuentas, mensajes y direcciones ficticias que ya no se necesiten; archivar sólo evidencia anonimizada. | Responsable de datos: Jhan Gomez, Antonella Insuasti y Juan Daniel (responsabilidad compartida). | Lista de limpieza y respaldo del proyecto. |

Para actualizar una base existente, respaldar primero y seguir el README; no importar de nuevo el SQL de instalación sobre una base con datos de uso. El archivo `database/janzu.sql` es para instalaciones nuevas.

### 5.2 Documentación del usuario

**Comprar:** abre Tienda, busca o elige categoría, usa filtros, revisa la ficha y añade una cantidad disponible. Abre “Tu bolsa” para ajustar o quitar productos. Inicia sesión o crea cuenta, completa dirección y teléfono y selecciona “Crear pedido”. La confirmación significa que el pedido quedó registrado; el prototipo no cobra en línea ni confirma un transportador.

**Ver pedidos:** inicia sesión, abre “Mi cuenta” y selecciona “Mis pedidos”. Cada fila muestra número, fecha, total, artículos y estado disponible.

**Actualizar datos y contraseña:** en “Mi cuenta”, modifica nombre, teléfono o dirección y guarda. Para cambiar la contraseña conocida, escribe la contraseña actual y confirma la nueva. Si la olvidaste, selecciona “¿Olvidaste tu contraseña?” desde el acceso, escribe el correo de la cuenta y sigue el enlace de un solo uso que llegue al correo. La aplicación requiere configuración SMTP para enviar ese mensaje; sin ella, la solicitud no llegará a la bandeja de entrada.

**Enviar una consulta:** abre “Contacto”, completa los campos requeridos y envía. La confirmación indica que el mensaje fue guardado para revisión del equipo; no significa que se haya enviado un correo automático.

### 5.3 Manual del sistema

#### Instalación nueva en Laragon

1. Copiar la carpeta del proyecto a `C:\laragon\www\janzu`.
2. Iniciar Apache y MySQL en Laragon.
3. En HeidiSQL ejecutar `database/janzu.sql` para crear la base y cargar catálogo de muestra con la foto de Morada Street.
4. Abrir `http://localhost/janzu/` o `http://janzu.test/`.
5. Crear cuenta desde “Entrar” → “Crear una cuenta”.
6. Para una cuenta administradora local propia, ejecutar en HeidiSQL `UPDATE usuarios SET rol = 'admin' WHERE email = 'tu-correo@ejemplo.com';`, reemplazando el correo por la cuenta de prueba.
7. Cerrar y volver a iniciar sesión para que aparezca el panel.

#### Respaldo y configuración

Para actualizar una instalación existente, respaldar primero y ejecutar en orden las migraciones numeradas pendientes; ejecutar `003_imagen_morada_street.sql` para asociar la nueva foto sin reimportar `database/janzu.sql`. La conexión predeterminada del entorno Laragon apunta a `127.0.0.1`, base `janzu`, usuario `root`, contraseña vacía. Si difiere, establecer `JANZU_DB_HOST`, `JANZU_DB_NAME`, `JANZU_DB_USER`, `JANZU_DB_PASS` o crear `config/database.local.php` a partir del ejemplo. No subir ese archivo al repositorio.

#### Solución de problemas comunes

| Síntoma | Revisión inicial |
|---|---|
| La página no abre | Iniciar Apache/MySQL; comprobar URL y que la carpeta esté dentro de `www`. |
| Error al conectar base | Confirmar MySQL activo, nombre `janzu`, usuario, contraseña y extensión `pdo_mysql`. |
| Catálogo vacío | Confirmar que el SQL de instalación se ejecutó en base correcta y que hay productos activos. |
| No aparece el panel | Verificar rol `admin`, cerrar sesión y volver a entrar. |
| No acepta una foto | Usar JPG, PNG o WEBP menor o igual a 2 MB. |
| El pedido no se confirma | Verificar cuenta autenticada, dirección, teléfono, bolsa, stock y token del formulario. |
| Se actualizó una base existente | Aplicar migraciones, no reinicializarla; conservar el respaldo anterior. |

## Anexos y bibliografía

### Anexos de entrega

| Anexo | Archivo o evidencia |
|---|---|
| Código fuente | Carpeta completa del proyecto JANZU y repositorio Git. |
| Datos de entrega | Datos_de_Entrega_JANZU.docx, con los siete módulos y los dos recursos solicitados. |
| Acta de entrega | Acta_de_Entrega_JANZU.pdf, con módulos, enlaces, alcance y campos de firma. |
| Verificación técnica | Verificacion_Tecnica_2026-12-07.md complementa el registro del 6 de diciembre con pedido, bolsa, acceso admin, validación de registro y cambio de versión de CSS. |
| Base de datos | `database/janzu.sql` y carpeta `database/migrations/`. |
| Pruebas automatizadas | `tests/smoke.php` y salida de ejecución adjunta por el estudiante. |
| Casos manuales | `tests/acceptance-checklist.md` y sección 4 de este documento. |
| Entrevistas | No realizadas para esta versión; se conserva el guion de entrevista y no se inventan registros. |
| Capturas | Quince capturas Edge de inicio, catálogo, detalle, bolsa y administración en tres viewports, más tres vistas con Morada Street en la bolsa (`2026-12-06`); tarjeta y formulario de registro (`2026-12-07`). |
| Accesibilidad | W3C Nu sin errores en tres páginas; resultados adicionales de Nu no disponibles por HTTP 503. Revisión manual de teclado/contraste/lector de pantalla pendiente. |
| Entrega parcial | Ficha del módulo, requerimientos asociados, historia, flujo y evidencia capturada. |

### Bibliografía

- Balanta S., Julián A. *Proyecto del curso: Diseño de Contenido para Interfaces de Usuario*. Universidad del Valle, Sede Norte del Cauca. Guía entregada en el curso, s. f.
- Firth, Ashley. *Practical Web Inclusion and Accessibility: A Comprehensive Guide to Access Needs*. Apress, 2019.
- Hassan Montero, Yusef; Martín Fernández, Francisco J.; Iazza, Ghzala. “Diseño Web Centrado en el Usuario: Usabilidad y Arquitectura de la Información”. *Hipertext.net*, n.º 2, 2004.
- Nielsen, Jakob. “10 Usability Heuristics for User Interface Design”. Nielsen Norman Group. https://www.nngroup.com/articles/ten-usability-heuristics/
- PHP Group. *PHP Manual: PDO*. https://www.php.net/manual/en/book.pdo.php
- Project Management Institute. *Guía de los fundamentos para la dirección de proyectos (Guía del PMBOK)*. Quinta edición, 2013.
- W3C. *Web Content Accessibility Guidelines (WCAG) 2.2*. https://www.w3.org/TR/WCAG22/
- MySQL. *MySQL 8.0 Reference Manual: InnoDB Locking and Transaction Model*. https://dev.mysql.com/doc/refman/8.0/en/innodb-locking-transaction-model.html

## Matriz de correspondencia con la guía del curso

| Criterio de la guía | Sección de esta memoria | Estado de la evidencia |
|---|---|---|
| 1.1 Empresa desarrolladora: identidad, visión, portafolio, organigrama, proveedores, infraestructura y logros | 1.1 | Equipo y nombres registrados; responsabilidades compartidas. |
| 1.2 Cliente: empresa/marca, identidad y portafolio | 1.2 | Marca y sistema visual del prototipo descritos; razón social externa no afirmada. |
| 1.3 Problema, situación, justificación, alcance, involucrados, restricciones y objetivo | 1.3 | Documentado para el prototipo entregado. |
| 1.4 Comunicación y responsables | 1.4 | Equipo identificado; no se adjuntaron actas ni correos enviados. |
| 1.5 Cronograma / Gantt | 1.5 | Secuencia semanal lista; sustituir por calendario real del curso. |
| 2.1 Ciclo de vida | 2.1 | Definido como iterativo e incremental. |
| 2.2 Entrevistas y revisión documental | 2.2 | Guion y registro listos; entrevistas reales por realizar/anexar. |
| 2.3 Requisitos funcionales y clasificación | 2.3 | RF01–RF15 con descripción, rol, tipo y prioridad. |
| 2.3.2 Requisitos no funcionales por atributo | 2.3.2 | Usabilidad, confiabilidad, seguridad, eficiencia, portabilidad, mantenimiento, soporte y operación definidos. |
| 2.4 Usuarios y roles | 2.4 | Visitante, cliente y administrador documentados. |
| 2.5 Casos de uso | 2.5 | Diagrama general y dos subsistemas descritos. |
| 2.6 Historias y criterios de aceptación | 2.6 | HU01–HU10 incluidas. |
| 2.7 Diagrama de clases | 2.7 | Modelo conceptual vinculado al esquema real. |
| 2.8 Herramientas y tecnologías | 2.8 | Stack y condiciones de ejecución documentados. |
| 2.9 Arquitectura de información | 2.9 | Mapa de navegación incluido. |
| 2.10 Diseño IGU | 2.10 | Sistema visual y patrones descritos. |
| 2.11 Interfaces UI/UX | 2.11 | Interfaces, propósito y acciones listadas. |
| 2.12 Investigación, contenido UX, heurísticas e inclusión | 2.12 | Estrategia y manual incluidos; validar con participantes. |
| 2.13 Bocetos, wireframes y mockups | 2.13 | Wireframe de referencia y capturas del prototipo en escritorio, tableta y móvil incluidas en anexos. |
| 3.1–3.4 Desarrollo, casos, base, código e integración | 3 | Relación con módulos, SQL y estructura implementada. |
| 4.1 Casos de prueba y ficha | 4.1 | 80 comprobaciones de integración aprobadas en MySQL aislado; el checklist separa escenarios cubiertos y parciales. |
| 4.2 Enlaces | 4.2 | 29 destinos internos sin respuestas inesperadas; resultado en JSON. |
| 4.3 Resoluciones | 4.3 | 18 capturas Edge: 15 de la matriz en 1440/768/390 px y 3 vistas de bolsa con producto; sin desbordamiento horizontal. Zoom 200 % pendiente. |
| 4.4 Navegadores | 4.4 | Edge registrado; Chrome y Firefox no instalados, por lo que no probados. |
| 4.5 Seguridad | 4.5 | CSRF, rol, escape XSS, transacciones, historial y cargas JPG/PNG/WEBP/GIF inválido probados. |
| 4.6 Usabilidad | 4.6 | Cinco recorridos técnicos documentados; sesiones, métricas y opiniones de participantes no realizadas. |
| 5.1 Mantenimiento | 5.1 | Frecuencias, roles y respaldos. |
| 5.2 Documentación del usuario | 5.2 | Guía de compra, cuenta y contacto. |
| 5.3 Manual del sistema | 5.3 | Instalación, configuración y soporte local. |
| Anexos: librerías, código, evaluación automática y bibliografía | Anexos y bibliografía | Código/bibliografía y capturas listas; W3C validó tres páginas, y las demás requieren reintento cuando el servicio esté disponible. |
| Datos de entrega y funcionamiento | Ficha de entrega | Equipo y docente identificados; la fecha de recepción y las firmas se completan al momento de la entrega. |

### Acciones humanas necesarias para la aceptación académica

1. Si se requiere certificar usabilidad con personas, realizar sesiones voluntarias con consentimiento y registrar datos anonimizados; no se reportan sesiones ficticias en esta memoria.
2. Al entregar, registrar el calendario académico confirmado, la fecha de recepción y las firmas reales en el acta.
3. Completar revisión manual de teclado, contraste, zoom al 200 % y lector de pantalla; probar también Chrome y Firefox cuando estén disponibles.
4. Reintentar Nu Validator en bolsa, contacto, marca, acceso y registro; adjuntar captura del flujo de producto hasta la bolsa. La carga de imágenes ya se verificó en base aislada.
