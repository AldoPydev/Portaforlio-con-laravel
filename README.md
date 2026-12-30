# Portafolio Personal — Aldo Ortiz

Portafolio web personal desarrollado con Laravel. Muestra proyectos, ejercicios de programación y formación académica. Incluye un panel de administración para gestionar todo el contenido.

## Stack tecnológico

### Backend
| Tecnología | Versión |
|---|---|
| PHP | ^8.3 |
| Laravel Framework | ^13.38 |
| Laravel UI | ^4.6 |
| Laravel Tinker | ^3.0 |
| Spatie Media Library | ^11.25 |
| Spatie Laravel Permission | ^8.3 |

### Frontend
| Tecnología | Versión |
|---|---|
| Vite | 8.0.0 |
| Tailwind CSS | 4.0.0 |
| Bootstrap | 5.3.8 |
| Sass | 1.56.1 |
| Iconify (Solar) | ^1.2.13 |
| Fancybox | 6.1 (CDN) |
| Bootstrap Icons | 1.13.1 (CDN) |

### Herramientas de desarrollo
| Herramienta | Versión |
|---|---|
| pnpm | 12.14.0 |
| laravel-vite-plugin | 3.1 |
| PHPUnit | ^12.5 |
| Faker | ^1.23 |
| Laravel Pint | ^1.27 |

### Base de datos
- SQLite (desarrollo local vía XAMPP)

---

## Requisitos previos

- PHP 8.3 o superior
- Composer
- Node.js + pnpm
- XAMPP (u otro servidor local con soporte SQLite/MySQL)

---

## Instalación

```bash
# 1. Clonar el repositorio
git clone <url-del-repositorio>
cd portafolio

# 2. Instalar dependencias PHP
composer install

# 3. Configurar entorno
cp .env.example .env
php artisan key:generate

# 4. Ejecutar migraciones
php artisan migrate

# 5. Crear enlace simbólico de storage
php artisan storage:link

# 6. Instalar dependencias JS
pnpm install

# 7. Compilar assets
pnpm run build
```

> También puedes usar el script de setup automático:
> ```bash
> composer run setup
> ```

### Desarrollo con hot reload

```bash
# En terminales separadas:
php artisan serve
pnpm run dev
```

---

## Estructura del proyecto

```
portafolio/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── admin/              # Controladores del panel de administración
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── EjercicioController.php
│   │   │   │   ├── EstudioController.php
│   │   │   │   ├── ProyectoController.php
│   │   │   │   └── UserController.php
│   │   │   ├── Auth/               # Controladores de autenticación (Laravel UI)
│   │   │   ├── ContactController.php
│   │   │   └── HomeController.php
│   │   ├── Middleware/
│   │   │   └── Honeypot.php        # Protección anti-spam en formulario de contacto
│   │   └── Requests/               # Form Requests con validaciones
│   │       ├── ContactRequest.php
│   │       ├── EjercicioRequest.php
│   │       ├── EstudioRequest.php
│   │       └── ProyectoRequest.php
│   ├── Models/
│   │   ├── Contact.php
│   │   ├── Ejercicio.php
│   │   ├── Estudio.php
│   │   ├── Proyecto.php            # Implementa HasMedia (Spatie)
│   │   └── User.php
│   ├── Traits/
│   │   └── HandlesModelImage.php   # Lógica reutilizable de gestión de imágenes
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── migrations/                 # Esquema de base de datos
│   └── seeders/
├── resources/
│   ├── css/app.css                 # Tailwind CSS v4
│   ├── sass/app.scss               # Bootstrap + estilos personalizados
│   ├── js/
│   └── views/
│       ├── admin/                  # Vistas del panel de administración
│       ├── auth/                   # Vistas de autenticación
│       ├── errors/                 # Páginas de error (401–503)
│       ├── layouts/
│       │   └── main.blade.php      # Layout principal del sitio
│       ├── public/                 # Vistas públicas (index + show por entidad)
│       └── welcome/
│           ├── home.blade.php      # Página de inicio
│           └── contacto.blade.php  # Formulario de contacto
├── routes/
│   ├── web.php                     # Rutas públicas
│   └── admin.php                   # Rutas del panel (prefijo /admin)
└── public/
    ├── images/                     # Imágenes estáticas del sitio
    ├── files/                      # Archivos descargables (CV)
    └── storage/                    # Enlace simbólico al storage de Laravel
```

---

## Esquema de base de datos

### `contacts`
| Columna | Tipo | Notas |
|---|---|---|
| id | bigint | PK |
| name | string(100) | Requerido |
| asunto | string(100) | Requerido |
| email | string(100) | — |
| message | text | — |
| phone | text | — |
| timestamps | — | created_at, updated_at |

### `estudios`
| Columna | Tipo | Notas |
|---|---|---|
| id | bigint | PK |
| titulo | string(150) | Requerido |
| plataforma | string(150) | Nullable |
| proyectos | string(150) | Nullable |
| repositorio | string(255) | Nullable |
| fecha | date | Nullable |
| descripcion | text | Requerido |
| imagen | string(255) | Ruta en storage |

### `ejercicios`
| Columna | Tipo | Notas |
|---|---|---|
| id | bigint | PK |
| titulo | string(150) | Requerido |
| imagen | string(255) | Ruta en storage |
| lenguaje | string(150) | Requerido |
| descripcion | text | Requerido |
| pseudocodigo | text | Requerido |
| solucion | text | Requerido |
| respuesta | string(150) | Requerido |

### `proyectos`
| Columna | Tipo | Notas |
|---|---|---|
| id | bigint | PK |
| titulo | string(150) | Requerido |
| fecha | date | Nullable |
| lenguaje | string(150) | Nullable |
| repositorio | string(255) | Nullable |
| justifica | text | Nullable |
| descripcion | text | Requerido |
| imagen | string(255) | Imagen principal |

> Las imágenes de galería de proyectos se gestionan con Spatie Media Library en la tabla `media`.

---

## Rutas

### Públicas (`routes/web.php`)

| Método | URI | Acción |
|---|---|---|
| GET | `/` | Página de inicio |
| GET | `/estudios` | Listado de estudios |
| GET | `/estudios/{estudio}` | Detalle de un estudio |
| GET | `/ejercicios` | Listado de ejercicios |
| GET | `/ejercicios/{ejercicio}` | Detalle de un ejercicio |
| GET | `/proyectos` | Listado de proyectos |
| GET | `/proyectos/{proyecto}` | Detalle de un proyecto |
| GET | `/contacto` | Formulario de contacto |
| POST | `/contacto` | Enviar mensaje (con Honeypot) |

### Administración (`routes/admin.php`, prefijo `/admin`)

| Método | URI | Acción |
|---|---|---|
| GET | `/admin/dashboard` | Panel de control |
| GET | `/admin/ejercicios/index` | Tabla de ejercicios |
| POST | `/admin/ejercicios` | Crear ejercicio |
| GET | `/admin/ejercicios/{id}/edit` | Editar ejercicio |
| PUT | `/admin/ejercicios/{id}` | Actualizar ejercicio |
| DELETE | `/admin/ejercicios/{id}` | Eliminar ejercicio |
| GET | `/admin/estudios/index` | Tabla de estudios |
| POST | `/admin/estudios` | Crear estudio |
| GET | `/admin/estudios/{id}/edit` | Editar estudio |
| PUT | `/admin/estudios/{id}` | Actualizar estudio |
| DELETE | `/admin/estudios/{id}` | Eliminar estudio |
| GET | `/admin/proyectos/index` | Tabla de proyectos |
| POST | `/admin/proyectos` | Crear proyecto (con galería) |
| PUT | `/admin/proyectos/{id}` | Actualizar proyecto |
| DELETE | `/admin/proyectos/{id}` | Eliminar proyecto |
| GET | `/admin/users` | Listado de usuarios |
| POST | `/admin/users` | Crear usuario |
| PUT | `/admin/users/{id}` | Actualizar usuario |
| DELETE | `/admin/users/{id}` | Eliminar usuario |
| GET | `/admin/contacto` | Bandeja de mensajes |
| GET | `/admin/contacto/{id}` | Ver mensaje (JSON) |
| DELETE | `/admin/contacto/{id}` | Eliminar mensaje |

---

## Funcionalidades

### Sitio público

**Inicio** — Presentación personal con foto, nombre, rol profesional, descripción y botones de acceso a Proyectos y descarga de CV.

**Conocimientos** — Listado de cursos y formación con imagen, plataforma, fecha y descripción. Cada item tiene vista de detalle.

**Ejercicios** — Catálogo de ejercicios de programación. Cada uno incluye pseudocódigo, solución en código, lenguaje y resultado esperado.

**Proyectos** — Galería de proyectos con imagen principal, tecnologías usadas, link al repositorio y galería de imágenes adicional con lightbox (Fancybox).

**Contacto** — Formulario con nombre, asunto, correo y mensaje. Protegido contra bots con un campo honeypot: si el campo oculto se envía con valor, la petición se rechaza con 401.

### Panel de administración (`/admin`)

Accesible para usuarios con sesión activa. El menú de navegación muestra el enlace al admin solo para el rol `Administrador` (directiva `@role` de Spatie).

El dashboard presenta cinco tarjetas con acceso rápido a: Usuarios, Estudios, Ejercicios, Proyectos y Correos.

Cada sección ofrece CRUD completo:
- **Usuarios** — Crear, editar y eliminar usuarios. Asignación de roles mediante Spatie Permission.
- **Estudios** — Gestión de formación con subida/reemplazo/eliminación de imagen.
- **Ejercicios** — Gestión de ejercicios con imagen. Usa el trait `HandlesModelImage` para actualizar la imagen de forma segura (dentro de una transacción DB, borrando la imagen anterior solo si la operación tuvo éxito).
- **Proyectos** — Gestión de proyectos con imagen principal y galería múltiple via Spatie Media Library. Permite eliminar imágenes individuales de la galería por ID.
- **Contacto** — Bandeja de mensajes recibidos. El cuerpo de cada mensaje se carga via AJAX en formato JSON sin recargar la página.

### Autenticación

Implementada con Laravel UI. El registro está deshabilitado públicamente y solo accesible para usuarios ya autenticados, lo que impide la creación de cuentas no autorizadas.

---

## Gestión de imágenes

El proyecto maneja dos estrategias según la entidad:

**Storage local** (Estudios, Ejercicios, imagen principal de Proyectos)  
Las imágenes se guardan en `storage/app/public/{entidad}/` y se acceden vía el enlace simbólico `public/storage`. El trait `HandlesModelImage` centraliza la lógica de actualización: sube la nueva imagen, actualiza el modelo en una transacción y elimina la anterior solo si todo fue exitoso. Si la transacción falla, elimina el archivo recién subido para evitar huérfanos.

**Spatie Media Library** (Galería de Proyectos)  
La colección `gallery` del modelo `Proyecto` almacena múltiples imágenes en la tabla `media`. Al guardar, genera automáticamente dos conversiones:
- `webp` — imagen completa en formato WebP.
- `thumb` — miniatura 300×200px en WebP con nitidez aumentada.

---

## Seguridad

- **Honeypot** — Middleware personalizado que rechaza peticiones donde el campo oculto `honeypot` tiene valor. Aplicado a la ruta POST `/contacto`.
- **CSRF** — Protección estándar de Laravel activa en todos los formularios.
- **Form Requests** — Toda entrada pasa por clases `FormRequest` con reglas de validación declarativas antes de llegar a los controladores.
- **Control de roles** — Spatie Permission gestiona roles y permisos. Los middlewares `role`, `permission` y `role_or_permission` están registrados como alias.
- **Registro restringido** — La ruta de registro solo está disponible para sesiones activas.

---

## Tests

```bash
# Limpiar caché de configuración y ejecutar tests
composer run test

# O directamente:
php artisan test
```

Los tests se encuentran en `tests/Feature/` y `tests/Unit/`.

---

## Autor

**Aldo Ortiz** — Ingeniero en Sistemas | Desarrollador Web Backend
