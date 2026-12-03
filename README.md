# Sistema Integral de Gestión — Restaurante "Las Delicias de Mary"

Aplicación web en **Laravel** para gestionar las mesas, las reservas, el menú y sus precios, los pedidos (comandas), la cocina y el cobro del restaurante "Las Delicias de Mary", con control de acceso por rol (administrador, mesero y cocinero).

Proyecto integrador de **Ingeniería de Software II** y **Programación III**.
Institución Universitaria Antonio José Camacho, Tecnología en Sistemas de Información, grupo 512.

**Integrantes:** Santiago Pantoja Muñoz · Camila Rodríguez Ordoñez · Juan Manuel Daza

---

## Contenido

1. [Funcionalidades implementadas](#1-funcionalidades-implementadas)
2. [Requisitos](#2-requisitos)
3. [Instalación](#3-instalación)
4. [Base de datos](#4-base-de-datos)
5. [Ejecución](#5-ejecución)
6. [Usuarios de prueba](#6-usuarios-de-prueba)
7. [Cómo usar el sistema](#7-cómo-usar-el-sistema)
8. [Estructura del proyecto](#8-estructura-del-proyecto)
9. [Rutas](#9-rutas)
10. [Limitaciones conocidas](#10-limitaciones-conocidas)


---

## 1. Funcionalidades implementadas

| Módulo | Qué hace | Requerimientos |
|---|---|---|
| Inicio de sesión | Valida usuario y contraseña cifrada, bloquea la cuenta tras 5 intentos fallidos (avisa cuántos quedan) y muestra solo las opciones del rol | RF-01, RF-09 |
| Inicio por rol | Después de iniciar sesión, cada rol ve un resumen distinto (ver la sección 7) | RF-09 |
| Gestión de usuarios (administrador) | Crear, editar, activar o desactivar y desbloquear cuentas, y asignar roles. Un usuario solo se elimina si nunca registró pedidos | RF-11 |
| Administrar mesas (administrador) | Agregar mesas, cambiar número y capacidad, quitarlas y volver a activarlas. Una mesa con historial se desactiva en vez de borrarse | RF-02 |
| Tablero de mesas | Ver las mesas por estado (disponible, ocupada, reservada), cuántos pedidos están listos para entregar y la próxima reserva. Liberar una mesa sin consumo por cobrar | RF-02 |
| Reservas | Reservar una mesa con cliente, número de personas, fecha, hora y motivo; ver las próximas reservas y cancelarlas. Deja al menos 2 horas entre reservas de la misma mesa, y la mesa pasa sola a *reservada* una hora antes | RF-02 |
| Menú y precios (administrador) | Precio del plato armado, productos del menú fijo con precio y categoría, ingredientes del almuerzo (principios, proteínas y acompañamientos) y número de Nequi. Cada producto e ingrediente se puede marcar como activo o disponible hoy | RF-05, RF-06 |
| Comanda (mesero) | Armar los platos de cada cliente (principio y proteína obligatorios, acompañamientos, adicionales y observaciones, con el arroz incluido), agregar productos del menú fijo y enviar el pedido a la cocina. El pedido se puede editar mientras siga pendiente | RF-03, RF-06, RF-07 |
| Cocina (cocinero) | Pantalla con los pedidos del más viejo al más nuevo, que se actualiza sola cada 20 segundos. El cocinero los pasa de *pendiente* a *en preparación* y a *listo*. Los pedidos con 15 minutos o más de espera se marcan en rojo | RF-04 |
| Entrega y pedidos de una mesa | El mesero marca como entregados los pedidos listos. Se ven los pedidos de cada mesa y se pueden cancelar los que sigan pendientes | RF-08, RF-12 |
| Caja (administrador) | Mesas por cobrar con su total, cobro con efectivo (calcula el cambio), Nequi o tarjeta, factura del cobro y ventas del día por medio de pago. Al cobrar, la mesa queda disponible | RF-13 ,RF-14, RF-15 |



**Permisos por rol:**

| Función | Administrador | Mesero | Cocinero |
|---|:---:|:---:|:---:|
| Gestionar usuarios | Lo utiliza | | |
| Administrar mesas (agregar, editar, quitar) | Lo utiliza | | |
| Menú, precios, ingredientes y Nequi | Lo utiliza | | |
| Ver mesas y liberarlas | Lo utiliza | Lo utiliza | |
| Reservas | Lo utiliza | Lo utiliza | |
| Registrar y editar comandas | | Lo utiliza | |
| Ver pedidos y cancelar los pendientes | Lo utiliza | Lo utiliza | |
| Marcar pedidos como entregados | | Lo utiliza | |
| Pantalla de cocina | | | Lo utiliza |
| Caja, cobro y facturas | Lo utiliza | | |

Los permisos se validan en cada método del controlador, no solo ocultando botones.

---

## 2. Requisitos

| Herramienta | Versión | Uso |
|---|---|---|
| PHP | 8.2 o superior | Lenguaje del proyecto (incluido en XAMPP) |
| Composer | 2.x | Instala Laravel y sus dependencias |
| MySQL | 8.0 o superior (o MariaDB de XAMPP) | Base de datos |
| XAMPP | 8.2 o superior | Trae PHP y MySQL para Windows |
| DBeaver o phpMyAdmin | Cualquiera reciente | Importar el script de la base de datos |
| Navegador | Chrome, Edge o Firefox | Usar la aplicación |

La interfaz usa **Bootstrap 5.3** cargado desde internet (CDN), así que el navegador necesita conexión para verse con estilos.

Para comprobar que tienes PHP y Composer, abre una terminal y ejecuta:

```bash
php -v
composer -V
```

Si Composer no se reconoce, descárgalo de <https://getcomposer.org>. El instalador detecta el PHP de XAMPP.

---

## 3. Instalación

### 3.1 Obtener el proyecto

Clona el repositorio y entra en la carpeta:

```bash
git clone https://github.com/dazajm00/Las_Delicias_de_Mary.git
cd Las_Delicias_de_Mary
```

### 3.2 Instalar las dependencias

La carpeta `vendor` (Laravel y sus librerías) **no se sube al repositorio**, así que hay que crearla:

```bash
composer install
```

Si aparece un error por una extensión de PHP que falta (por ejemplo `ext-zip` o `ext-fileinfo`), abre `C:\xampp\php\php.ini`, quita el `;` del inicio de la línea correspondiente (`;extension=zip` → `extension=zip`), guarda y vuelve a ejecutar el comando.

### 3.3 Crear el archivo de configuración `.env`

```bash
copy .env.example .env        # Windows
# cp .env.example .env        # Linux / macOS
php artisan key:generate
```

> Laravel solo lee el archivo **`.env`**. El `.env.example` es una plantilla y no se usa.

### 3.4 Configurar la conexión

Abre `.env` y deja estas líneas así (sin `#` al inicio y sin espacios después del `=`):

```env
APP_NAME="Las Delicias de Mary"
APP_DEBUG=true
APP_LOCALE=es

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=delicias_mary
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync
```

- `DB_USERNAME` y `DB_PASSWORD` son los de tu MySQL. En XAMPP, por defecto, el usuario es `root` sin contraseña.
- El script de la base de datos ya trae las tablas `sessions` y `cache`, así que `SESSION_DRIVER=database` y `CACHE_STORE=database` funcionan. Si prefieres no usarlas, también sirve `file` en las dos.

Después de cualquier cambio en `.env`, ejecuta:

```bash
php artisan config:clear
```

---

## 4. Base de datos

Toda la base se crea con **un solo script SQL: `delicias_estructura.sql`**. No hace falta ejecutar `php artisan migrate`: el script ya trae las tablas que crean las migraciones (caja, reservas, configuración y las internas de Laravel).

### 4.1 Importar el script

1. Enciende **MySQL** desde el panel de control de XAMPP.
2. Importa el archivo de una de estas formas:
   - **DBeaver:** crea una conexión MySQL (`localhost`, puerto `3306`, usuario `root`), clic derecho → **Editor SQL → Abrir script SQL**, abre `delicias_estructura.sql` y ejecuta **todo el script con `Alt+X`**. `Ctrl+Enter` solo ejecuta la sentencia donde está el cursor.
   - **phpMyAdmin:** pestaña **Importar**, elige `delicias_estructura.sql` y dale **Continuar**.
   - **Terminal:** `mysql -u root < delicias_estructura.sql`
3. Actualiza la conexión (`F5` en DBeaver) para ver la base `delicias_mary`.

El script crea la base `delicias_mary` si no existe, **borra y vuelve a crear las tablas** y carga los datos del respaldo. Se puede ejecutar varias veces, pero **se pierden los datos que tuvieran las tablas**.

### 4.2 Tablas

| Tabla | Contenido |
|---|---|
| `roles` | ADMINISTRADOR, MESERO, COCINERO |
| `usuarios` | Cuentas del personal (contraseña cifrada con bcrypt, activo, bloqueado e intentos fallidos) |
| `mesas` | Número, capacidad, estado (DISPONIBLE, OCUPADA, RESERVADA) y si está activa |
| `reservas` | Mesa, cliente, personas, fecha, hora, motivo y estado (ACTIVA o CANCELADA) |
| `insumos` | Ingredientes para armar platos: BASE (arroz), PRINCIPIO, PROTEINA, ACOMPANAMIENTO, con activo y disponible |
| `categorias` | Categorías del menú fijo: especiales del día, jugos, gaseosas, adicionales |
| `platos` | Productos del menú fijo, con precio, activo y disponible |
| `pedidos` | Comandas: número, mesa, mesero, estado (PENDIENTE, EN_PREPARACION, LISTO, ENTREGADO, CANCELADO), fecha y el pago con que se cobró |
| `detalle_pedido` | Líneas de cada comanda: tipo ARMADO o MENU, cantidad, precio unitario copiado al momento del pedido y adicionales de un plato (`id_detalle_padre`) |
| `detalle_pedido_insumo` | Insumos elegidos para cada plato armado |
| `medios_pago` | Efectivo, Nequi y Tarjeta |
| `pagos` | Cobros: número de factura, mesa, usuario, medio de pago, total, monto recibido, cambio y fecha |
| `configuracion` | Precio del plato armado (`precio_plato_armado`) y número de Nequi (`nequi_numero`) |
| `users`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens` | Tablas internas de Laravel |

El script trae datos de ejemplo: 8 mesas, 10 productos del menú, los ingredientes del almuerzo, los 3 medios de pago, el precio del plato armado ($20.000) y algunos pedidos y cobros de prueba.

**Convención de nombres:** cada clave primaria se llama `id_` más el nombre de la tabla en singular (`id_mesa`, `id_pedido`…), y la clave foránea que la referencia usa exactamente el mismo nombre.

---

## 5. Ejecución

Con MySQL encendido, desde la carpeta del proyecto:

```bash
php artisan serve
```

Abre en el navegador: **<http://127.0.0.1:8000>**. Te lleva automáticamente a la pantalla de inicio de sesión.

Para detener el servidor, presiona `Ctrl+C` en la terminal.

Comandos útiles si algo no se actualiza:

```bash
php artisan config:clear     # después de cambiar .env
php artisan route:clear      # después de cambiar routes/web.php
php artisan view:clear       # después de cambiar vistas .blade.php
php artisan route:list       # ver todas las rutas registradas
composer dump-autoload       # si Laravel no encuentra un controlador o un modelo nuevo
```

---

## 6. Usuarios de prueba

El script crea tres usuarios, uno por rol:

| Usuario | Contraseña | Rol |
|---|---|---|
| `admin` | `admin123` | Administrador |
| `mesero1` | `mesero123` | Mesero |
| `cocinero1` | `cocinero123` | Cocinero |

Las contraseñas se guardan cifradas, como lo hace Laravel con `Hash::make()`. Por eso en la tabla `usuarios` se ve un texto largo que empieza por `$2y$12$` en lugar de la contraseña. Los demás usuarios se crean desde la interfaz, con la cuenta de administrador.

---

## 7. Cómo usar el sistema

### Administrador
1. Inicia sesión con `admin`. El inicio muestra accesos a mesas, menú, usuarios y caja.
2. **Usuarios → + Nuevo usuario.** Escribe nombre, usuario, contraseña (mínimo 6 caracteres) y rol. En la lista puedes **Editar** (incluye desbloquear la cuenta), **Activar / Desactivar** o **Eliminar** (solo si el usuario nunca registró pedidos). No puedes desactivar ni eliminar tu propia cuenta.
3. **Menú y precios:**
   - Cambia el **precio del plato armado**. Aplica a los pedidos nuevos; los ya tomados conservan su precio.
   - Agrega o edita **productos del menú** (nombre, categoría y precio). Desmarca **Activo** o **Disponible hoy** para que no se puedan pedir.
   - Agrega o edita los **ingredientes del almuerzo** (principios, proteínas y acompañamientos). El arroz no se administra porque va incluido en todos los platos.
   - Guarda el **número de Nequi** (10 dígitos, empieza por 3), que se muestra al cobrar con Nequi.
4. **Mesas → Administrar mesas:** agrega mesas, cambia número o capacidad, quítalas o actívalas de nuevo. Una mesa en uso o con reservas próximas no se puede quitar.
5. **Caja:** muestra las mesas con consumo por cobrar y las ventas de hoy por medio de pago. Abre una mesa, elige el medio de pago y, si es efectivo, escribe el monto recibido para calcular el cambio. Al registrar el cobro se abre la factura y la mesa queda disponible.
6. Desde **Mesas → Ver pedidos** puede supervisar y cancelar pedidos pendientes. El administrador no registra comandas.

### Mesero
1. Inicia sesión con `mesero1`. El inicio muestra cuántas mesas hay disponibles, ocupadas y reservadas, sus pedidos sin entregar, los pedidos **listos para entregar** y las **reservas de hoy**.
2. En **Mesas**, sobre una mesa, **Nueva comanda**:
   - En cada recuadro "Plato" elige **principio y proteína** (los dos son obligatorios) y, si quieres, acompañamientos, adicionales y observaciones. El arroz se agrega solo. Un plato con solo acompañamientos o adicionales no se deja enviar, y los recuadros vacíos no se envían.
   - En el menú fijo, escribe la cantidad de jugos, especiales o adicionales.
3. **Enviar a cocina:** el pedido queda *pendiente* y la mesa pasa a *ocupada*. Mientras siga pendiente, se puede **editar** o **cancelar**.
4. Cuando la cocina lo marca *listo*, aparece en el inicio y en la mesa. Desde **Ver pedidos** se marca como **Entregado**.
5. **Reservas:** desde una mesa, **Reservar** con nombre del cliente, personas (hasta la capacidad de la mesa), fecha, hora y motivo. En **Reservas** se ven las próximas y se pueden cancelar.
6. **Liberar** deja la mesa disponible solo si no tiene consumo sin cobrar. Si estaba reservada, cancela la reserva vigente.

### Cocinero
1. Inicia sesión con `cocinero1`. El inicio muestra cuántos pedidos hay nuevos, en preparación, listos sin entregar y entregados hoy, y los 5 próximos por preparar con su tiempo de espera.
2. En **Cocina** se ven los pedidos con lo que lleva cada plato, por ejemplo *"Arroz · Frijoles · Carne de cerdo asada"*. La pantalla se recarga sola cada 20 segundos.
3. **Empezar** pasa el pedido a *en preparación* y **Marcar listo** lo pasa a *listo*. Los pedidos con 15 minutos o más de espera se marcan en rojo.

### Recorrido de un pedido

```
PENDIENTE ──(cocinero: Empezar)──> EN_PREPARACION ──(cocinero: Marcar listo)──> LISTO ──(mesero: Entregar)──> ENTREGADO
    │                                                                                                            │
    └──(mesero o admin: Cancelar)──> CANCELADO                                         (admin: Cobrar en caja) ──┘ → mesa DISPONIBLE
```

### Comprobar en la base de datos
```sql
SELECT numero, id_mesa, estado, fecha_hora, id_pago FROM pedidos ORDER BY fecha_hora DESC;
SELECT numero, id_mesa, total, monto_recibido, cambio, fecha_hora FROM pagos;
SELECT id_usuario, nombre, usuario, id_rol, activo, bloqueado FROM usuarios;
```

---

## 8. Estructura del proyecto

El proyecto sigue el patrón **MVC** de Laravel:

```
app/
├── Http/Controllers/
│   ├── LoginController.php       Inicio de sesión, inicio por rol y cierre de sesión
│   ├── UsuarioController.php     CRUD de usuarios y activar/desactivar (solo administrador)
│   ├── MesaController.php        Tablero de mesas y liberar
│   ├── MesaAdminController.php   Agregar, editar, quitar y activar mesas (solo administrador)
│   ├── ReservaController.php     Reservas de mesas
│   ├── PedidoController.php      Comanda, editar, ver pedidos, entregar y cancelar
│   ├── CocinaController.php      Pantalla de cocina y cambio de estado
│   ├── MenuController.php        Menú, precio del plato armado y número de Nequi
│   ├── InsumoController.php      Ingredientes del almuerzo
│   └── CajaController.php        Mesas por cobrar, cobro y factura
└── Models/
    ├── Rol.php                   tabla roles
    ├── Usuario.php               tabla usuarios
    ├── Mesa.php                  tabla mesas
    ├── Reserva.php               tabla reservas
    ├── Insumo.php                tabla insumos
    ├── Categoria.php             tabla categorias
    ├── Plato.php                 tabla platos
    ├── Pedido.php                tabla pedidos
    ├── DetallePedido.php         tabla detalle_pedido (+ detalle_pedido_insumo)
    ├── MedioPago.php             tabla medios_pago
    └── Pago.php                  tabla pagos

resources/views/
├── layouts/app.blade.php         Plantilla base con la barra de navegación por rol
├── auth/login.blade.php          Inicio de sesión
├── inicio.blade.php              Página de inicio según el rol
├── usuarios/                     index, create, edit
├── mesas/
│   ├── index.blade.php           Tablero de mesas
│   └── admin.blade.php           Administrar mesas
├── reservas/                     index, create
├── pedidos/
│   ├── create.blade.php          Comanda (crear y editar)
│   ├── _plato.blade.php          Recuadro de un plato armado
│   └── index.blade.php           Pedidos de una mesa
├── cocina/index.blade.php        Pantalla de cocina
├── menu/index.blade.php          Menú y precios
└── caja/
    ├── index.blade.php           Mesas por cobrar y ventas de hoy
    ├── show.blade.php            Cobro de una mesa
    └── factura.blade.php         Factura

routes/web.php                    Rutas de la aplicación
storage/documents/
├── delicias_estructura.sql       Script completo de la base de datos
└── proyecto_delicias_mary.docx   Documento del proyecto
```

**Inicio para mesero y cocinero:** la versión con el resumen por rol está en la carpeta `inicio-mesero-cocinero/`. Para usarla, reemplaza en el proyecto `app/Http/Controllers/LoginController.php` y `resources/views/inicio.blade.php` por los de esa carpeta. No hay que cambiar rutas ni la base de datos.

**Características del código:**
- Todos los modelos usan `$table`, `$primaryKey = 'id_...'` y `public $timestamps = false`, porque las tablas no tienen las columnas `created_at` ni `updated_at`.
- Las validaciones se hacen en cada controlador con `$request->validate([...])`.
- El rol del usuario se guarda en la sesión al iniciar sesión (`session('rol')`), y cada método del controlador lo verifica antes de ejecutarse.
- La comanda, el cobro y los cambios de estado de la cocina y la entrega se guardan dentro de `DB::transaction()`, con bloqueo de fila cuando dos personas pueden tocar el mismo pedido.
- El precio de cada línea se copia al pedido en el momento de tomarlo, así un cambio de precio posterior no altera lo ya vendido. El total del cobro se calcula en el servidor, nunca viene del navegador.
- Los pedidos, mesas, productos e ingredientes con historial no se borran: se cancelan o se desactivan.

---

## 9. Rutas

| Método | Dirección | Controlador@método | Nombre |
|---|---|---|---|
| GET | `/` | redirige a `/login` | |
| GET | `/login` | LoginController@create | `login` |
| POST | `/login` | LoginController@store | `login.store` |
| POST | `/logout` | LoginController@destroy | `logout` |
| GET | `/inicio` | LoginController@inicio | `inicio` |
| GET | `/usuarios` | UsuarioController@index | `usuarios.index` |
| GET | `/usuarios/create` | UsuarioController@create | `usuarios.create` |
| POST | `/usuarios` | UsuarioController@store | `usuarios.store` |
| GET | `/usuarios/{usuario}/edit` | UsuarioController@edit | `usuarios.edit` |
| PUT | `/usuarios/{usuario}` | UsuarioController@update | `usuarios.update` |
| DELETE | `/usuarios/{usuario}` | UsuarioController@destroy | `usuarios.destroy` |
| PATCH | `/usuarios/{usuario}/estado` | UsuarioController@cambiarEstado | `usuarios.estado` |
| GET | `/mesas` | MesaController@index | `mesas.index` |
| POST | `/mesas/{mesa}/liberar` | MesaController@liberar | `mesas.liberar` |
| GET | `/admin/mesas` | MesaAdminController@index | `mesas.admin.index` |
| POST | `/admin/mesas` | MesaAdminController@store | `mesas.admin.store` |
| PUT | `/admin/mesas/{mesa}` | MesaAdminController@update | `mesas.admin.update` |
| DELETE | `/admin/mesas/{mesa}` | MesaAdminController@destroy | `mesas.admin.destroy` |
| POST | `/admin/mesas/{mesa}/activar` | MesaAdminController@activar | `mesas.admin.activar` |
| GET | `/reservas` | ReservaController@index | `reservas.index` |
| GET | `/mesas/{mesa}/reservar` | ReservaController@create | `reservas.create` |
| POST | `/mesas/{mesa}/reservar` | ReservaController@store | `reservas.store` |
| POST | `/reservas/{reserva}/cancelar` | ReservaController@cancelar | `reservas.cancelar` |
| GET | `/mesas/{mesa}/comanda` | PedidoController@create | `pedidos.create` |
| POST | `/mesas/{mesa}/comanda` | PedidoController@store | `pedidos.store` |
| GET | `/mesas/{mesa}/pedidos` | PedidoController@index | `pedidos.index` |
| GET | `/pedidos/{pedido}/editar` | PedidoController@edit | `pedidos.edit` |
| PUT | `/pedidos/{pedido}` | PedidoController@update | `pedidos.update` |
| POST | `/pedidos/{pedido}/cancelar` | PedidoController@cancelar | `pedidos.cancelar` |
| POST | `/pedidos/{pedido}/entregar` | PedidoController@entregar | `pedidos.entregar` |
| GET | `/cocina` | CocinaController@index | `cocina.index` |
| POST | `/cocina/{pedido}/avanzar` | CocinaController@avanzar | `cocina.avanzar` |
| GET | `/menu` | MenuController@index | `menu.index` |
| POST | `/menu` | MenuController@store | `menu.store` |
| PUT | `/menu/{plato}` | MenuController@update | `menu.update` |
| DELETE | `/menu/{plato}` | MenuController@destroy | `menu.destroy` |
| POST | `/menu/precio-armado` | MenuController@precioArmado | `menu.precio` |
| POST | `/menu/nequi` | MenuController@nequi | `menu.nequi` |
| POST | `/insumos` | InsumoController@store | `insumos.store` |
| PUT | `/insumos/{insumo}` | InsumoController@update | `insumos.update` |
| DELETE | `/insumos/{insumo}` | InsumoController@destroy | `insumos.destroy` |
| GET | `/caja` | CajaController@index | `caja.index` |
| GET | `/caja/{mesa}` | CajaController@show | `caja.show` |
| POST | `/caja/{mesa}` | CajaController@cobrar | `caja.cobrar` |
| GET | `/caja/factura/{pago}` | CajaController@factura | `caja.factura` |

---

## 10. Limitaciones conocidas

- **No hay apertura ni cierre de caja.** La caja registra cobros y muestra las ventas del día, pero no maneja base inicial, entradas, salidas ni arqueo.
- **No hay control de inventario.** Los ingredientes se marcan como disponibles o no, pero no se descuentan cantidades.
- **El cobro es por mesa completa.** No se puede dividir la cuenta entre varias personas ni hacer abonos.
- **La factura no es electrónica:** es un comprobante interno, sin validez ante la DIAN.
- **La cocina se actualiza recargando la página** cada 20 segundos, no en tiempo real.
- **La interfaz necesita internet** para cargar Bootstrap desde el CDN.

---

## 11. Documentación

La carpeta `storage/documents/` contiene los archivos de entrega del proyecto:

| Archivo | Contenido |
|---|---|
| `delicias_estructura.sql` | Script completo de la base de datos (estructura y datos de ejemplo) |
| `proyecto_delicias_mary.docx` | Documento del proyecto: requerimientos, diagramas y especificación |

Para importar la base de datos, usa el script de esta carpeta como se explica en la sección 4.