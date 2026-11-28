Rick & Morty Explorer (Laravel) - DAW 2026 - TP2

Aplicación web en Laravel 12 que permite explorar los personajes, episodios y ubicaciones de Rick and Morty y, para los usuarios registrados, organizarlos en listas personalizadas.

Parte de la base de datos del TP1 (que se alimenta desde The Rick and Morty API) y la reconstruye con migraciones, modelos Eloquent y un comando de importación.

Materia: Desarrollo de Aplicaciones Web (DAW 2026) - TUTI - UTN Facultad Regional Santa Fe.

Funcionalidades

Explorador público (no requiere cuenta):

Listado de personajes con búsqueda por nombre y filtros por estado y especie, paginado de a 20.
Listado de episodios y de ubicaciones, paginados de a 20.
Detalle de cada elemento y navegación entre las relaciones: personaje ↔ episodios, personaje → ubicación, ubicación → personajes.

Usuarios registrados:

Registro, inicio y cierre de sesión.
Listas personalizadas: crear listas, agregar y quitar elementos, consultar su contenido y navegar desde ellas al explorador.
Requisitos
PHP 8.2 o superior (con las extensiones pdo_mysql, mbstring, xml, curl, zip, fileinfo)
Composer
MySQL o MariaDB (con XAMPP alcanza)
Git
Conexión a internet: se usa para importar los datos de la API y para cargar Bootstrap desde un CDN

No hace falta Node.js ni npm. El diseño usa Bootstrap por CDN, así que no hay nada que compilar.

Instalación
1. Obtener el código
bash
git clone -b feature/emiliano-tp2-laravel https://github.com/emiventura863/DAW2026.git
cd DAW2026/RickAndMortyTP2

El proyecto Laravel está dentro de la subcarpeta RickAndMortyTP2. Todos los comandos siguientes se ejecutan ahí. Si se recibió como ZIP, descomprimir y entrar a esa misma carpeta.

2. Instalar las dependencias de PHP
bash
composer install
3. Crear el archivo de configuración y la clave de la app

Windows:

bash
copy .env.example .env

Linux / Mac:

bash
cp .env.example .env

Luego, en cualquier sistema:

bash
php artisan key:generate
4. Crear la base de datos

Crear una base vacía llamada rick_and_morty_laravel, con cotejamiento utf8mb4_unicode_ci (desde phpMyAdmin, pestaña Bases de datos; o por consola: CREATE DATABASE rick_and_morty_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;).

Revisar en el .env que los datos de conexión coincidan con el MySQL local. Los valores por defecto sirven para XAMPP:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rick_and_morty_laravel
DB_USERNAME=root
DB_PASSWORD=

Si MySQL usa otro puerto, usuario o contraseña, cambiarlos ahí. El .env es personal y no se sube a git.

5. Crear las tablas
bash
php artisan migrate
6. Cargar los datos desde la API
bash
php artisan rickandmorty:import

Importa, en este orden, las ubicaciones, los episodios y los personajes con sus relaciones. Tarda uno o dos minutos. Resultado esperado: 126 ubicaciones, 51 episodios y 826 personajes.

El comando se puede ejecutar varias veces sin duplicar datos (ver Decisiones de diseño).

7. Levantar el servidor
bash
php artisan serve

Abrir http://127.0.0.1:8000

Para probar las listas hay que registrarse en /register con cualquier usuario de prueba (contraseña de 8 caracteres o más).

Rutas
Ruta	Acceso	Descripción
/	Público	Página de inicio
/characters	Público	Listado de personajes (búsqueda ?search=, filtros ?status= y ?species=, paginación ?page=)
/characters/{id}	Público	Detalle del personaje, su ubicación y sus episodios
/episodes, /episodes/{id}	Público	Listado y detalle de episodios
/locations, /locations/{id}	Público	Listado y detalle de ubicaciones
/register	Público	Registro de usuarios
/login	Público	Inicio de sesión
/logout (POST)	Autenticado	Cierre de sesión
/custom-lists	Autenticado	Listas del usuario; alta de listas
/custom-lists/{id}	Autenticado	Contenido de una lista
/custom-lists/{id}/characters (POST/DELETE)	Autenticado	Agregar o quitar personajes
/custom-lists/{id}/episodes (POST/DELETE)	Autenticado	Agregar o quitar episodios
Modelo de datos
Tabla	Descripción
locations	Ubicaciones. El id viene de la API
episodes	Episodios. El id viene de la API
characters	Personajes. location_id apunta a locations
character_episode	Tabla pivote N:M entre personajes y episodios
users	Usuarios registrados
custom_lists	Listas personalizadas: user_id, name, type (characters o episodes)
custom_list_character	Pivote: personajes de cada lista
custom_list_episode	Pivote: episodios de cada lista

El modelo del TP1 se mantiene (locations, episodes, characters, character_episode) y se amplía con las tablas de usuarios y listas.

Decisiones de diseño
Migraciones en lugar de schema.sql. El esquema queda versionado en git, se crea con un solo comando y se puede deshacer.
IDs de la API sin autoincremento. En Location, Episode y Character se usa $incrementing = false, para que el id guardado sea el de la API. Las columnas son integer (con signo) en todo el esquema, porque MySQL exige el mismo tipo en una clave foránea y en la columna que referencia.
Importación idempotente. El comando usa updateOrCreate para los registros y syncWithoutDetaching para las relaciones, de modo que se puede repetir sin duplicar. Ante un error 429 (demasiados pedidos) de la API reintenta y deja una pausa entre páginas.
Un solo tipo por lista. custom_lists.type es characters o episodes. El controlador solo deja agregar personajes a listas de personajes y episodios a listas de episodios.
Sin elementos repetidos en una lista. Lo garantiza la base de datos: las tablas pivote tienen clave primaria compuesta (custom_list_id + elemento).
Cada usuario gestiona solo sus listas. Las rutas de listas están protegidas con el middleware auth, y el controlador siempre busca la lista a través del usuario autenticado ($request->user()->customLists()->findOrFail($id)). Si la lista es de otra persona, el resultado es un 404.
Contraseñas. Se guardan con hash, nunca en texto plano.
Estructura relevante
app/Http/Controllers/   Character, Episode, Location, CustomList y Auth
app/Models/             Character, Episode, Location, CustomList, User
app/Console/Commands/   ImportRickAndMorty (php artisan rickandmorty:import)
database/migrations/    Esquema de la base de datos
routes/web.php          Rutas de la aplicación
resources/views/        Vistas Blade (layouts/app.blade.php es el layout común)
public/css/             Estilos propios (rickmorty.css)
Problemas frecuentes
Error Connection: sqlite o Database file ... does not exist: el .env no apunta a MySQL. Revisar que DB_CONNECTION=mysql y que las líneas DB_* no tengan # adelante. Después: php artisan config:clear.
Unknown database 'rick_and_morty_laravel': falta crear la base (paso 4).
could not find driver: falta la extensión pdo_mysql de PHP. En Linux: sudo apt install php-mysql.
Access denied for user: usuario o contraseña del .env incorrectos.
Error 429 al importar: la API limita los pedidos. Esperar un minuto y volver a ejecutar php artisan rickandmorty:import.
Error de clave foránea al migrar: asegurarse de partir de una base vacía, o ejecutar php artisan migrate:fresh.
El puerto 8000 está ocupado: cerrar el otro servidor o usar php artisan serve --port=8001.
Se ve sin estilos: el diseño carga Bootstrap desde un CDN, hace falta internet. Refrescar con Ctrl + F5.
Linux: faltan extensiones de PHP: sudo apt install php-mysql php-xml php-curl php-mbstring php-zip.
Linux, MySQL sin XAMPP: el usuario root suele usar autenticación por socket. Crear un usuario propio y usarlo en el .env:
sql
CREATE USER 'rym'@'localhost' IDENTIFIED BY 'rym1234';
GRANT ALL PRIVILEGES ON rick_and_morty_laravel.* TO 'rym'@'localhost';
FLUSH PRIVILEGES;
Reiniciar la base de datos
bash
php artisan migrate:fresh
php artisan rickandmorty:import

migrate:fresh borra todas las tablas, incluidos los usuarios y listas creados. Usarlo solo en desarrollo.

Trabajo en equipo
Cada funcionalidad se desarrolla en su propia rama y se une con un Pull Request. No se sube directo a la rama principal.
Cada Pull Request lo revisa otra persona del grupo.
Antes de empezar a trabajar: git pull.
Si se agrega una migración, avisar al grupo para que todos ejecuten php artisan migrate.

Integrantes
Ventura Luis Emiliano
Bertolé Manuel
Dip Popich Bruno
López Celeste
