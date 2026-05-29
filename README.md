# API RESTful - Gestión de Proyectos, Sprints y Tareas

Esta es una API RESTful desarrollada con **Laravel** y el **ORM Eloquent**. El objetivo de este proyecto es administrar un flujo completo de gestión de trabajo, vinculando proyectos, equipos, sprints, tareas y usuarios a través de relaciones complejas de bases de datos.

## 🚀 Tecnologías Utilizadas
* **Framework:** Laravel 11
* **Base de Datos:** MySQL
* **ORM:** Eloquent
* **Lenguaje:** PHP 8.x

## ✨ Características Principales
El sistema destaca por el cumplimiento estricto de reglas de negocio y normalización de base de datos, implementando relaciones **Muchos a Muchos (Many-to-Many)** con tablas pivote personalizadas.

* **Lectura Inteligente (Regla de Oro):** Todos los endpoints `GET` retornan información legible para el usuario. Se emplean Modelos Pivote personalizados para traducir las llaves foráneas (`id`) a sus respectivos nombres en texto (ej. Roles, Tipos de Tarea, Nombres de Usuarios Asignados).
* **Gestión de Equipos:** Creación de equipos y asignación de múltiples usuarios con roles específicos dentro del equipo.
* **Gestión de Proyectos:** Vinculación de equipos a proyectos.
* **Gestión de Sprints y Tareas:** Asignación de tareas y tickets a sprints específicos, definiendo qué usuario exacto está a cargo de ejecutar cada tarea dentro de ese sprint.

## 📌 Endpoints Principales

La API soporta los verbos HTTP estándar (`GET`, `POST`, `PUT`, `DELETE`).

* `/api/usuarios` - Gestión del catálogo de usuarios.
* `/api/equipos` - Gestión de equipos y sus miembros (con roles).
* `/api/proyectos` - Gestión de proyectos.
* `/api/sprints` - Gestión de ciclos de trabajo (Sprints).
* `/api/tareas_tickets` - Catálogo de tareas y dependencias.

### Endpoints de Asignación (Relaciones)
* `POST /api/asignar/equipo-usuario` - Asigna un usuario a un equipo definiendo su rol.
* `POST /api/asignar/sprint-proyecto` - Vincula un sprint a un proyecto.
* `POST /api/asignar/sprint-tarea` - Asigna una tarea a un sprint, delegando a un usuario responsable.

## ⚙️ Configuración y Ejecución Local

1. Clonar este repositorio.
2. Copiar el archivo de entorno: `cp .env.example .env`
3. Instalar las dependencias de PHP: `composer install`
4. Generar la llave de la aplicación: `php artisan key:generate`
5. Configurar los accesos a tu base de datos MySQL en el archivo `.env`.
6. Levantar el servidor local: `php artisan serve`

---
*Desarrollado como evidencia final de implementación de bases de datos y APIs.*
