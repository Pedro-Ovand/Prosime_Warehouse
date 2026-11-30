# Prosime Warehouse — Sistema de Control de Inventario y Activos

Plataforma web integral desarrollada para **Prosime Industrial**, diseñada para centralizar la administración de almacén general, maquinaria pesada, herramientas, equipos, consumibles y contenedores de inventario asignados a proyectos en obra.

---

## Características Principales

### Gestión de Almacén General
* **Catálogo Maestro por SKU:** Identificación única por artículo con control de ubicación física, unidad de medida (`PZA`, `KG`, `LTS`, `MTS`, `TRAMO`, `CAJA`, `PAR`, `JGO`), precio unitario, stock actual y stock mínimo.
* **Ficha Técnica Industrial:** Registro especializado para maquinaria y activos de alto valor (Marca, Modelo, Número de Serie, Especificaciones Técnicas, Orden de Compra y Proveedor).
* **Filtrado y Búsqueda en Tiempo Real:** Clasificación instantánea por categorías (*Consumibles*, *Inventario General*, *Máquinas*, *Equipos*, *Herramientas*) y buscador dinámico por SKU o descripción.
* **Alertas Automáticas de Stock:** Semáforo visual de existencias con estados **Óptimo**, **Crítico** y **Agotado**.

### Inventario por Proyectos (Contenedores)
* **Aislamiento por Obra/Locación:** Cada proyecto cuenta con su propio panel de control, inventario independiente (`project_items`), registro de entradas y edición de ficha técnica.
* **Seguimiento Operativo:** Control de estatus del proyecto y locación o cliente asignado.

### Operaciones y Trazabilidad
* **Panel de Control (Dashboard):** Vista consolidada con métricas generales, tablero de urgencias y registro de movimientos recientes (`transactions`).
* **Préstamos y Devoluciones:** Control de entregas y retornos de herramientas, equipos y materiales vinculados al módulo de **Personal** (`employees` y `contractors`).
* **Entradas de Stock:** Alta de nuevos materiales y abastecimiento regular de existencias.
* **Importación Masiva:** Carga de catálogos desde archivos Excel/CSV hacia la base de datos.

### Seguridad y Experiencia de Usuario
* **Control de Acceso Basado en Roles (RBAC):** Niveles de permiso diferenciados (`SUPER_ADMIN`, `ADMIN`, `ALMACENISTA` y `VISUALIZADOR`) que regulan la visualización, edición y eliminación definitiva de registros.
* **Consultas Preparadas (PDO):** Protección contra inyección SQL y sanitización de salidas contra XSS.
* **Diseño Responsivo y Modo Oscuro:** Interfaz adaptable a escritorio y dispositivos móviles con alternancia entre tema claro y oscuro.

---

## Stack Tecnológico

| Capa | Tecnologías |
| :--- | :--- |
| **Frontend** | HTML5, CSS3 (Variables CSS, Responsive Grid/Flexbox, Dark Mode), JavaScript (Vanilla ES6) |
| **Backend** | PHP 8+ (PDO, Sesiones, Arquitectura modular `views/` y `actions/`) |
| **Base de Datos** | MySQL / MariaDB |

---

## Estructura del Proyecto

```text
Prosime_Warehouse/
├── actions/              # Controladores backend (POST)
│   ├── auth/             # Inicio y cierre de sesión
│   ├── inventario/       # Edición y eliminación de materiales
│   └── proyectos/        # Operaciones sobre contenedores de proyectos
├── config/
│   └── database.php      # Conexión PDO a MySQL
├── includes/             # Header, Footer y verificación de sesión
├── public/
│   ├── assets/           # Recursos multimedia y logotipos
│   ├── css/              # variables.css, main.css, login.css
│   └── js/               # main.js, inventario.js
├── views/                # Vistas principales y componentes modulares
│   ├── components/       # Modales, tablas y formularios reutilizables
│   ├── dashboard.php
│   ├── inventario.php
│   ├── entrada.php
│   ├── proyectos.php
│   └── proyecto_panel.php
└── index.php             # Pantalla de acceso (Login)
```

---

## Modelo de Base de Datos

El sistema opera sobre una base de datos relacional en MySQL compuesta por las siguientes tablas principales:

* `users` — Credenciales y roles de acceso al sistema.
* `items` — Catálogo maestro del almacén central y fichas técnicas.
* `projects` — Registro de proyectos, locaciones y estatus.
* `project_items` — Inventario asignado a cada contenedor de proyecto.
* `transactions` — Historial de entradas, préstamos y devoluciones.
* `employees` / `contractors` — Directorio de personal y contratistas receptores de material.

---

## Instalación Local

1. **Clonar el repositorio** dentro de la carpeta raíz de tu servidor local (`htdocs` en XAMPP o `www` en Laragon):
   ```bash
   git clone [https://github.com/Pedro-Ovand/Prosime_Warehouse.git](https://github.com/Pedro-Ovand/Prosime_Warehouse.git)
   ```
2. **Importar la base de datos** en phpMyAdmin o desde consola MySQL.
3. **Configurar las credenciales** en `config/database.php` (host, nombre de base de datos, usuario y contraseña).
4. **Iniciar los servicios** de Apache y MySQL, y acceder desde el navegador:
   ```text
   http://localhost/Prosime_Warehouse/
   ```

---

## Autor

Desarrollado por **Pedro Emmanuel Ovando González** ([@Pedro-Ovand](https://github.com/Pedro-Ovand)) para **Prosime Industrial**.
