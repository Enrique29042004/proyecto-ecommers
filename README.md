# Mini E-commerce Laravel (2FA, Policies, CI y despliegue en Railway)

Laravel 12 · PHP 8.2+ · Autenticación manual con 2FA · Policies · GitHub Actions · Docker/Railway.

Este repositorio ya es un proyecto Laravel **completo** (incluye `composer.json`, `artisan`, etc.). Solo faltan `vendor/` y `.env`, que se generan con los pasos de abajo.

## 1. Ejecutarlo en tu PC

Requisitos: PHP 8.2 o superior con las extensiones `pdo_sqlite`, `mbstring`, `zip`, `gd` y `fileinfo`, y [Composer](https://getcomposer.org).

```bash
composer install
cp .env.example .env            # en Windows (CMD): copy .env.example .env
php artisan key:generate
touch database/database.sqlite  # en Windows (CMD): type nul > database\database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve               # http://localhost:8000
```

Con `MAIL_MAILER=log` (valor por defecto) el código 2FA no se envía por correo: aparece en `storage/logs/laravel.log` (busca "Tu código de verificación").
La bitácora de logins queda en `storage/logs/login.log`.

### Cuentas de prueba

| Rol | Usuario | Contraseña |
|---|---|---|
| Administrador | `admin` | `nimda` |
| Gerente | `gerente1`, `gerente2` | `Password123` |
| Vendedor (cliente) | `vendedor1` … `vendedor6` | `Password123` |
| Comprador (cliente) | `comprador1` … `comprador10` | `Password123` |

## 2. Pruebas automáticas

```bash
php artisan test
```

Las pruebas usan SQLite en memoria (ver `phpunit.xml`), así que no tocan tu base de datos de desarrollo. Están en `tests/Feature/`:

| Archivo | Qué valida |
|---|---|
| `AutenticacionTest.php` | Login responde 200; `/` y `/admin/dashboard` exigen sesión; login incorrecto muestra error; login correcto genera y envía el código 2FA; código 2FA correcto, incorrecto y expirado |
| `ProductoTest.php` | Usuario autenticado ve el catálogo; un cliente registra un producto con imagen (queda en BD y en disco); datos inválidos no se guardan |
| `PoliticasAccesoTest.php` | Cliente → 403 en el dashboard; administrador → 200; gerente no publica productos ni edita a otro gerente; el ticket privado solo lo ve quien participa en la venta |

## 3. Integración Continua (GitHub Actions)

`.github/workflows/laravel.yml` se ejecuta en cada `push` y en cada pull request hacia `main`. Pasos: clonar repositorio → instalar PHP 8.3 → `composer install` → configurar `.env` y `APP_KEY` → crear SQLite → `migrate` → `db:seed` → `php artisan test`.

## 4. Despliegue en Railway

El despliegue usa el `Dockerfile` (PHP 8.3 + Apache) y `railway.json`. Al arrancar, `docker/start.sh` ejecuta `migrate --force` y, si `RUN_SEEDERS=true`, los seeders.

Variables de entorno que debe tener el servicio web en Railway:

| Variable | Valor |
|---|---|
| `APP_NAME` | `Mini E-commerce` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | resultado de `php artisan key:generate --show` (empieza con `base64:`) |
| `APP_URL` | la URL pública que asigne Railway (`https://...up.railway.app`) |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` / `DB_PORT` / `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` | `${{MySQL.MYSQLHOST}}`, `${{MySQL.MYSQLPORT}}`, `${{MySQL.MYSQLDATABASE}}`, `${{MySQL.MYSQLUSER}}`, `${{MySQL.MYSQLPASSWORD}}` (el nombre `MySQL` debe coincidir con el de tu servicio de base de datos) |
| `SESSION_DRIVER` / `CACHE_STORE` / `QUEUE_CONNECTION` | `file` / `file` / `sync` |
| `LOG_CHANNEL` | `stderr` (así los logs, incluido el código 2FA, se ven en Railway) |
| `MAIL_MAILER` | `log` (o `smtp` con `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` para correo real) |
| `RUN_SEEDERS` | `true` |

### Despliegue continuo (CD)

El servicio de Railway está conectado al repositorio de GitHub (rama `main`) con **Autodeploy** y **Wait for CI** activados: cada push a `main` dispara el pipeline de GitHub Actions y Railway solo despliega si las pruebas pasan.

## Mapa de archivos (Mini Proyecto anterior)

| Punto | Archivos |
|---|---|
| 1. 2FA | `Auth/LoginController.php`, `Models/Usuario.php`, `config/auth.php`, `Models/Codigo2fa.php`, `Mail/CodigoVerificacionMail.php`, `views/emails/codigo.blade.php` |
| 2. Archivos | `config/filesystems.php`, `ProductoController@guardarImagenes`, `VentaController@store` y `@ticket`, `ProductoImagen::url()` |
| 3. Policies | `app/Policies/*`, `VentaController`/`UsuarioController` (`authorize`), vistas (`@can`) |
| 4. Notificaciones | `Mail/VentaValidadaVendedorMail.php`, `views/emails/venta-vendedor.blade.php` |
| 5. Dashboard | `routes/admin.php`, `bootstrap/app.php`, `DashboardController.php`, `Models/*` (relaciones) |
| 7. Seeders | `database/seeders/*` |
| 8. Bitácoras | `Services/BitacoraLogin.php`, `LoginController.php` |
| 9. CRUDs | `ProductoController@store`, `VentaController@validar`, `CategoriaController@update` |
| 10. Validaciones | `app/Http/Requests/*` |

