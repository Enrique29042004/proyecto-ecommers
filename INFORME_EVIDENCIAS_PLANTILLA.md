# Reporte de Evidencias — Mini Proyecto E-commerce Laravel

**Alumno:** ____________  **Grupo:** ______  **Fecha:** ______

> Reglas del documento: seguir ESTE orden, **máximo 1 captura por página**, y en cada punto incluir
> (A) captura del código, (B) captura de ejecución, (C) explicación breve con tus propias palabras.
> Las explicaciones de abajo son **borradores**: reescríbelas con tus palabras.

---

## 1. Autenticación 2FA
**A. Código** (capturas, una por página):
- `app/Http/Controllers/Auth/LoginController.php` (métodos `login` y `verificar`)
- `app/Models/Usuario.php`
- `config/auth.php` (provider con `App\Models\Usuario::class`)
- `app/Models/Codigo2fa.php` (método `generar`)
- `app/Mail/CodigoVerificacionMail.php` + `resources/views/emails/codigo.blade.php`

**B. Ejecución:** flujo login → pantalla de código; correo con el código; código incorrecto; código correcto (entra al sistema).

**C. Explicación (borrador):** El login se hace en dos pasos. En el primero se valida usuario y contraseña con `Hash::check`; si son correctos se genera un código numérico de 6 dígitos con `random_int`, se guarda en la tabla `codigos_2fa` con expiración de 5 minutos y se envía por correo con un Mailable. El usuario aún no está autenticado: solo se guarda su id en sesión. En el segundo paso se busca un código no usado que coincida; si existe y no ha expirado se marca como usado y se llama `Auth::login()`. El modelo `Usuario` (tabla `usuarios`) reemplaza al `User` por defecto porque `config/auth.php` apunta a él en el provider `eloquent`.

---

## 2. Manejo de archivos
**A. Código:** `config/filesystems.php` (discos `public` y `privado`); `ProductoController@guardarImagenes`; `VentaController@store` (ticket); `ProductoImagen::url()` y vista `productos/show.blade.php`; `VentaController@ticket`.

**B. Ejecución:** imagen de producto visible en el navegador; ticket abierto por usuario autorizado y 403 para otro; carpetas en `storage/app/...`.

**C. Explicación (borrador):** El disco público guarda en `storage/app/public` y se expone por el enlace simbólico `public/storage` (`storage:link`), por lo que cualquiera con la URL puede ver la imagen. El disco privado (`privado`) no tiene URL ni enlace: el archivo solo puede leerse desde PHP; la ruta `ventas/{venta}/ticket` valida con la Policy `verTicket` y entrega el archivo con `Storage::disk('privado')->response()`.

---

## 3. Policies
**A. Código:** `app/Policies/VentaPolicy.php` (`verTicket`, la más compleja), `UsuarioPolicy.php` (`update`); `authorize()` en controladores; `@can` en `ventas/index.blade.php` y `layouts/app.blade.php`.

**B. Ejecución:** tabla de pruebas por rol (permitido/denegado) con capturas de 403.

**C. Explicación (borrador):** Controladores y vistas no preguntan por el rol; llaman `authorize()` o `@can` y la Policy decide. En `verTicket`: sin ticket cargado se niega; el gerente puede ver todos; el cliente solo si es el comprador o el dueño del producto; el administrador no. Así cambiar una regla implica editar un solo archivo.

---

## 4. Notificaciones
**A. Código:** `app/Mail/VentaValidadaVendedorMail.php` y `resources/views/emails/venta-vendedor.blade.php`.

**B. Ejecución:** ambos correos enviados al validar la venta (log o Mailtrap).

**C. Explicación (borrador):** El Mailable recibe la `Venta` como propiedad pública, por lo que la vista accede al producto y al comprador mediante relaciones. El asunto se personaliza en `envelope()` con el nombre del producto, y el cuerpo muestra producto, cantidad, total y datos del comprador. Se envía desde `VentaController@validar` con `Mail::to(...)->send(...)`.

---

## 5. Dashboard
**A. Código:** `routes/admin.php`, `bootstrap/app.php` (carga del archivo de rutas), `DashboardController.php`, relaciones en `Usuario`, `Producto`, `Categoria`, `Venta` (belongsTo, hasMany, belongsToMany, hasManyThrough).

**B. Ejecución:** `/admin/dashboard` con todos los resultados.

**C. Explicación (borrador):** Las métricas se calculan con relaciones: `has('productos')` para vendedores, `has('compras')` para compradores, `withCount('productos')` para productos por categoría (belongsToMany), `withSum` sobre `ventas` para el más vendido, `with('productos.ventas.comprador')` para el comprador más frecuente por categoría y `hasManyThrough` (usuario → productos → ventas) para ventas por vendedor. No hay SQL directo ni `DB::raw`.

---

## 7. Seeders
**A. Código:** los 5 seeders de `database/seeders/` y `DatabaseSeeder::run()` con `$this->call([...])`.

**B. Ejecución:** salida de `migrate:fresh --seed` y datos en BD (1 admin, 2 gerentes, 6 vendedores, 10 compradores, 3+ productos por vendedor, categorías asignadas).

**C. Explicación (borrador):** Se siembra en orden de dependencias: usuarios → categorías → productos (3 por vendedor, 1–2 categorías cada uno con `attach`) → ventas (compradores comprando productos ajenos).

---

## 8. Bitácoras
**A. Código:** `app/Services/BitacoraLogin.php` (5 métodos) y las llamadas en `LoginController` (`login` y `verificar`).

**B. Ejecución:** introducir login correcto, usuario inexistente, contraseña errónea, token inválido y token expirado; captura de `storage/logs/login.log`.

**C. Explicación (borrador):** Laravel usa Monolog mediante la fachada `Log`; cada mensaje tiene nivel (info, warning, error…) y contexto, y se envía al canal configurado. Aquí se construye un canal `single` con `Log::build()` que escribe en `storage/logs/login.log`.

---

## 9. CRUDs
**A. Código:** `ProductoController@store`, `VentaController@validar`, `CategoriaController@update`.

**B. Ejecución:** listado de productos y de categorías.

**C. Explicación (borrador):** CRUD = Create, Read, Update, Delete. Se relaciona con HTTP así: crear → POST, leer → GET, actualizar → PUT/PATCH, borrar → DELETE. `Route::resource` genera esas rutas y los formularios usan `@method('PUT')`/`@method('DELETE')` porque HTML solo envía GET y POST.

---

## 10. Validaciones
**A. Código:** `ProductoRequest::rules()` y `ProductoRequest::messages()` (también `UsuarioRequest`, `VentaRequest`).

**B. Ejecución:** formulario de producto mal llenado antes de enviar, y el mismo con errores.

**C. Explicación (borrador):** Cada formulario tiene su `FormRequest`; Laravel lo ejecuta antes del método del controlador, y si falla redirige de vuelta con `$errors` y los valores previos (`old()`). Se validan formato (regex), rangos, decimales, tipos de archivo, dimensiones de imagen, unicidad ignorando el registro actual, y reglas personalizadas (cantidad ≤ stock). Los mensajes se personalizan en `messages()`.
