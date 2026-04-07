# Symfony API Prueba Técnica

API REST para gestionar usuarios

## Requisitos cumplidos

- Symfony 8.0.8
- Docker con MySQL
- Doctrine ORM
- Symfony Forms para validaciones
- Tests unitarios (3 tests)

## Endpoints de la API

| Metodo | Ruta | Accion |
|--------|------|--------|
| GET | /api/users | Listar todos los usuarios |
| POST | /api/users | Crear un nuevo usuario |
| GET | /api/users/{id} | Obtener detalles de un usuario |
| PUT | /api/users/{id} | Actualizar un usuario |
| DELETE | /api/users/{id} | Eliminar un usuario |

## Instalacion

```bash
# 1. Clonar el repositorio y acceder a la carpeta
cd symfony-technical-test

# 2. Instalar dependencias
composer install

# 3. Levantar MySQL con Docker
docker-compose up -d

# 4. Crea la base de datos
php bin/console doctrine:database:create --if-not-exists

# 5. Ejecutar migraciones
php bin/console doctrine:migrations:migrate

# 6. Ejecutar tests
php bin/phpunit

# 7. Iniciar servidor
symfony server:start

```

## Comandos para acciones crud usuario
```bash
# POST: Crea usuario
curl -X POST http://localhost:8000/api/users -H "Content-Type: application/json" -d "{\"name\":\"Juan Perez\",\"age\":25}"

# GET: Lista usuarios
curl http://localhost:8000/api/users

# GET Obtiene usuarios por id
curl http://localhost:8000/api/users/1

# PUT: Actualiza usuario
curl -X PUT http://localhost:8000/api/users/1 -H "Content-Type: application/json" -d "{\"name\":\"Carlos Lopez\",\"age\":30}"

# DELETE: Elimina usuario
curl -X DELETE http://localhost:8000/api/users/1

# Esto es para probar validacion de nombre
curl -X POST http://localhost:8000/api/users -H "Content-Type: application/json" -d "{\"name\":\"Jo\",\"age\":25}"

# Esto es para probar validacion de edad
curl -X POST http://localhost:8000/api/users -H "Content-Type: application/json" -d "{\"name\":\"Juan Perez\",\"age\":5}"
```