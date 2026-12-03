# Mini E-commerce Laravel (2FA, Policies, Discos, Mailables)

Estos archivos se **superponen sobre un proyecto Laravel 11 o 12 nuevo** (no incluyen `vendor/`).

## 1. Instalación

```bash
composer create-project laravel/laravel ecommerce
cd ecommerce
```

Copia el contenido de esta carpeta dentro de `ecommerce/` **reemplazando** los archivos existentes
(`bootstrap/app.php`, `config/auth.php`, `config/filesystems.php`, `routes/web.php`, `app/Http/Controllers/Controller.php`, `database/seeders/DatabaseSeeder.php`).

Borra lo que sobra del proyecto base:

```bash
rm database/migrations/0001_01_01_000000_create_users_table.php   # usamos la tabla "usuarios"
rm app/Models/User.php
rm database/factories/UserFactory.php
```

## 2. `.env`

```env
APP_URL=http://localhost:8000
DB_CONNECTION=sqlite            # o mysql con tus credenciales
SESSION_DRIVER=file             # la tabla sessions venía en la migración borrada
CACHE_STORE=file
MAIL_MAILER=log                 # el correo se escribe en storage/logs/laravel.log
# Para correo real (Mailtrap/Gmail) cambia MAIL_MAILER=smtp y rellena MAIL_HOST, MAIL_PORT, MAIL_USERNAME...
```

## 3. Arranque

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

## 4. Cuentas de prueba

| Rol | Usuario | Contraseña |
|---|---|---|
| Administrador | `admin` | `nimda` |
| Gerente | `gerente1`, `gerente2` | `Password123` |
| Vendedor (cliente) | `vendedor1` … `vendedor6` | `Password123` |
| Comprador (cliente) | `comprador1` … `comprador10` | `Password123` |

Con `MAIL_MAILER=log`, el código 2FA aparece en `storage/logs/laravel.log` (busca "Tu código de verificación").
La bitácora de logins queda en `storage/logs/login.log`.

## 5. Mapa de archivos por punto de la lista de verificación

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

## 6. Cómo generar las evidencias (capturas)

1. **2FA**: login con `admin`/`nimda` → copia el código del log → prueba un código erróneo, uno correcto y uno expirado
   (para expirarlo: `UPDATE codigos_2fa SET expira_en = datetime('now','-1 minute')` en tu cliente de BD, o espera 5 min).
2. **Archivos**: entra como `vendedor1`, crea un producto con 2–3 imágenes. Entra como `comprador1`, compra un producto
   subiendo un ticket (PDF/PNG). Muestra `storage/app/public/productos/...` y `storage/app/private/tickets_privados/tickets/...`.
   Intenta abrir el ticket con otro cliente (403).
3. **Policies**: recorre cada rol y toma capturas de acceso permitido y denegado (403): gerente editando un gerente → 403, cliente abriendo ticket ajeno → 403, cliente en `/admin/dashboard` → 403.
4. **Notificaciones**: entra como `gerente1`, valida una venta pendiente y captura los dos correos en el log (o Mailtrap).
5. **Dashboard**: como `admin`, `/admin/dashboard`.
6. **Validaciones**: crea un producto con nombre vacío, precio `-5`, sin categorías y un PDF como imagen.

## 7. Notas

- El código no pudo ejecutarse en el entorno donde se generó (sin red para instalar Laravel); solo se verificó la sintaxis PHP.
  Si al correrlo ves algún error, pégalo y lo corregimos.
- No se usa ningún paquete de autenticación; el 2FA es completamente manual.
- Ni controladores ni vistas comparan roles con `if`: todo pasa por Policies (`authorize`, `@can`). Los `if/match` de rol viven solo dentro de las Policies.
- Las consultas del dashboard usan solo relaciones Eloquent (sin `DB::raw` ni SQL directo). `DB::transaction` se usa únicamente para agrupar el cambio de estado y el descuento de stock.
