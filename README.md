# Plataforma de Encuestas — PHP MVC

Aplicación web para crear encuestas con preguntas de opción múltiple, recopilar respuestas y visualizar resultados en tiempo real.

## Características

- Crear encuestas con múltiples preguntas y opciones
- Responder encuestas (una respuesta por pregunta)
- Resultados con porcentajes por opción y barra de progreso
- Eliminar encuestas con borrado en cascada
- Persistencia en SQLite (4 tablas relacionadas)

## Stack

- PHP 8.x (sin frameworks)
- Arquitectura MVC
- Bootstrap 5.3 + Bootstrap Icons (CDN)
- SQLite vía PDO

---

## Requisitos

### PHP 8.x + extensión pdo_sqlite

#### Windows

**Opción A — XAMPP (recomendado):**
1. Descarga e instala [XAMPP](https://www.apachefriends.org/)
2. SQLite y `pdo_sqlite` ya vienen habilitados — no se requiere configuración adicional

**Opción B — PHP standalone:**
1. Descarga el zip de [windows.php.net](https://windows.php.net/download/) (elige *Thread Safe*)
2. Descomprime y agrega la carpeta al `PATH` del sistema
3. En la carpeta de PHP, copia `php.ini-development` → `php.ini`
4. Abre `php.ini` y descomenta estas líneas (quita el `;` inicial):
   ```ini
   extension=pdo_sqlite
   extension=sqlite3
   ```
5. Verifica con `php -m | findstr sqlite`

#### Linux (Ubuntu/Debian)
```bash
sudo apt update
sudo apt install php8.3 php8.3-sqlite3 -y
php --version
```

#### macOS
```bash
brew install php
php --version
# pdo_sqlite viene incluido con la instalación de Homebrew
```

---

## Instalación y ejecución

```bash
# 1. Clona el repositorio
git clone https://github.com/juli366/php-mvc-plataforma-encuestas.git
cd php-mvc-plataforma-encuestas

# 2. Crea el directorio de base de datos
mkdir -p db

# 3. Inicia el servidor de desarrollo
php -S localhost:8010

# 4. Abre en el navegador
# http://localhost:8010
```

> **Nota:** La base de datos SQLite (`db/encuestas.sqlite`) se crea automáticamente al primer acceso.

## Estructura del proyecto

```
php-mvc-plataforma-encuestas/
├── index.php                      # Front controller / router
├── controllers/
│   └── EncuestasController.php
├── models/
│   └── EncuestaModel.php
├── db/                            # SQLite (ignorado por git)
└── views/
    ├── layout/
    │   ├── header.php
    │   └── footer.php
    └── encuestas/
        ├── index.php
        ├── show.php
        ├── responder.php
        └── form.php
```
