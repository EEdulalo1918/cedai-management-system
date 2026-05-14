# CEDAI — Panel de Administración Web

Sistema de administración web desarrollado para la gestión de contenido institucional.
Permite administrar servicios, avisos, galería, comentarios y más, con autenticación de usuarios y operaciones CRUD completas.

---

## Tecnologías utilizadas

- **PHP** — Lógica del servidor y conexión a base de datos con PDO
- **JavaScript** — Peticiones asíncronas con AJAX
- **HTML5 / CSS3** — Estructura y estilos de la interfaz
- **MySQL** — Base de datos relacional
- **XAMPP** — Entorno de desarrollo local

---

## Estructura del proyecto

```
CEDAI/
├── Avisos/               # Módulo de avisos (CRUD completo)
├── Comentarios/          # Módulo de comentarios
├── FotoServicio/         # Gestión de fotos por servicio
├── Galeria/              # Galería de imágenes
├── Servicios/            # Módulo de servicios (CRUD completo)
├── Inicio/               # Autenticación y página de inicio
├── Partial/              # Componentes reutilizables (menú, footer)
├── Estilos/              # Archivos CSS globales y por módulo
├── conexion.example.php  # Plantilla de configuración de BD
└── index.php             # Punto de entrada / Login
```

Cada módulo sigue el patrón **MVC**:
- `controlador/` — Maneja las peticiones HTTP
- `modelos/` — Interactúa con la base de datos
- `Vista/` — Presenta la información al usuario
- `Js/` — Peticiones AJAX al controlador

---

## ⚙️ Instalación

### Requisitos
- XAMPP (PHP 7.4 o superior + MySQL)
- Navegador moderno

### Pasos

1. Clona el repositorio dentro de la carpeta `htdocs` de XAMPP:
```bash
   git clone https://github.com/TU_USUARIO/TU_REPO.git
```

2. Importa la base de datos en phpMyAdmin:
   - Abre `http://localhost/phpmyadmin`
   - Crea una base de datos llamada `cedai`
   - Importa el archivo `database.sql`

3. Configura la conexión:
```bash
   # Copia el archivo de ejemplo
   cp conexion.example.php conexion.php
```
   Edita `conexion.php` con tus credenciales de MySQL.

4. Accede desde el navegador:
```
   http://localhost/CEDAI
```

---

## Acceso al sistema

El sistema cuenta con autenticación de usuarios. Para ingresar se requiere un nombre de usuario y contraseña proporcionados por personal autorizado.

---

## Módulos disponibles

| Módulo | Operaciones |
|---|---|
| Avisos | Agregar, Editar, Ver detalles, Eliminar |
| Servicios | Agregar, Editar, Ver detalles, Eliminar |
| Galería | Ver, Agregar fotos, Ver detalles |
| Foto por Servicio | Ver, Agregar, Ver detalles |
| Comentarios | Ver, Ver detalles |

---

<h2>Capturas</h2>

<h3>Login</h3>
<img src="assets/screenshots/login.png" width="900">

<h3>INICIO</h3>
<img src="assets/screenshots/inicio.png" width="900">

<h3>COMENTARIOS</h3>
<img src="assets/screenshots/comentarios.png" width="900">

<h3>FOTOS DEL SERVICIO</h3>
<img src="assets/screenshots/foto_servicio.png" width="900">

<h3>GALERIA</h3>
<img src="assets/screenshots/galeria.png" width="900">


<h3>AVISOS</h3>
<img src="assets/screenshots/avisos.png" width="900">

<h3> Agregrar ejemplo</h3>
<img src="assets/screenshots/agregar_aviso.png" width="500">

<h3>Ejemplo de edición</h3>
<img src="assets/screenshots/editar_aviso.png" width="500">
<h3>Ejemplo 2</h3>
<img src="assets/screenshots/editar_aviso1.png" width="500">

## 👤 Autor

Desarrollado como proyecto de administración de contenido institucional.
