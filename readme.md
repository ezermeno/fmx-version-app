# FMX Version App

[![Packagist Version](https://img.shields.io/packagist/v/ezermeno/fmx-version-app)](https://packagist.org/packages/ezermeno/fmx-version-app)
[![Total Downloads](https://img.shields.io/packagist/dt/ezermeno/fmx-version-app)](https://packagist.org/packages/ezermeno/fmx-version-app)
[![PHP Version Require](https://img.shields.io/packagist/php-v/ezermeno/fmx-version-app)](https://packagist.org/packages/ezermeno/fmx-version-app)
[![License](https://img.shields.io/packagist/l/ezermeno/fmx-version-app)](https://packagist.org/packages/ezermeno/fmx-version-app)

![Laravel](https://img.shields.io/badge/Laravel-10%20%7C%2011%20%7C%2012-red)


Un paquete para Laravel que permite **exponer la versión de una aplicación basada en el commit de Git**, de forma **segura para producción** y totalmente compatible con `config:cache`.

> ✅ Git se utiliza **solo en build-time**  
> ❌ Nunca se ejecuta Git en runtime

---

## ✨ Características

- ✅ Versión basada en el commit actual
- ✅ Seguro para producción (no depende de `.git`)
- ✅ Compatible con `config:cache`
- ✅ Ideal para CI/CD, Docker, Forge y Vapor
- ✅ Incluye comandos Artisan
- ✅ Facade listo para usar

---

## 📦 Instalación

Instala el paquete vía Composer:

```bash
composer require ezermeno/fmx-version-app
```

Laravel registrará automáticamente el service provider mediante auto‑discovery.


⚙️ Publicar configuración (opcional)

```bash
php artisan vendor:publish --tag=config
```


Esto publicará el archivo de configuración:

```bash
config/fmx-version-app.php
```

🚀 Generar la versión desde Git (build-time)

Este comando obtiene el commit actual de Git y actualiza la versión configurada de la aplicación.

```bash
php artisan fmxvapp:update

```
⚠️ Este comando debe ejecutarse solo en local, CI o durante el deploy, nunca en runtime.

Uso recomendado en CI/CD

```bash

php artisan fmxvapp:update
php artisan config:clear
php artisan config:cache


```

🖥️ Ver la versión por consola

```bash

php artisan fmxvapp:version

```

Ejemplo de salida:


```bash


Version: a3f91c2
Build at: 2026-04-30T05:41:00Z


```

🧩 Uso dentro de la aplicación

Mediante Facade

```bash

use Ezermeno\FmxVersionApp\Facades\FmxVersionApp;

FmxVersionApp::version();
FmxVersionApp::buildAt();
FmxVersionApp::toArray();

```

Resultado:

```bash


[
    'version' => 'a3f91c2',
    'build_at' => '2026-04-30T05:41:00Z',
];

```

Desde la configuración

```bash

config('fmx-version-app.version');
config('fmx-version-app.build_at');

```

📡 Ejemplo de endpoint API

```bash


use Ezermeno\FmxVersionApp\Facades\FmxVersionApp;

Route::get('/version', function () {
    return response()->json(FmxVersionApp::toArray());
});


```

Respuesta:

```bash


{
  "version": "a3f91c2",
  "build_at": "2026-04-30T05:41:00Z"
}


```


