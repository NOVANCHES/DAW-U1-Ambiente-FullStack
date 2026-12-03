# Autemia - Plataforma Web de Servicios y Solicitudes

Proyecto de Desarrollo de Aplicaciones Web. Consiste en una aplicación full stack para la gestión de catálogo de servicios, registro y control de usuarios por roles, envío de solicitudes por parte de clientes y seguimiento transaccional con historial de cambios.

## Equipo

- Jesús Rodríguez Velarde (23690358)
- Henry Alejandro Aguilar Torres (23690466)
- Jesús Eduardo García Pérez (23690507)

## Stack utilizado

- **Frontend:** Vue 3, Vite, Vue Router, SheetJS (XLSX) y jsPDF
- **Backend:** PHP 8.4 con Apache y PDO
- **Base de datos:** MySQL 8.4 (motor InnoDB, codificación `utf8mb4`)
- **Entorno:** Docker y Docker Compose

## Estructura del proyecto

```text
├── frontend/          # SPA en Vue 3 (vistas, componentes, router y servicios API)
├── backend/           # API REST en PHP (config, helpers y endpoints)
├── database/          # Scripts SQL de esquema inicial, solicitudes y codificación
├── compose.yaml       # Definición de contenedores (frontend, backend y db)
└── .env.example       # Plantilla de variables de entorno
```

## Cómo levantarlo en local

1. Clonar el repositorio y entrar a la carpeta del proyecto:
   ```bash
   git clone https://github.com/NOVANCHES/DAW-U1-Ambiente-FullStack.git
   cd DAW-U1-Ambiente-FullStack
   ```

2. Crear el archivo `.env` a partir de `.env.example`:
   ```bash
   cp .env.example .env
   ```
   *(En PowerShell puedes usar `Copy-Item .env.example .env`)*

3. Construir y levantar los contenedores con Docker:
   ```bash
   docker compose up -d --build
   ```
   Al iniciar con un volumen limpio, MySQL ejecuta automáticamente `database/01_schema.sql` y `database/02_solicitudes.sql`.

4. Abrir la aplicación en el navegador:
   - Frontend: http://localhost:5173
   - Healthcheck API: http://localhost:8080/api/health.php

## Cuentas iniciales de prueba

Si el contenedor de base de datos se inicializó desde cero con `01_schema.sql`, quedan creadas estas cuentas con contraseña `123456`:

| Rol | Usuario | Correo |
| :--- | :--- | :--- |
| `ADMIN_SISTEMA` | `admin` | `admin@autemia.local` |
| `ADMIN_SERVICIOS` | `adminserv` | `servicios@autemia.local` |
| `CLIENTE` | `cliente1` | `cliente@autemia.local` |

También es posible crear nuevas cuentas de cliente desde `/register`.
