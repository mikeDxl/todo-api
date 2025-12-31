# Todo API

API REST para la aplicacion de tareas, construida con Laravel.

## Requisitos

- PHP 8.2+.
- Composer.
- MySQL o MariaDB.

## Instalacion

```bash
composer install
```

## Configuracion

1) Copia el archivo de entorno y ajusta credenciales:

```bash
cp .env.example .env
```

2) Genera la clave de la app:

```bash
php artisan key:generate
```

3) Configura la conexion a base de datos en `.env`:

```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_api
DB_USERNAME=root
DB_PASSWORD=
```

4) Ejecuta migraciones:

```bash
php artisan migrate
```

## Ejecutar en desarrollo

```bash
php artisan serve
```

Por defecto corre en `http://127.0.0.1:8000`.

## Tests (opcional)

```bash
php artisan test
```
