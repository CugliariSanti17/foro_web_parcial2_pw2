# 🖋️ El Tintero — Foro Web

Foro comunitario full-stack desarrollado en **PHP** y **MySQL**. Permite la gestión de debates por categorías, perfiles de usuario, sistema de sugerencias y un panel de administración completo.

---

## 🔗 Enlaces del Proyecto

* **Demo en vivo (InfinityFree):** [https://eltintero.free.je/]
* **Repositorio en GitHub:** [https://github.com/CugliariSanti17/foro_web_parcial2_pw2]

---

## 🔑 Credenciales de Prueba

Para evaluar todas las funcionalidades del sitio según el nivel de permisos:

| Rol | Correo electrónico | Contraseña |
| :--- | :--- | :--- |
| **Administrador** | `santicugliari@gmail.com` | `bocajuniors12` |
| **Usuario estándar** | `userprueba@gmail.com` | `prueba1234` |
| **Usuario estándar** | `lionelmessi@gmail.com` | `qatar2022` |
| **Usuario estándar** | `cristianoronaldo@gmail.com` | `realmadrid7` |


*(También es posible registrar una cuenta nueva desde la sección de registro).*

---

## ✨ Funcionalidades Principales

### 👤 Usuarios y Comunidad
* **Registro e inicio de sesión:** Validación de campos, verificación de duplicados (`username` y `email`) y persistencia de datos en caso de error.
* **Exploración y filtrado:** Navegación de discusiones y filtrado dinámico por categorías.
* **Perfil personal (`miPerfil.php`):** Estadísticas dinámicas de actividad, paleta de colores aleatoria para avatares, edición de nombre de usuario y actualización segura de contraseña con toggle de visibilidad en JS.
* **Perfiles públicos (`perfil_usuario.php`):** Visualización de la información y actividad pública de otros miembros de la comunidad.
* **Formulario de sugerencias (`sugerencias.php`):** Canal de contacto categorizado por motivo (nuevas categorías, mejoras visuales, reportes de errores, solicitudes de desbaneo, entre otros).

### 🛡️ Panel de Administración
Acceso exclusivo para cuentas con rol `admin`:
* **Gestión de usuarios (`usuarios_dashboard.php`):** Control de cuentas registradas, administración de roles y sistema de baneo/desbaneo.
* **Gestión de categorías (`topicos_dashboard.php`):** Alta y baja de tópicos con validación de integridad relacional (impide eliminar categorías que posean temas asociados).
* **Bandeja de sugerencias (`sugerencias_dashboard.php`):** Visualización de mensajes recibidos con filtrado múltiple por motivo.

---

## 🔒 Seguridad y Arquitectura

* **Prevención de Inyección SQL:** Todas las consultas a la base de datos utilizan sentencias preparadas (`mysqli_prepare` / `mysqli_stmt_bind_param`).
* **Protección XSS:** Escape de salidas en vistas HTML mediante `htmlspecialchars()`.
* **Contraseñas seguras:** Encriptación con `password_hash()` y validación mediante `password_verify()`.
* **Protección de sesiones:** Regeneración del ID de sesión (`session_regenerate_id(true)`) en eventos críticos (inicio de sesión y cambio de contraseña).
* **Middleware de estado en tiempo real (`verificar_baneo.php`):** Verifica en cada solicitud el estado de baneo y los permisos actuales del usuario directamente contra la base de datos.
* **Estructura modular:** Inclusión de componentes y scripts mediante rutas seguras y manejo centralizado de la conexión.

---

## 🛠️ Tecnologías Utilizadas

* **Backend:** PHP 8+ (extensión `mysqli`)
* **Base de Datos:** MySQL (diseño y exportación vía MySQL Workbench)
* **Frontend:** HTML5, CSS3 (diseño Soft Brutalist custom)
* **Entorno de desarrollo / Deploy:** XAMPP (local) e InfinityFree (producción)

---

## 🚀 Instalación Local

1. **Clonar el repositorio** dentro de la carpeta raíz de tu servidor local (`htdocs` en XAMPP):
   ```bash
   git clone https://github.com/CugliariSanti17/foro_web_parcial2_pw2
   ```

2. **Importar la base de datos:**
   * Creá una base de datos vacía en MySQL Workbench o phpMyAdmin.
   * Importá el archivo `.sql` incluido en el repositorio.

3. **Configurar la conexión:**
   * Abrí `conexion.php` y ajustá las credenciales locales (`host`, `usuario`, `contraseña` y `nombre_bd`).

4. **Ejecutar el proyecto:**
   * Iniciá Apache y MySQL desde el panel de XAMPP.
   * Ingresá desde el navegador a `http://localhost/nombre-de-tu-carpeta/`.

---

## 👨‍💻 Autor

**Santiago Cugliari** — Proyecto desarrollado para *Escuela Da Vinci* - *Programación Web 2*.