# EVA 4 - API RESTful TodoCamisetas

Este proyecto corresponde a la evaluación final de Backend.  
La API fue desarrollada utilizando Laravel, MySQL y Docker siguiendo una arquitectura RESTful.

---

## Tecnologías utilizadas

- Laravel
- PHP
- MySQL
- Docker Desktop
- Swagger (OpenAPI 3.0)

---

## Objetivo del proyecto

El objetivo de este proyecto es desarrollar una API RESTful que permita gestionar un sistema de venta de camisetas de fútbol, donde se administran camisetas, clientes y tallas.

La API permite registrar camisetas, registrar clientes, gestionar tallas disponibles, asociar tallas a camisetas, calcular precios finales según cliente y documentar la API mediante Swagger.

---

## Arquitectura del sistema

El sistema funciona de la siguiente forma:

El cliente realiza una petición HTTP, la solicitud llega a Laravel a través de las rutas definidas en api.php, la ruta dirige la petición al controlador correspondiente, el controlador ejecuta la lógica del negocio, el modelo interactúa con la base de datos MySQL mediante Eloquent y finalmente Laravel devuelve una respuesta en formato JSON al cliente.

---

## Persistencia de datos

La persistencia de datos se implementó utilizando migraciones de Laravel y MySQL.

Se crearon las tablas camisetas, clientes, tallas y camiseta_talla.

La tabla camisetas contiene información de las camisetas como id, titulo, club, pais, tipo, color, precio, codigo_sku, detalles, created_at, updated_at y deleted_at.

La tabla clientes contiene información de los clientes como id, nombre_comercial, rut, direccion, categoria, contacto_nombre, contacto_email, porcentaje_oferta, created_at, updated_at y deleted_at.

La tabla tallas contiene las tallas disponibles como id y nombre.

La tabla camiseta_talla representa la relación muchos a muchos entre camisetas y tallas.

---

## Configuración del proyecto

Para ejecutar el proyecto primero se deben levantar los contenedores utilizando docker compose up -d, luego instalar las dependencias del proyecto con composer install, después ejecutar las migraciones con php artisan migrate y en caso de problemas limpiar caché con php artisan optimize:clear.

---

## Endpoints disponibles

### Camisetas

GET /api/camisetas  
POST /api/camisetas  
GET /api/camisetas/{id}  
PUT /api/camisetas/{id}  
DELETE /api/camisetas/{id}  

GET /api/camisetas/{id}/tallas  
POST /api/camisetas/{id}/tallas  
DELETE /api/camisetas/{id}/tallas/{tallaId}

---

### Clientes

GET /api/clientes  
POST /api/clientes  
GET /api/clientes/{id}  
PUT /api/clientes/{id}  
DELETE /api/clientes/{id}

---

### Tallas

GET /api/tallas  
POST /api/tallas  
GET /api/tallas/{id}  
PUT /api/tallas/{id}  
DELETE /api/tallas/{id}

---

## Modelo de datos

```mermaid
erDiagram
    CLIENTES {
        bigint id PK
        string nombre_comercial
        string rut UK
        string direccion
        string categoria
        string contacto_nombre
        string contacto_email
        decimal porcentaje_oferta
        timestamp deleted_at
    }

    CAMISETAS {
        bigint id PK
        string titulo
        string club
        string pais
        string tipo
        string color
        decimal precio
        string codigo_sku UK
        text detalles
        timestamp deleted_at
    }

    TALLAS {
        bigint id PK
        string nombre UK
    }

    CAMISETA_TALLA {
        bigint id PK
        bigint camiseta_id FK
        bigint talla_id FK
    }

    CAMISETAS ||--o{ CAMISETA_TALLA : tiene
    TALLAS ||--o{ CAMISETA_TALLA : pertenece
```

---

## Validaciones implementadas

La API valida los campos de camisetas, clientes y tallas asegurando que los datos obligatorios estén presentes, que los códigos SKU y RUT sean únicos, y que las relaciones entre tablas existan en la base de datos.

---

## Documentación Swagger

La documentación de la API está disponible mediante el archivo swagger.yaml ubicado en la raíz del proyecto.

Este archivo puede ser importado en Swagger Editor o Swagger Studio para visualizar y probar los endpoints.

---

## Herramientas utilizadas para pruebas

Se utilizó Postman para probar todos los endpoints de la API, además de Swagger Editor para validar la documentación OpenAPI.

---

## Integrantes equipo

- Alvaro Vasquez  
- Bruno Neira  

---

## Link Repositorio

https://github.com/nekmo2/todo-camisetas-api
