# Plataforma de Registro e Información (`misitio`)

Aplicación web desarrollada en **PHP 8.3** y **MySQL 8.4** con interfaz en **Materialize CSS** y envío de notificaciones por correo mediante **PHPMailer 7.2**, desplegada en **Microsoft Azure** (Azure App Service + Azure Database for MySQL Flexible Server).

## Enlace en producción
- **URL pública:** `https://misitio-axel-cgdwfwf7c0gybray.westus3-01.azurewebsites.net`

## Estructura del proyecto
- `index.php`: Interfaz principal (formulario de registro, tabla de registros y modales de edición y envío de correo).
- `acciones.php`: Lógica CRUD (`guardar`, `editar`, `eliminar`) y envío SMTP con PHPMailer.
- `conexion.php`: Conexión segura con `mysqli` usando SSL/TLS (`MYSQLI_CLIENT_SSL`).
- `env_loader.php`: Cargador de variables de entorno desde `.env` o desde el entorno del servidor.
- `composer.json` / `composer.lock`: Declaración de dependencias (`phpmailer/phpmailer`).
- `.env.example`: Plantilla de variables de entorno requeridas.
- `.gitignore`: Exclusión de archivos sensibles (`.env`), dependencias (`vendor/`) y respaldos (`*.sql`, `*.zip`).

## Requisitos
- PHP >= 8.1 con extensión `mysqli` y `openssl`
- Composer
- Servidor MySQL 8.x (con soporte SSL/TLS)

## Instalación y configuración local
1. Clonar el repositorio:
   ```bash
   git clone [https://github.com/axel21023/misitio-azure.git](https://github.com/axel21023/misitio-azure.git)
   cd TU_REPOSITORIO