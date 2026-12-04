# 📦 CRUD Rápido en Laravel Integrado con Autenticación

![PHP](https://img.shields.io/badge/PHP-8.4.15-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-InnoDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![CRUD Generator](https://img.shields.io/badge/Ibex-CRUD_Generator-0D6EFD?style=for-the-badge&logo=laravel&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-6.x-646CFF?style=for-the-badge&logo=vite&logoColor=white)

Laboratorio #2 de **Desarrollo de un CRUD Rápido en Laravel**, de la materia *Desarrollo Web* (Licenciatura en Ciberseguridad, Universidad Tecnológica de Panamá).

El objetivo de esta práctica es implementar un módulo completo de gestión de productos (**Crear, Leer, Actualizar y Eliminar**) mediante el paquete `ibex/crud-generator`, integrándolo con el sistema de autenticación de `laravel/ui` y aplicando protección contra asignación masiva (`$fillable`) bajo el patrón **Modelo-Vista-Controlador (MVC)**.

## 📌 ¿De qué trata? (Arquitectura MVC)

El módulo de productos sigue la separación de responsabilidades de Laravel:

| Capa / Carpeta | Rol en MVC | Archivos clave en este laboratorio |
|---|---|---|
| **Modelos** (`app/Models/`) | Representan las tablas de MySQL y definen los campos habilitados para asignación masiva. | `Product.php` (`$fillable = ['description', 'price', 'stock']`) y `User.php`. |
| **Vistas** (`resources/views/`) | Plantillas Blade con Bootstrap 5 para listar, crear, editar y consultar registros. | `product/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`, `form.blade.php` y `home.blade.php`. |
| **Controladores y Requests** (`app/Http/`) | Gestionan las acciones RESTful y validan los datos antes de guardarlos en la base de datos. | `ProductController.php` (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) y `ProductRequest.php`. |
| **Rutas** (`routes/web.php`) | Registran en una sola línea todas las rutas HTTP del recurso `products`. | `Route::resource('products', ProductController::class);` y `Auth::routes();`. |

## 📁 Contenido del repositorio

| Ruta | Qué hace |
|---|---|
| `app/Models/Product.php` | Modelo Eloquent de productos con protección `$fillable` contra asignación masiva. |
| `app/Http/Controllers/ProductController.php` | Controlador CRUD con paginación y mensajes flash de confirmación (`success`). |
| `app/Http/Requests/ProductRequest.php` | Reglas de validación para `description`, `price` y `stock`. |
| `config/crud.php` | Archivo de configuración publicado por `ibex/crud-generator`. |
| `database/migrations/2026_10_09_000001_create_products_table.php` | Migración que crea la tabla `products` (`id`, `description`, `price`, `stock`, `timestamps`). |
| `database/seeders/DatabaseSeeder.php` | Inserta un usuario de prueba y 3 productos iniciales al migrar con `--seed`. |
| `database/backup_crud_rapido1.sql` | Respaldo SQL exportado de la base de datos `crud_rapido1`. |
| `resources/views/product/` | Vistas Blade del CRUD de productos. |

## 🛠️ Requisitos previos

- **Sistema Operativo:** Windows 11.
- **Servidor local:** WampServer (Apache + MySQL/MariaDB con motor `InnoDB`).
- **PHP y Composer:** PHP 8.4.15 (en el PATH de Windows) y Composer estable.
- **Paquetes Laravel:** `laravel/ui` (Bootstrap 5) e `ibex/crud-generator --dev`.
- **Node.js y NPM:** Compilación de estilos y scripts con Vite.
- **Editor de código:** Visual Studio Code.

## 🚀 Flujo de comandos y uso

1. Clona o ubica el proyecto dentro de `C:\wamp64\www\practicas\`:

   ```bash
   git clone [https://github.com/SicParvisMagnaD/crud_rapido.git](https://github.com/SicParvisMagnaD/crud_rapido.git)
   cd crud_rapido
   ```

2. Crea la base de datos `crud_rapido1` en phpMyAdmin (`utf8mb4_unicode_ci`) y configura `.env`.

3. Secuencia completa de comandos utilizados:

   ```bash
   # 1. Dependencias base, clave y limpieza de configuración
   composer install
   php artisan key:generate
   php artisan config:clear
   php artisan config:cache

   # 2. Autenticación con Bootstrap
   composer require laravel/ui
   php artisan ui bootstrap --auth

   # 3. Creación del modelo Product con su migración y ejecución con seeders
   php artisan make:model Product -m
   php artisan migrate --seed

   # 4. Instalación, publicación y generación automática del CRUD
   composer require ibex/crud-generator --dev
   php artisan vendor:publish --tag=crud
   php artisan make:crud products
   composer dump-autoload

   # 5. Compilación de assets y ejecución del servidor local
   npm install
   npm run build
   composer run dev
   ```

4. Inicia sesión en `http://127.0.0.1:8000/login` y haz clic en **Ir a Productos** desde `/home` para entrar a `http://127.0.0.1:8000/products`.

## 🗄️ Base de datos y respaldo

El sistema opera sobre MySQL en el puerto `3306` con motor `InnoDB`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud_rapido1
DB_USERNAME=root
DB_PASSWORD=
```

### Comandos de migraciones utilizados

- `php artisan make:model Product -m`: Genera simultáneamente el modelo `Product` y la migración `create_products_table`.
- `php artisan migrate --seed`: Crea todas las tablas en `crud_rapido1` y ejecuta `DatabaseSeeder` para cargar datos iniciales.
- `php artisan route:list`: Verifica las 7 rutas RESTful generadas por `Route::resource('products', ProductController::class)`.

> **Respaldo:** La copia de seguridad de la base de datos `crud_rapido1` se mantiene en [`database/backup_crud_rapido1.sql`](database/backup_crud_rapido1.sql).

## 🧪 Resultados obtenidos

### 1. Dashboard (`/home`) y listado de productos (`/products`)

Desde el panel autenticado se accede al módulo de productos, donde se listan los registros paginados con sus botones de acción (**Ver**, **Editar** y **Eliminar**).

<!-- 📸 PEGA AQUÍ la captura de la tabla /products (guárdala como capturas/01_products_index.png) -->
![Listado de productos](capturas/01_products_index.png)

### 2. Creación y edición de productos (`/products/create` y `/products/{id}/edit`)

El formulario reutilizable (`form.blade.php`) valida los campos obligatorios y muestra mensajes de confirmación tras guardar o actualizar cada producto.

<!-- 📸 PEGA AQUÍ la captura del formulario de creación/edición (guárdala como capturas/02_products_form.png) -->
![Formulario de producto](capturas/02_products_form.png)

### 3. Vista de detalle (`/products/{id}`) y respaldo en phpMyAdmin

Consulta individual del producto y verificación de los registros almacenados en la tabla `products` de `crud_rapido1`.

<!-- 📸 PEGA AQUÍ la captura de la tabla products en phpMyAdmin (guárdala como capturas/03_phpmyadmin_products.png) -->
![Tabla products en phpMyAdmin](capturas/03_phpmyadmin_products.png)

## 🔧 Dificultades y soluciones

- **Error `Call to undefined method ...::middleware()` en Laravel 12.**
  Se modificó `app/Http/Controllers/Controller.php` para que extienda de `Illuminate\Routing\Controller as BaseController`, permitiendo que los controladores de autenticación funcionen correctamente.
- **Error de longitud de cadena en índices MySQL (`Specified key was too long`).**
  Se configuró `Schema::defaultStringLength(191);` en `app/Providers/AppServiceProvider.php`.
- **Desajuste entre el nombre de la base de datos en phpMyAdmin (`crud_rapido1`) y `.env`.**
  Se actualizó `DB_DATABASE=crud_rapido1` en `.env` y se corrieron `php artisan config:clear` y `php artisan config:cache` antes de ejecutar `php artisan migrate --seed`.
- **Paginación sin estilos de Bootstrap 5 y manifiesto de Vite.**
  Se añadió `Paginator::useBootstrapFive();` en `AppServiceProvider.php` y se compilaron los assets con `npm install && npm run build`.

## 📚 Referencias

- [Documentación oficial de Laravel 12.x — Eloquent ORM & Resource Controllers](https://laravel.com/docs/12.x)
- [Ibex Laravel CRUD Generator](https://github.com/awais-vteams/laravel-crud-generator)
- [Repositorio oficial de Laravel UI](https://github.com/laravel/ui)
- Fong, I. (2026). *Guía del Laboratorio #2 de CRUD con Laravel — Acercamiento a un CRUD rápido en Laravel*. FISC, Universidad Tecnológica de Panamá.

## 📅 Fechas del laboratorio

- **Fecha de ejecución:** 09 de octubre de 2026
- **Fecha de entrega:** 16 de octubre de 2026

## 👨‍💻 Autor

Este laboratorio ha sido desarrollado por el estudiante de la Universidad Tecnológica de Panamá:

- **Nombre:** Javier Vallarino (8-1040-1488)
- **Correo:** javier.vallarino@utp.ac.pa
- **Curso:** Desarrollo Web, grupo 1S3122 — Licenciatura en Ciberseguridad, Facultad de Ingeniería de Sistemas Computacionales
- **Instructor del Laboratorio:** Ing. Irina Fong.