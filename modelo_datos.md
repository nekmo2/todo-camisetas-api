# Modelo de Datos - TodoCamisetas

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
        decimal precio_oferta
        string codigo_producto UK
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