# Prueba Técnica – Full Stack (Symfony + React)

Este proyecto corresponde a una **prueba técnica full stack**, compuesta por un **backend en Symfony (PHP 8.2)** y un **frontend en React + Vite**, todo orquestado con **Docker** y usando **PostgreSQL** como base de datos.

El objetivo es implementar un flujo básico de **catálogo de productos y pedidos**, incluyendo pruebas unitarias en el backend.

---

## 🧱 Arquitectura

- **Backend**: Symfony 6 / PHP 8.2  
- **Frontend**: React + Vite + TypeScript  
- **Base de datos**: PostgreSQL 16  
- **Contenedores**: Docker + Docker Compose  

```

frontend (localhost:5173)
│
▼
backend API (localhost:8000)
│
▼
PostgreSQL

````

---

## 🚀 Requisitos

Antes de comenzar, asegúrate de tener instalado:

- Docker
- Docker Compose
- Node.js 18+ (solo si ejecutas el frontend fuera de Docker)

---

## ⚙️ Instalación y ejecución

---

### 2️⃣ Levantar el backend (Symfony + PostgreSQL)

Desde la carpeta `backend`:

```bash
docker-compose up --build
```

El backend quedará disponible en:

```
http://localhost:8000
```

---

### 3️⃣ Ejecutar migraciones

Dentro del contenedor backend:

```bash
docker-compose exec backend php bin/console doctrine:migrations:migrate
```

---

### 4️⃣ Frontend (React)

Desde la carpeta `frontend`:

```bash
npm install
npm run dev
```

El frontend quedará disponible en:

```
http://localhost:5173
```

---

## 🔐 Autenticación simulada

Para simplificar la prueba técnica, el backend usa **autenticación simulada** mediante headers.

Todas las peticiones deben incluir:

```http
X-USER-ID: 1
X-ROLE: admin
```

Esto ya está configurado desde el frontend.

---

## 🌍 CORS

CORS está configurado para permitir peticiones desde:

```
http://localhost:5173
```

Incluyendo headers personalizados (`X-USER-ID`, `X-ROLE`).

---

## 📦 Casos de uso implementados

### Productos

**UC-P01 – Listar productos**

* Endpoint: `GET /products`
* Soporta paginación, búsqueda y ordenamiento.

**UC-P02 – Crear producto (Admin simulado)**

* Endpoint: `POST /products`
* Valida datos y rol `ADMIN`.

---

### Órdenes

**UC-O01 – Crear pedido**

* Endpoint: `POST /orders`
* Valida stock y calcula totales.

**UC-O02 – Ver detalle del pedido**

* Endpoint: `GET /orders/{id}`
* Valida pertenencia del pedido.

**UC-O03 – Checkout (simulado)**

* Endpoint: `POST /orders/{id}/checkout`
* Cambia el estado del pedido a pagado.

---

## 🧪 Pruebas unitarias (Backend)

El backend incluye **pruebas unitarias y funcionales** usando PHPUnit.

### Base de datos de test

El entorno de test usa una base separada:

```
app_test
```

Configurar y crear la base de datos:

```bash
docker-compose exec backend php bin/console doctrine:database:create --env=test
docker-compose exec backend php bin/console doctrine:migrations:migrate --env=test
```

---

### Fixtures (datos de prueba)

El proyecto utiliza **Doctrine Fixtures** para cargar datos de prueba.

Instalar (solo dev/test):

```bash
docker-compose exec backend composer require doctrine/doctrine-fixtures-bundle --dev
```

Cargar fixtures en test:

```bash
docker-compose exec backend php bin/console doctrine:fixtures:load --env=test
```

---

### Ejecutar tests

```bash
docker-compose exec -e APP_ENV=test backend php bin/phpunit --testdox
```

---

## 📂 Estructura relevante

```
backend/
 ├── src/
 │   ├── Controller/
 │   ├── Entity/
 │   ├── DataFixtures/
 │   └── Repository/
 ├── tests/
 │   ├── Controller/
 │   └── KernelTest.php
 └── docker-compose.yml

frontend/
 ├── src/
 └── vite.config.ts
```

---

## 📑 Entregables cubiertos

* ✅ Modelo de datos definido con Doctrine
* ✅ Docker Compose funcional
* ✅ Backend en Symfony
* ✅ Frontend en React
* ✅ Pruebas unitarias en backend
* ✅ Fixtures para datos de prueba
* ✅ README con instrucciones claras

---

## 📌 Notas finales

Este proyecto fue desarrollado como **prueba técnica**, priorizando:

* Claridad del código
* Separación de responsabilidades
* Facilidad de ejecución
* Buenas prácticas en Symfony y React

---

👨‍💻 **Autor**: Andrés Idrovo