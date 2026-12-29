# TRACKER (QuickCarry) — Sistema de Gestión Logística y Seguimiento de Paquetería

Proyecto final académico (UTU) realizado junto a **Eduardo Ravecca** y **Kevin de la Fuente** para la gestión integral de logística y trazabilidad de paquetes en distribución nacional. Está compuesto por **3 aplicaciones web**, un **BackOffice de administración**, **3 APIs REST** y una base de datos **MySQL/MariaDB**.

---

## Arquitectura del Sistema

El sistema está dividido en 3 capas:

1. **Aplicaciones Web (Frontend estático — HTML, CSS, JavaScript)**
   - **`Homepage/`**: Página principal pública (QuickCarry) que incluye la aplicación de **Seguimiento de paquetes** por código de rastreo y el listado de sucursales.
   - **`Aplicacion-Almacen/`**: Aplicación para funcionarios de almacén (gestión de paquetes, creación y asignación de lotes, registro de llegada y salida de vehículos, perfil).
   - **`Aplicacion-Choferes/`**: Aplicación para choferes (visualización de vehículo asignado, lotes y productos a repartir, rutas/paradas en mapa con Leaflet, confirmación de entregas y perfil).

2. **APIs REST y BackOffice (Laravel 8 / PHP 8)**
   - **`API-Autentificacion/`** (puerto `8000`): Autenticación y emisión/validación de tokens **OAuth2 con Laravel Passport**.
   - **`API-Almacen/`** (puerto `8001`): Endpoints REST para almacenes, productos, lotes (`gestiona`), almacenamiento (`almacena`), vehículos de flete y movimientos (`va`).
   - **`API-Transito/`** (puerto `8002`): Endpoints REST para seguimiento público, lotes y productos a repartir del chofer, rutas/paradas y actualización de entregas.
   - **`Backoffice-Administracion/`** (puerto `8003`): Panel web administrativo en Laravel 8 (CRUD completo de administradores, usuarios, almacenes, productos, vehículos, rutas, paradas, lotes, repartos, `almacena`, `maneja`, `va` y `realiza`).

3. **Base de Datos (MySQL 8 / MariaDB)**
   - **`BDUTU/BDUTU.sql`**: Dump principal del sistema con datos de ejemplo listos para probar (22 tablas + cliente OAuth de Passport).
   - **`BDUnitTest/unitTest.sql`**: Estructura vacía de las 22 tablas pensada para ejecutar pruebas unitarias (PHPUnit).

---

## Tecnologías Utilizadas

- **Backend:** PHP 8, Laravel 8, Laravel Passport (OAuth2), Laravel Sanctum / Breeze
- **Frontend:** HTML5, CSS3, JavaScript (Fetch API), Bootstrap 5, SweetAlert2, Leaflet / OpenStreetMap
- **Base de datos:** MySQL 8 / MariaDB
- **Entorno original:** XAMPP / Docker (CentOS 7)

---

## Estructura del Repositorio

```text
├── API-Autentificacion/        # API OAuth2 / Passport (puerto 8000)
├── API-Almacen/                # API REST para Almacén (puerto 8001)
├── API-Transito/               # API REST para Choferes y Seguimiento (puerto 8002)
├── Backoffice-Administracion/  # Panel web administrativo en Laravel 8 (puerto 8003)
├── Homepage/                   # Web pública + Seguimiento de paquetes
├── Aplicacion-Almacen/         # Web para funcionarios de almacén
├── Aplicacion-Choferes/        # Web para choferes
├── BDUTU/BDUTU.sql             # Dump principal con datos de prueba
├── BDUnitTest/unitTest.sql     # Dump vacío para pruebas unitarias
└── Docs/                       # Manuales del sistema (PDF)
```

---

## Documentación y Manuales (`Docs/`)

- [Manual de Administración del Sistema](Docs/Manual_de_Administracion_del_Sistema.pdf) — Arquitectura, diagramas (paquetes, clases, MER), diccionario de datos y diccionario de funciones.
- [Manual de Usuario de Administrador](Docs/ManualDeUsuarioAdmin.pdf) — Guía de uso del BackOffice.
- [Manual de manipulación de Funcionario](Docs/Manual_de_manipulacion_de_Funcionario.pdf) — Guía de uso de la app de almacén.
- [Manual de manipulación de Chofer](Docs/Manual_de_manipulacion_de_Chofer.pdf) — Guía de uso de la app de choferes.
- [Manual de manipulación de Usuario](Docs/Manual_de_manipulacion_de_Usuario.pdf) — Guía de uso de la app de seguimiento.

---

## Cómo levantar el sistema en local (Windows + XAMPP)

### Requisitos previos
- PHP 8.x (compatible con Laravel 8; probado con PHP 8.1 de XAMPP)
- Composer
- MySQL / MariaDB (XAMPP)
- VS Code con **Live Server** (o cualquier servidor HTTP local como `python -m http.server`)

### 1. Crear e importar la base de datos
Con **MySQL iniciado** en el panel de XAMPP:

powershell
# Crear la base de datos `tracker`
& "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Importar BDUTU.sql conservando tildes y ñ (UTF-8)
cmd /c 'C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 tracker < "BDUTU\BDUTU.sql"'


> **Nota:** En Windows PowerShell 5.1, usar `cmd /c` evita que se corrompan las tildes y `ñ` al importar el archivo SQL. Si tu usuario `root` tiene contraseña, agregá `-p`.

### 2. Configurar los 4 proyectos Laravel
En cada una de las carpetas `API-Autentificacion`, `API-Almacen`, `API-Transito` y `Backoffice-Administracion`:

powershell
copy .env.example .env
composer install
php artisan key:generate


Editá el archivo `.env` de cada una para que apunte a la base `tracker`:

env
DB_DATABASE=tracker
DB_USERNAME=root
DB_PASSWORD=


**Solo en `API-Autentificacion`**, generá las claves RSA de Laravel Passport:

powershell
php artisan passport:keys

### 3. Levantar las APIs y el BackOffice
Los frontends tienen estos puertos configurados directamente en su JavaScript, por lo que deben levantarse en terminales separadas con estos puertos exactos:

| Proyecto | Comando | URL |
| --- | --- | --- |
| `API-Autentificacion` | `php artisan serve --port=8000` | `http://localhost:8000` |
| `API-Almacen` | `php artisan serve --port=8001` | `http://localhost:8001` |
| `API-Transito` | `php artisan serve --port=8002` | `http://localhost:8002` |
| `Backoffice-Administracion` | `php artisan serve --port=8003` | `http://localhost:8003` |

### 4. Servir las aplicaciones web estáticas
Como los HTML usan rutas absolutas (`/Css/...`, `/JavaScript/...`, `/Imagenes/...`), **cada carpeta debe servirse como raíz independiente** (por ejemplo, abriendo cada carpeta por separado con Live Server en VS Code o usando un servidor HTTP local en su propia terminal):

- **`Homepage/`** → `Html/index.html` (y `/Html/seguimiento.html`, `/Html/sucursales.html`)
- **`Aplicacion-Almacen/`** → `Html/index.html`
- **`Aplicacion-Choferes/`** → `Html/index.html`

Ejemplo rápido si no usás Live Server:
powershell
cd Homepage
python -m http.server 8080

*(Y repetir en `Aplicacion-Almacen` con `8081` y en `Aplicacion-Choferes` con `8082`).*

> **Nota sobre enlaces del Homepage:** En `Homepage/Html/index.html` (y `Html EN/index.html`) los enlaces a `almacen.html` y `camionero.html` son rutas pensadas para resolverse en el servidor de despliegue. En local, abrí cada app en su propia URL/puerto o reemplazá esos `href` por las URLs locales correspondientes.

---

## Usuarios y notas de entorno académico

Como lo dice el propio nombre del usuario, el administrador con email contra12345678@gmail.com tiene contraseña 12345678.

- Las credenciales, correos de ejemplo y el `client_secret` de Passport presentes en `login.js` y `BDUTU.sql` corresponden únicamente a un **entorno académico/local de pruebas** y no a un sistema en producción.
- El formulario de la sección **Contacto** en `Homepage/` es demostrativo (validación client-side sin envío real al backend).
