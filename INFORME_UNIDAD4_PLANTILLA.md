# Reporte — Proyecto Unidad 4: Integración Continua y Despliegue

**Equipo / integrantes:** ____________  **Grupo:** ______  **Fecha:** ______
**Repositorio:** https://github.com/____/____  **URL pública:** https://____.up.railway.app

> Para cada punto: (A) captura de lo que se pide mostrar, (B) captura de ejecución, (C) explicación con tus palabras.
> Las explicaciones son **borradores**: reescríbelas.

## 1. Git y GitHub
**A. Mostrar:** repositorio, commits de todos los integrantes (pestaña *Commits* o `git log --oneline --graph`), ramas usadas (pestaña *Branches*).
**C. Explicar (borrador):** El flujo básico es: `git pull` para traer cambios, trabajar en una rama (`git checkout -b mi-rama`), `git add` + `git commit -m "mensaje descriptivo"`, `git push` y abrir un pull request hacia `main`. Cada integrante hizo al menos 5 commits significativos.

## 2. Integración Continua (CI)
**A. Mostrar:** `.github/workflows/laravel.yml`, pestaña *Actions* con las pruebas ejecutándose y un pipeline exitoso (check verde).
**C. Explicar (borrador):** CI es la práctica de integrar el código de todos con frecuencia y validarlo automáticamente en cada push. Automatizar las pruebas detecta errores temprano, evita subir código roto a `main` y da confianza al desplegar.

## 3. Pruebas automáticas
**A. Mostrar:** al menos 3 pruebas (código de `tests/Feature/...`) y la salida de `php artisan test`.
**C. Explicar:** qué valida cada una, por ejemplo:
- `test_dashboard_requiere_autenticacion`: un visitante sin sesión es redirigido a `/login`.
- `test_login_con_password_incorrecto_muestra_error`: credenciales malas devuelven error y no inician sesión.
- `test_cliente_registra_un_producto_en_la_base_de_datos`: el alta de un producto se guarda en BD y su imagen en disco.
- `test_codigo_2fa_expirado_es_rechazado`: un código vencido no permite entrar.

## 4. Despliegue Cloud
**A. Mostrar:** plataforma (Railway), URL pública funcionando, variables configuradas (captura de *Variables* **ocultando** `APP_KEY` y contraseñas).
**C. Explicar (borrador):** En desarrollo se usa `APP_ENV=local`, `APP_DEBUG=true`, SQLite y el servidor `php artisan serve` en tu PC. En producción se usa `APP_ENV=production`, `APP_DEBUG=false` (para no mostrar errores internos), una base de datos de servidor (MySQL), variables de entorno en la plataforma en lugar del archivo `.env`, y una URL pública con HTTPS.

## 5. Despliegue Continuo (CD)
**A. Mostrar:** en Railway, *Settings → Source* con la rama `main` y **Wait for CI** activado; un deploy disparado automáticamente por un push.
**C. Explicar (borrador):** CD despliega automáticamente cada cambio que pasó las pruebas. Ventajas: entregas más rápidas y frecuentes, menos errores manuales, y siempre hay una versión estable en línea porque si el CI falla no se despliega.
