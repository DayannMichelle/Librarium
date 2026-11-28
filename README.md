# 📚 BILU (Lectorium) — Sistema de Gestión de Bibliotecas Escolares

Aplicación web desarrollada en **PHP**, **HTML5**, **CSS3** y **SQLite (PDO)** para automatizar la administración del catálogo bibliográfico, el registro de usuarios y el control de préstamos y devoluciones en bibliotecas escolares.

🌐 **Aplicación web en vivo (Microsoft Azure):**  
👉 [[https://azurewebsites.net](https://azurewebsites.net)](https://dayannacaldon-fabzfqb8hqhed6f2.brazilsouth-01.azurewebsites.net/)

---

## ✨ Funcionalidades Principales

* **Autenticación y Seguridad:** Registro de usuarios e inicio de sesión con contraseñas cifradas (`BCRYPT`) y manejo de sesiones en PHP.
* **Gestión de Material Bibliográfico (CRUD):** Creación, consulta, edición, eliminación y control de inventario de libros (título, autor, género y número topográfico).
* **Catálogo Interactivo:** Búsqueda filtrada de ejemplares disponibles por título, género, autor o código topográfico.
* **Control de Préstamos y Devoluciones:** Asignación de ejemplares disponibles a usuarios registrados con fechas automáticas y registro de devoluciones en tiempo real.
* **Panel de Estadísticas:** Visualización consolidada de préstamos activos, devoluciones realizadas, libros más solicitados y actividad por usuario.
* **Diseño Responsivo:** Interfaz adaptable a computadores de escritorio, tablets y dispositivos móviles.

---

## 🛠️ Tecnologías Utilizadas

* **Backend:** PHP 8 (PDO)
* **Frontend:** HTML5, CSS3 (Diseño Responsivo)
* **Base de Datos:** SQLite / MySQL
* **Despliegue e Infraestructura:** Microsoft Azure App Service (Linux + Nginx) con integración continua mediante GitHub Actions.

---

## 📂 Estructura del Proyecto

```text
Librarium/
├── assets/
│   ├── css/styles.css         # Hojas de estilo y diseño responsivo
│   └── img/                   # Recursos gráficos y logotipo
├── database/                  # Almacenamiento persistente de SQLite
├── partials/
│   └── header.php             # Barra de navegación reutilizable
├── database.php               # Conexión PDO e inicialización automática de tablas
├── index.php                  # Página principal de bienvenida
├── catalogo.php               # Búsqueda de libros
├── libros.php                 # Panel de administración bibliográfica (CRUD)
├── prestamos.php              # Gestión de préstamos y devoluciones
├── estadisticas.php           # Reportes y métricas de uso
├── login.php / signup.php     # Autenticación y registro de usuarios
└── default                    # Configuración de rutas para servidor Nginx en Azure
```

---

## 🚀 Despliegue y Uso

1. Clona este repositorio:
   ```bash
   git clone https://github.com
   ```
2. Al ejecutar la aplicación en un servidor con **PHP 8** (local con XAMPP/Laragon o en la nube con Azure App Service), el archivo `database.php` crea automáticamente la base de datos y las tablas necesarias (`usuarios`, `libros` y `prestamos`) en el primer inicio.
