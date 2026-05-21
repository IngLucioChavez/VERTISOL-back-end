# VERTISOL Back-End

Backend oficial del sistema VERTISOL desarrollado con Laravel y PHP.

---

# Descripción General

VERTISOL Back-End es una API REST desarrollada con Laravel encargada de gestionar:

- Lógica de negocio
- Autenticación
- Persistencia de datos
- Gestión de usuarios
- Servicios REST
- Comunicación con base de datos MySQL

El sistema está diseñado bajo una arquitectura desacoplada donde el frontend consume endpoints expuestos por Laravel.

---

# Tecnologías Utilizadas

| Tecnología | Descripción |
|---|---|
| Laravel | Framework backend PHP |
| PHP | Lenguaje principal |
| MySQL | Base de datos relacional |
| JWT/Auth | Autenticación |
| Eloquent ORM | ORM de Laravel |
| Docker | Contenerización |
| Docker Compose | Orquestación |
| Swagger/OpenAPI | Documentación API |

---

# Arquitectura Backend

```mermaid
graph TD

A[Frontend Next.js] --> B[Laravel API]
B --> C[(MySQL Database)]

subgraph Docker Network
B
C
end
```

---

# Características Principales

- API RESTful
- Arquitectura desacoplada
- Autenticación JWT
- Migraciones Laravel
- ORM Eloquent
- Validaciones Request
- Manejo de excepciones
- Docker Ready
- Integración con MySQL
- Documentación Swagger/OpenAPI

---

# Estructura del Proyecto

```text
VERTISOL-back-end/
│
├── app/
│   ├── Http/
│   ├── Models/
│   ├── Providers/
│   └── Swagger/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── public/
├── routes/
├── storage/
├── tests/
│
├── artisan
├── composer.json
├── Dockerfile
└── .env
```

---

# Requisitos Previos

Antes de ejecutar el proyecto necesitas:

- PHP >= 8
- Composer
- Docker
- Docker Compose
- MySQL
- Git

---

# Instalación Local

## 1. Clonar repositorio

```bash
git clone https://github.com/IngLucioChavez/VERTISOL-back-end.git
```

## 2. Entrar al proyecto

```bash
cd VERTISOL-back-end
```

## 3. Instalar dependencias

```bash
composer install
```

## 4. Configurar variables de entorno

```bash
cp .env.example .env
```

---

# Variables de Entorno

## Configuración base

```env
APP_NAME=VERTISOL
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=vertisol_DB
DB_USERNAME=root
DB_PASSWORD=root123
```

---

# Generar APP_KEY

```bash
php artisan key:generate
```

---

# Ejecutar Migraciones

```bash
php artisan migrate
```

---

# Levantar Servidor Laravel

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

---

# Dockerización

El backend se encuentra completamente dockerizado.

## Configuración Docker

```yaml
backend:
  container_name: LARAVEL-API-VERTISOL
  build:
    context: ./back-end
    dockerfile: Dockerfile
  ports:
    - "8000:8000"
  volumes:
    - ./back-end:/var/www/html
    - /var/www/html/vendor
  depends_on:
    - mysql
  environment:
    DB_CONNECTION: mysql
    DB_HOST: mysql
    DB_PORT: 3306
    DB_DATABASE: vertisol_DB
    DB_USERNAME: root
    DB_PASSWORD: root123
```

---

# Ejecutar Proyecto con Docker

## Levantar contenedores

```bash
docker compose up -d
```

## Detener contenedores

```bash
docker compose down
```

## Ver logs

```bash
docker compose logs -f
```

---

# Base de Datos

## Motor utilizado

- MySQL 8

## Características

- Persistencia mediante Docker Volumes
- Integración automática con Laravel
- Gestión mediante phpMyAdmin

---

# Flujo General del Sistema

```mermaid
sequenceDiagram

participant U as Usuario
participant F as Frontend
participant A as Laravel API
participant DB as MySQL

U->>F: Acción usuario
F->>A: HTTP Request
A->>DB: Query SQL
DB-->>A: Resultados
A-->>F: JSON Response
F-->>U: Actualización UI
```

---

# API REST

La aplicación expone endpoints RESTful para:

- Autenticación
- Usuarios
- Conversaciones
- Mensajes
- Recursos empresariales

---

# Swagger / OpenAPI

La API cuenta con documentación Swagger/OpenAPI.

## Generar documentación

```bash
php artisan l5-swagger:generate
```

## Acceso Swagger

```bash
http://localhost:8000/api/documentation
```

---

# Autenticación

El sistema utiliza autenticación basada en JWT.

## Generar secret JWT

```bash
php artisan jwt:secret
```

---

# Comandos Útiles

## Ejecutar migraciones

```bash
php artisan migrate
```

## Refrescar migraciones

```bash
php artisan migrate:fresh
```

## Crear modelo

```bash
php artisan make:model NombreModelo -m
```

## Crear controlador

```bash
php artisan make:controller NombreController
```

## Limpiar caché

```bash
php artisan optimize:clear
```

---

# Dependencias Principales

| Dependencia | Uso |
|---|---|
| Laravel Framework | Backend |
| tymon/jwt-auth | JWT |
| l5-swagger | Swagger |
| doctrine/dbal | Manejo DB |
| guzzlehttp/guzzle | HTTP Client |

---

# Buenas Prácticas Implementadas

- Arquitectura desacoplada
- Uso de controladores REST
- Separación de lógica
- Variables de entorno
- Dockerización completa
- Versionado Git
- ORM Eloquent
- Migraciones Laravel
- Validaciones Request
- Manejo centralizado de errores

---

# Puertos Utilizados

| Servicio | Puerto |
|---|---|
| Laravel API | 8000 |
| MySQL | 3306 |
| phpMyAdmin | 8080 |

---

# Integración Frontend

El backend está diseñado para integrarse con:

- Next.js
- React
- Axios
- TypeScript

---

# Deploy

## Optimizar aplicación

```bash
php artisan optimize
```

## Cachear configuración

```bash
php artisan config:cache
```

## Cachear rutas

```bash
php artisan route:cache
```

---

# Repositorio Oficial

Repositorio GitHub:

https://github.com/IngLucioChavez/VERTISOL-back-end

---

# API REST — Documentación Breve

## Base URL

```http
http://localhost:8000/api
```

---

# Autenticación

## Login

### Endpoint

```http
POST http://localhost:8000/api/login
```

### Descripción

Autentica un usuario y genera un token JWT.

### Body

```json
{
  "email": "usuario@example.com",
  "password": "123456"
}
```

---

## Registro de usuario

### Endpoint

```http
POST http://localhost:8000/api/register
```

### Descripción

Registra un nuevo usuario en el sistema.

---

## Obtener usuario autenticado

### Endpoint

```http
GET http://localhost:8000/api/me
```

### Headers

```http
Authorization: Bearer TOKEN
```

### Descripción

Obtiene la información del usuario autenticado.

---

## Logout

### Endpoint

```http
POST http://localhost:8000/api/logout
```

### Headers

```http
Authorization: Bearer TOKEN
```

### Descripción

Cierra sesión e invalida el token JWT.

---

# Conversaciones

## Obtener conversaciones del usuario

### Endpoint

```http
GET http://localhost:8000/api/conversaciones
```

### Headers

```http
Authorization: Bearer TOKEN
```

### Descripción

Obtiene todas las conversaciones relacionadas al usuario autenticado.

---

## Crear conversación

### Endpoint

```http
POST http://localhost:8000/api/conversaciones
```

### Body

```json
{
  "usuario_1_id": 1,
  "usuario_2_id": 2
}
```

### Descripción

Crea una nueva conversación entre usuarios.

---

## Obtener mensajes de conversación

### Endpoint

```http
GET http://localhost:8000/api/conversaciones/{id}/mensajes
```

### Descripción

Obtiene todos los mensajes relacionados a una conversación.

---

# Mensajes

## Crear mensaje

### Endpoint

```http
POST http://localhost:8000/api/mensajes
```

### Body

```json
{
  "conversacion_id": 1,
  "mensaje": "Hola mundo"
}
```

### Descripción

Genera un nuevo mensaje en una conversación.

---

# Usuarios

## Obtener usuarios

### Endpoint

```http
GET http://localhost:8000/api/usuarios
```

### Descripción

Obtiene listado de usuarios registrados.

---

## Obtener usuario por ID

### Endpoint

```http
GET http://localhost:8000/api/usuarios/{id}
```

### Descripción

Obtiene información detallada de un usuario.

---

# Swagger / OpenAPI

## Acceso documentación Swagger

```http
http://localhost:8000/api/documentation
```

---

# Headers Requeridos

## JSON

```http
Content-Type: application/json
Accept: application/json
```

## Autenticación JWT

```http
Authorization: Bearer TOKEN
```

---

# Códigos HTTP Comunes

| Código | Descripción |
|---|---|
| 200 | OK |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 500 | Internal Server Error |

---

# Ejemplo Request Axios

```ts
const response = await axios.get(
  "http://localhost:8000/api/conversaciones",
  {
    headers: {
      Authorization: `Bearer ${token}`
    }
  }
);
```

# Autor

Desarrollado por:

**Lucio Francisco Chávez García**

---

# Licencia

Proyecto privado — VERTISOL.

# DEPLOY RAILWAY
https://vertisol-back-end-production.up.railway.app/api/documentation