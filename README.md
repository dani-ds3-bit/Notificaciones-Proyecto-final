# Trazzo

Sistema web para gestionar proyectos en equipo. Se pueden crear proyectos, agregar colaboradores, asignar tareas y ver el avance de cada una. Tambien tiene notificaciones y un historial por proyecto.

Se hizo con Laravel 12, MySQL, Breeze y Tailwind.

## Requisitos

- XAMPP con PHP 8.2 o mayor
- Composer
- Node.js y npm

## Instalacion

1. Copiar la carpeta del proyecto en `C:\xampp\htdocs\`

2. Abrir una terminal en la carpeta del proyecto e instalar las dependencias:

```
composer install
npm install
```

3. Crear el archivo .env y generar la llave:

```
copy .env.example .env
php artisan key:generate
```

4. En el .env configurar la base de datos y el idioma:

```
APP_NAME=Trazzo
APP_LOCALE=es

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=Notificaciones
DB_USERNAME=root
DB_PASSWORD=
```

5. Configurar el correo (se usa para las notificaciones). Se uso Gmail con contraseña de aplicacion:

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=correo@gmail.com
MAIL_PASSWORD=contraseña_de_aplicacion
MAIL_FROM_ADDRESS=correo@gmail.com
```

Si no se quiere configurar el correo se puede poner `MAIL_MAILER=log`

6. Encender Apache y MySQL en XAMPP y crear la base de datos `Notificaciones` en phpMyAdmin

7. Correr las migraciones:

```
php artisan migrate
```

8. Levantar el proyecto (en dos terminales):

```
php artisan serve
npm run dev
```

Y entrar a http://127.0.0.1:8000

## Notas

- Si sale error de que la tabla ya existe se puede usar `php artisan migrate:fresh` (borra los datos)
- Si se cambia algo en el .env y no se aplica, correr `php artisan optimize:clear`
- Si la pagina sale sin estilos es porque falta correr `npm run dev`
