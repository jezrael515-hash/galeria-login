# Instrucciones para trabajar con dos ramas

La idea es esta:

- Rama `master`: versión con MariaDB.
- Rama `Postgres`: versión con PostgreSQL.
- No se usan las dos bases de datos al mismo tiempo.
- Para cambiar de base de datos, cambias de rama con Git.

## 1. Rama master con MariaDB

```bash
git checkout master
```

Copia los archivos de:

```txt
sistema_login_galeria_MariaDB_master
```

Después:

```bash
git add .
git commit -m "Version MariaDB"
git push origin master
```

## 2. Crear rama Postgres

```bash
git checkout -b Postgres
```

Copia los archivos de:

```txt
sistema_login_galeria_Postgres
```

Después:

```bash
git add .
git commit -m "Version PostgreSQL"
git push origin Postgres
```

## 3. Usar MariaDB

```bash
git checkout master
```

Refrescas tu página. Esta versión se conecta a:

```txt
galeria_mariadb
```

## 4. Usar PostgreSQL

```bash
git checkout Postgres
```

Refrescas tu página. Esta versión se conecta a:

```txt
galeria_postgres
```

## 5. Importante

Los usuarios y fotos NO serán los mismos entre MariaDB y PostgreSQL.

- Usuario creado en MariaDB: solo existe en MariaDB.
- Usuario creado en PostgreSQL: solo existe en PostgreSQL.
- Fotos de MariaDB no aparecen en PostgreSQL.
- Fotos de PostgreSQL no aparecen en MariaDB.

## 6. SQL

Para MariaDB importa:

```txt
database/mariadb.sql
```

Para PostgreSQL importa:

```txt
database/postgres.sql
```

## 7. Contraseña PostgreSQL

En la rama Postgres edita:

```txt
config/config.php
```

Cambia:

```php
define('POSTGRES_PASS', 'TU_PASSWORD_POSTGRES');
```
