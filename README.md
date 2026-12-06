# BookManager

Sistema de gestión de librería desarrollado con **PHP 8 orientado a objetos**, **PDO** y **MySQL**, con una interfaz de dashboard basada en **Bootstrap 5**.

**Sitio publicado:** <https://bookmanager-carina.infinityfreeapp.com>

Administra dos módulos principales:

- **Tiendas**: red de distribución de la librería.
- **Títulos**: catálogo de libros, precios y editoriales.

![Panel de control de BookManager](docs/assets/01-dashboard.png)

---

## Funcionalidades

- Dashboard con estadísticas del catálogo y accesos rápidos.
- CRUD completo de **tiendas** (crear, listar, editar y eliminar).
- CRUD completo de **títulos** (crear, listar, editar y eliminar).
- Buscador en ambos listados.
- Select de **editoriales** cargado desde la tabla `publicadores`.
- Validaciones en el servidor (campos obligatorios, precios no negativos, IDs únicos, etc.).
- Mensajes flash después de cada operación.
- Confirmación antes de eliminar.
- Protección CSRF en todos los formularios POST.
- Interfaz responsive con menú lateral funcional.
- Conexión automática a MySQL local o a InfinityFree.

---

## Tecnologías

| Capa          | Tecnología                                  |
| ------------- | ------------------------------------------- |
| Backend       | PHP 8.1+ (probado con PHP 8.4 en InfinityFree) |
| Base de datos | MySQL / MariaDB (XAMPP)                     |
| Acceso a datos| PDO con sentencias preparadas               |
| Frontend      | Bootstrap 5.3 + Bootstrap Icons             |
| Tipografía    | Plus Jakarta Sans (Google Fonts)            |
| Servidor      | Apache (XAMPP) o servidor integrado de PHP  |
| Producción    | InfinityFree                                |

---

## Estructura del proyecto

```text
bookmanager/
├── assets/
│   ├── css/app.css              Estilos del dashboard
│   └── js/app.js                Menú responsive, alertas y validación
├── config/
│   ├── config.php               Credenciales local/remoto
│   ├── config.local.example.php Ejemplo de credenciales privadas
│   └── database.php             Clase Database (conexión PDO)
├── database/
│   ├── dblibreria.sql           Base completa para local
│   └── dblibreria_infinityfree.sql  Tablas y datos para producción
├── docs/
│   ├── assets/                  Capturas para la documentación
│   └── informe.html             Informe imprimible (PDF)
├── includes/
│   ├── bootstrap.php            Sesión, configuración y conexión
│   ├── helpers.php              Funciones auxiliares y CSRF
│   ├── header.php               Menú lateral y cabecera
│   └── footer.php               Cierre de HTML y scripts
├── models/
│   ├── Tienda.php               Modelo CRUD de tiendas
│   └── Titulo.php               Modelo CRUD de títulos + publicadores
├── views/
│   ├── tiendas/
│   │   ├── _formulario.php      Formulario compartido
│   │   ├── index.php            Listado
│   │   ├── crear.php            Crear
│   │   ├── editar.php           Editar
│   │   └── eliminar.php         Confirmar y eliminar
│   └── titulos/
│       ├── _formulario.php
│       ├── index.php
│       ├── crear.php
│       ├── editar.php
│       └── eliminar.php
├── .htaccess
├── .gitignore
├── index.php                    Dashboard de inicio
└── README.md
```

---

## Instalación local (XAMPP)

### 1. Iniciar MySQL

Abre el panel de XAMPP y pulsa **Start** en **MySQL**.

### 2. Importar la base de datos

1. Entra a <http://localhost/phpmyadmin>.
2. Pestaña **Importar**.
3. Selecciona `database/dblibreria.sql`.
4. Pulsa **Importar**. Se creará la base `dblibreria` con las tablas `tiendas`, `titulos` y `publicadores`, además de datos de ejemplo.

También puedes importarla desde la terminal:

```bat
C:\xampp\mysql\bin\mysql.exe -u root < database\dblibreria.sql
```

### 3. Revisar las credenciales

El bloque `local` de `config/config.php` ya viene configurado para XAMPP:

```php
'host'     => 'localhost',
'port'     => 3306,
'dbname'   => 'dblibreria',
'user'     => 'root',
'password' => '',
```

Si tu MySQL tiene contraseña, escríbela en `password`.

### 4. Ejecutar el proyecto

**Opción A — servidor integrado de PHP (rápida):**

```bat
cd bookmanager
C:\xampp\php\php.exe -S localhost:8000
```

Abre <http://localhost:8000>.

**Opción B — Apache de XAMPP:**

1. Copia la carpeta `bookmanager` dentro de `C:\xampp\htdocs`.
2. Abre <http://localhost/bookmanager>.

> La URL base se detecta automáticamente, así que funciona tanto en la raíz del dominio como en una subcarpeta.

---

## Arquitectura POO

El flujo de una petición es:

```text
Vista (views/...)
   └── includes/bootstrap.php
         ├── config/config.php        → define entorno y credenciales
         ├── config/database.php      → clase Database (PDO)
         └── models/Tienda|Titulo.php → CRUD y validaciones
```

### `Database`

- Clase `final` con propiedades privadas.
- Constructor que recibe la configuración.
- Método `getConnection()` que devuelve una única instancia de `PDO`.
- Opciones: excepciones activadas, `FETCH_ASSOC`, `EMULATE_PREPARES = false`.

### `Tienda` y `Titulo`

- Propiedades privadas (`$nombreTienda`, `$precio`, `$idPub`, etc.).
- Constructor que recibe `PDO`.
- Métodos separados para la lógica:
  - `getAll()`, `getById()`, `buscar()`
  - `create()`, `update()`, `delete()`
  - `validar()`
  - `contar()`, `promedioPrecio()`, `recientes()`
  - `getPublicadores()` en `Titulo` para el `<select>` de editoriales.
- Getters públicos y métodos privados `asignar()` / `hidratar()` para encapsular el estado.

Las vistas no contienen SQL: solo incluyen el modelo, llaman a sus métodos y pintan los resultados.

---

## Seguridad

- **Sentencias preparadas en todas las consultas.** No se concatenan datos del usuario en el SQL.
- **Escapado de salida** con `htmlspecialchars()` mediante la función `e()`.
- **Tokens CSRF** en todos los formularios POST.
- **Patrón PRG** (Post/Redirect/Get) para evitar reenvíos duplicados.
- **Validación del lado del servidor** en los modelos.
- **Sesión** con cookies `HttpOnly` y `SameSite=Lax`.
- **Credenciales privadas** fuera de Git mediante `config/config.local.php`.
- `.htaccess` bloquea el acceso directo a archivos `.sql`, `.md`, `.ini` y configuración privada.

---

## Base de datos

```text
publicadores (1) ──── (N) titulos
tiendas  (tabla independiente)
```

| Tabla         | Campos principales                                                                 |
| ------------- | ---------------------------------------------------------------------------------- |
| `publicadores`| `id_pub`, `nombre_pub`, `ciudad`, `estado`                                          |
| `tiendas`     | `id_tienda`, `nombre_tienda`, `direcc_tienda`, `ciudad`, `estado`, `pais`, `cod_postal`, `terminos` |
| `titulos`     | `id_titulo`, `titulo`, `tipo`, `id_pub`, `precio`, `avance`, `total_ventas`, `notas`, `fecha_pub`, `contrato` |

`titulos.id_pub` referencia a `publicadores.id_pub`. Las claves `id_tienda`, `id_pub` e `id_titulo` son de texto (VARCHAR), por lo que se capturan manualmente en los formularios y no se modifican al editar.

La base incluye además las tablas del esquema clásico de librería (`autores`, `ventas`, `detalle_venta`, etc.), pero la aplicación solo administra `tiendas`, `titulos` y `publicadores`.

---

## Páginas principales

| Página | URL |
| ------ | --- |
| Dashboard | `/index.php` |
| Tiendas | `/views/tiendas/index.php` |
| Crear tienda | `/views/tiendas/crear.php` |
| Editar tienda | `/views/tiendas/editar.php?id=7066` |
| Eliminar tienda | `/views/tiendas/eliminar.php?id=7066` |
| Títulos | `/views/titulos/index.php` |
| Crear título | `/views/titulos/crear.php` |
| Editar título | `/views/titulos/editar.php?id=BU1032` |
| Eliminar título | `/views/titulos/eliminar.php?id=BU1032` |

> `7066` y `BU1032` son IDs de ejemplo; usa uno existente en tu base de datos.

---

## Despliegue en InfinityFree

El proyecto está desplegado y probado en:

- **URL pública:** <https://bookmanager-carina.infinityfreeapp.com>
- **Servidor:** InfinityFree con PHP 8.4 y MySQL.
- **Base remota:** importada desde `database/dblibreria_infinityfree.sql`.
- **Credenciales:** en `config/config.local.php`, fuera de Git.

### 1. Crear la cuenta y el sitio

1. Regístrate en <https://infinityfree.net>.
2. Crea un sitio nuevo con un subdominio gratuito, por ejemplo `bookmanager.rf.gd`.

### 2. Crear la base de datos remota

1. En **Vista Panel**, abre **MySQL Databases**.
2. Crea una base de datos, por ejemplo `dblibreria`.
3. Anota estos datos:
   - **MySQL Host Name** (ej. `sql123.infinityfree.com`)
   - **Database Name** (ej. `if0_12345678_dblibreria`)
   - **Username** (ej. `if0_12345678`)
   - **Password**

### 3. Importar las tablas

1. Abre **phpMyAdmin** desde Vista Panel.
2. Selecciona la base remota.
3. Pestaña **Importar**.
4. Sube `database/dblibreria_infinityfree.sql` (no incluye `CREATE DATABASE` ni `USE`).
5. Verifica que aparezcan `publicadores`, `tiendas` y `titulos` con sus datos.

### 4. Configurar las credenciales

Tienes dos opciones:

**Opción recomendada (credenciales fuera de Git):**

1. Copia `config/config.local.example.php` como `config/config.local.php`.
2. Escribe el host, base, usuario y contraseña reales.
3. `config.local.php` sobrescribe automáticamente la configuración remota y está en `.gitignore`.

**Opción directa:**

Edita el bloque `remote` de `config/config.php`:

```php
'remote' => [
    'host'     => 'sql123.infinityfree.com',
    'port'     => 3306,
    'dbname'   => 'if0_12345678_dblibreria',
    'user'     => 'if0_12345678',
    'password' => 'TU_CONTRASENA',
    'charset'  => 'utf8mb4',
],
```

### 5. Subir los archivos

1. En Vista Panel abre **Online File Manager** (o conéctate por FTP con FileZilla).
2. Entra en `htdocs`.
3. Sube **el contenido** de la carpeta `bookmanager` (no la carpeta completa):
   - `assets/`
   - `config/`
   - `includes/`
   - `models/`
   - `views/`
   - `index.php`
   - `.htaccess`
4. No es necesario subir `database/`, `docs/` ni `README.md`, pero tampoco estorban.

### 6. Probar

1. Abre `https://tu-sitio.rf.gd`.
2. Verifica que el dashboard muestre las estadísticas.
3. Crea una tienda y un título de prueba.
4. Edita y elimina ambos registros.

### 7. Solución de problemas en InfinityFree

| Problema | Causa probable / solución |
| -------- | ------------------------- |
| `No se pudo conectar` | Host, usuario, base o contraseña incorrectos. Revisa `config.local.php`. |
| `Unknown database` | La base remota no está creada o el `dbname` no incluye el prefijo `if0_...`. |
| `Access denied` | Usuario/contraseña incorrectos o el usuario no está asociado a la base. |
| Error 500 al abrir | Revisa que la versión de PHP sea 8.x en Vista Panel y que `.htaccess` esté permitido. |
| No cargan los estilos | Asegúrate de haber subido `assets/` dentro de `htdocs`. |
| Se conecta a la base local | El host no es localhost, por lo que debería usar `remote`. Fuerza el entorno con `APP_ENV=remote` si hace falta. |

---

## Repositorio en GitHub

El proyecto está publicado en:

**<https://github.com/Carina2219/bookmanager>**

Para clonarlo:

```bash
git clone https://github.com/Carina2219/bookmanager.git
cd bookmanager
```

Si necesitas recrear el repositorio:

```bash
git init
git add .
git commit -m "Proyecto BookManager: CRUD de tiendas y títulos"
git branch -M main
git remote add origin https://github.com/Carina2219/bookmanager.git
git push -u origin main
```

Antes de subir, confirma que:

- `config/config.local.php` **no** aparece en Git.
- Las credenciales reales no están escritas en `config/config.php`.
- `.gitignore` está incluido.

Si necesitas cambiar credenciales sin tocar el código versionado, usa `config/config.local.php`.

---

## Documentación

El informe final está en [`docs/informe.html`](docs/informe.html) y en [`docs/Informe-BookManager.pdf`](docs/Informe-BookManager.pdf) (3 páginas). La lista de comprobación de la entrega está en [`docs/CHECKLIST-ENTREGA.md`](docs/CHECKLIST-ENTREGA.md).

El PDF incluye los datos del estudiante, la URL pública y capturas reales del sitio desplegado en InfinityFree.

Para regenerar el PDF:

1. Abre `docs/informe.html` en Chrome.
2. Pulsa `Ctrl + P`.
3. Destino: **Guardar como PDF**.
4. Márgenes: predeterminados; activa **Gráficos de fondo**.

Capturas incluidas:

| Archivo | Contenido |
| ------- | --------- |
| `docs/assets/01-dashboard.png` | Dashboard principal (local) |
| `docs/assets/02-tiendas.png` | Listado de tiendas |
| `docs/assets/03-titulos.png` | Listado de títulos |
| `docs/assets/04-titulo-crear.png` | Formulario de título con select de editorial |
| `docs/assets/05-tienda-crear.png` | Formulario de tienda |
| `docs/assets/06-titulo-editar.png` | Edición de título |
| `docs/assets/07-eliminar.png` | Confirmación de eliminación |
| `docs/assets/08-responsive.png` | Vista responsive en móvil |
| `docs/assets/09-remote-dashboard.png` | Dashboard en producción |
| `docs/assets/10-remote-tiendas.png` | Tiendas en producción |
| `docs/assets/11-remote-titulos.png` | Títulos en producción |

---

## Checklist de la rúbrica

| Criterio | Dónde se cumple |
| -------- | --------------- |
| **Arquitectura POO (5)** | `Database`, `Tienda` y `Titulo` con propiedades privadas, constructor, getters, validaciones y CRUD. |
| **Seguridad PDO (3)** | Todas las consultas usan `prepare()` + `execute()`; no hay variables concatenadas en SQL. |
| **CRUD funcional (5)** | Las 4 operaciones funcionan en tiendas y títulos, con redirecciones y mensajes flash. |
| **Interfaz (2)** | Dashboard Bootstrap 5, sidebar funcional, tablas y formularios ordenados. |
| **Despliegue y entrega (5)** | Sitio funcionando en InfinityFree, SQL de producción, informe con capturas y repositorio. |

---

## Créditos

Proyecto Final Individual — **Lenguaje de Programación IV**  
Estudiante: **Carina Bodre Velázquez** · Matrícula: **100697366**  
Docente: **Daniel Isaías Parra Bido** · UASD  
BookManager · PHP + PDO + MySQL + Bootstrap 5
