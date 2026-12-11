# Click 21 Noticias

Sitio editorial en español construido con Laravel 13, Blade, Tailwind CSS 4, JavaScript vanilla y TinyMCE. La portada sigue una estética de periódico cultural: tonos cálidos, tipografía editorial, una historia principal y secciones que el equipo puede reorganizar.

## Requisitos

- PHP 8.3 o posterior y Composer.
- Node.js 20.19 o posterior y npm.
- SQLite para desarrollo (incluido por defecto) o MySQL.

## Instalación local

```bash
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
php artisan migrate --seed
php artisan storage:link
php artisan click21:admin
npm run build
php artisan serve
```

En Windows PowerShell, usa `Copy-Item .env.example .env` solo cuando todavía no tengas un `.env`; conserva las variables de entorno que ya configuraste.

Abre `http://127.0.0.1:8000`. El comando `php artisan click21:admin` crea el acceso editorial de forma interactiva y solicita una contraseña de al menos 12 caracteres. El panel está en `/admin`.

Para usar MySQL, cambia `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env` antes de migrar.

## Cómo funciona el panel

- **Noticias:** el editor reúne título, slug editable, contenido enriquecido, imagen de portada, texto alternativo, categoría, etiquetas, SEO y publicación en un solo formulario. Las categorías y etiquetas escritas ahí se crean al guardar.
- **Portada y secciones:** arrastra noticias publicadas entre los bloques de inicio o asígnalas con el selector accesible, marca la historia principal y guarda la distribución. Los bloques se pueden crear, renombrar, activar, pausar o eliminar.
- **Páginas temáticas:** cada categoría tiene su propia URL editable, por ejemplo `/seguridad`. Puedes cambiar el slug en el administrador de secciones; las URL anteriores redirigen automáticamente. Las noticias se consultan en `/noticias/mi-historia`.
- **Multimedia:** las imágenes de portada y las imágenes insertadas desde TinyMCE se validan y almacenan en el disco público de Laravel.

## Verificación

```bash
php artisan test
npm run build
```

El proyecto usa SQLite local para que la primera instalación funcione sin configurar un servidor de base de datos. Antes de publicar, configura credenciales, `APP_URL`, `APP_DEBUG=false`, HTTPS, permisos de almacenamiento y una base de datos de producción.
