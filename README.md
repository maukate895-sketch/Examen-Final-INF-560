erDiagram
    USERS ||--o{ RESERVAS : realiza
    CATEGORIAS ||--o{ TOURS : clasifica
    GUIAS ||--o{ TOURS : conduce
    TOURS ||--o{ RESERVAS : recibe
    RESERVAS }o--o{ SERVICIOS : reserva_servicio
    USERS { bigint id PK
            string name
            string email UK }
    CATEGORIAS { bigint id PK
                 string nombre UK }
    GUIAS { bigint id PK
            string nombre
            string idiomas }
    TOURS { bigint id PK
            bigint categoria_id FK
            bigint guia_id FK
            decimal precio
            int cupos
            date fecha }
    RESERVAS { bigint id PK
               bigint user_id FK
               bigint tour_id FK
               int personas
               string estado
               decimal total }
    SERVICIOS { bigint id PK
                string nombre
                decimal precio }

Método	Ruta	Acceso
POSTMAN http://127.0.0.1:8001/docs/api
POST	/api/v1/auth/register	Público
POST	/api/v1/auth/login	Público (5 por minuto)
POST	/api/v1/auth/logout	Autenticado
GET	/api/v1/auth/me	Autenticado
GET, POST	/api/v1/tours	Todos / admin y operador
GET, PUT, DELETE	/api/v1/tours/{tour}	Todos / admin y operador
POST	/api/v1/tours/{tour}/imagen	admin y operador
GET, POST	/api/v1/tours/{tour}/reservas	Autenticado (cliente: solo propias)
CRUD	/api/v1/categorias, /guias, /servicios	Lectura: todos. Escritura: admin y operador
GET, PUT, DELETE	/api/v1/reservas y /reservas/{reserva}	Dueño, admin u operador
POST	/api/v1/reservas/{reserva}/confirmar	admin y operador
GET	/api/v1/estadisticas	Solo admin
