# Sistema Login + Galería con Carrusel AJAX

Sistema en PHP con:
- Registro: usuario, correo y contraseña.
- Login seguro con `password_hash()` y `password_verify()`.
- Sesiones.
- Carrusel que carga una foto a la vez mediante peticiones a la base de datos.
- Botones: siguiente, anterior, subir foto y eliminar foto.
- Vista de lista con todas las fotos.
- Menú lateral con usuario arriba y cerrar sesión abajo.
- Compatible con MariaDB y PostgreSQL.
- Opción para trabajar con una sola base o con ambas a la vez.

## Requisitos

Para XAMPP:
- PHP 8+
- MariaDB/MySQL activo
- Extensiones PDO y pdo_mysql

Para PostgreSQL:
- PostgreSQL instalado
- pgAdmin recomendado
- Extensión `pdo_pgsql` habilitada en PHP

> Nota: phpMyAdmin sirve para MariaDB/MySQL. Para PostgreSQL normalmente se usa pgAdmin.

## Instalación

1. Copia la carpeta `sistema_login_galeria` dentro de:
   `C:\xampp\htdocs\`

2. Crea las bases de datos:

### MariaDB / MySQL
Abre phpMyAdmin y ejecuta:

```sql
CREATE DATABASE galeria_mariadb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Después importa:
`database/mariadb.sql`

### PostgreSQL
Abre pgAdmin y crea una base llamada:

```sql
galeria_postgres
```

Después importa:
`database/postgres.sql`

3. Edita el archivo:

```txt
config/config.php
```

Configura tus usuarios y contraseñas.

4. Elige el modo:

```php
define('DB_MODE', 'mariadb');
```

Opciones:
- `mariadb`: usa solo MariaDB
- `postgres`: usa solo PostgreSQL
- `both`: escribe en ambas bases y lee desde la base configurada como primaria

Para usar ambas:

```php
define('DB_MODE', 'both');
define('PRIMARY_DB', 'mariadb');
```

5. Abre en el navegador:

```txt
http://localhost/sistema_login_galeria/
```

## Importante

Las fotos se guardan dentro de la base de datos como binario.
Esto cumple con la idea de que el carrusel solicite las imágenes mediante peticiones al servidor/base de datos.
