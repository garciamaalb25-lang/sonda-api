# SONDA API

API en Laravel de SONDA, la app de pesca submarina y apnea. La consumen la app móvil (Flutter) y la web de administración (Angular).

## Puesta en marcha

Requiere PHP 8.4 y Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

El seeder crea el administrador `test@example.com` con contraseña `password` y datos de prueba para todas las tablas.

## Endpoints

Todos van bajo `/api` y, salvo `register` y `login`, requieren el token (`Authorization: Bearer <token>`).

| Recurso | Ruta | Quién puede modificar |
|---|---|---|
| Zonas, previsiones, mareas, licencias | `zones`, `forecasts`, `tides`, `licenses` | Administrador |
| Usuarios | `users` | Administrador |
| Spots, reportes del mar, quedadas, anuncios y fotos | `spots`, `sea-reports`, `meetups`, `ads`, `ad-photos` | Su autor o el administrador |
| Apuntarse y salirse de una quedada | `POST meetups/{id}/join`, `DELETE meetups/{id}/leave` | Cualquier usuario que no sea invitado |

## Postman

Importa `SONDA.postman_collection.json`, ejecuta primero `Auth > Login (admin)` (guarda el token solo) y prueba el resto de carpetas. La variable `API_BASE_URL` apunta a `http://localhost:8000/api`.
