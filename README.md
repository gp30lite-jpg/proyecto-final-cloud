# CitaNova

CitaNova es una aplicación web PHP para gestionar citas, clientes, empleados, servicios, sucursales, pagos y reseñas.

## Tecnologías

- PHP 8.2 o superior
- MySQL 8 o MariaDB
- PDO con sentencias preparadas
- Apache con `mod_rewrite`
- CSS responsivo propio
- Arquitectura MVC con front controller

## Arquitectura

```text
public/index.php       Punto de entrada único
routes/                 Enrutador y definición de rutas
app/controllers/       Recepción de peticiones y coordinación
app/models/            Acceso a datos y reglas de negocio
app/views/             Plantillas y layouts
config/                Configuración, entorno y conexión PDO
storage/logs/          Registro de errores de la aplicación
public/assets/         CSS e imágenes públicas
scripts/               Utilidades CLI
```

El proyecto usa un enrutador propio documentado en `routes/Router.php` y un autoloader propio para controladores y modelos. No requiere Composer para el conjunto actual de clases.

## Documentación del proyecto

- [Manual de usuario](docs/manual-usuario.md)
- [Descripción de arquitectura](docs/arquitectura.md)
- [Diagrama entidad-relación](docs/diagrama-er.md), generado desde las claves foráneas de `bd_citas`.
- [Diccionario de datos](docs/diccionario-datos.md), con tipos, nulabilidad, claves y referencias.
- [SQL completo](docs/bd_citas.sql), para crear una base nueva con estructura y datos de demostración.
- [Migración de citas sin cuenta](docs/migracion-citas-sin-cuenta.sql), para actualizar una base existente sin borrar sus datos. Se ejecuta una sola vez.
- [Informe Word de evidencias locales](docs/Informe-Evidencias-CitaNova.docx), con capturas y contexto de las pruebas por rol.
- [Capturas originales](docs/evidencias/).

## Instalación local

1. Instalar XAMPP o un entorno equivalente con Apache, PHP 8.2+, MySQL y las extensiones `pdo_mysql`, `mbstring`, `openssl`, `fileinfo` y `curl`.
2. Colocar el proyecto dentro del directorio `htdocs` de XAMPP.
3. Para una base nueva, importar `docs/bd_citas.sql` con phpMyAdmin o la consola de MySQL.
4. Copiar `.env.example` como `.env`.
5. Configurar las variables de base de datos en `.env`.
6. Iniciar Apache y MySQL.
7. Habilitar `mod_rewrite` en Apache.
8. Abrir `http://localhost/reservas/public/`.

Ejemplo de importación desde consola:

```powershell
mysql -u root -p < "docs\bd_citas.sql"
```

## Variables de entorno

```env
APP_NAME=CitaNova
APP_TIMEZONE=America/Mexico_City
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=bd_citas
DB_USER=citanova_app
DB_PASSWORD=contrasena_segura
```

El archivo `.env` no debe subirse al repositorio. En producción debe utilizarse un usuario de MySQL dedicado y nunca el usuario `root`.

Si ya tienes una base creada con el esquema anterior, **no importes `docs/bd_citas.sql` encima**: ese volcado recrea las tablas. Conserva tus datos y ejecuta una sola vez `docs/migracion-citas-sin-cuenta.sql` para permitir citas con clientes sin usuario y guardar sus datos de contacto.

```powershell
mysql -u root -p bd_citas < "docs\migracion-citas-sin-cuenta.sql"
```

## Rutas principales

| Ruta | Función | Roles |
|---|---|---|
| `/login` | Inicio de sesión | Invitado |
| `/register` | Registro de cliente | Invitado |
| `/dashboard` | Panel principal | Todos |
| `/appointments` | Reservas y gestión de citas | Cliente, empleado y administrador |
| `/employees` | Equipo y horarios | Administrador |
| `/services` | Servicios | Administrador |
| `/specialties` | Especialidades | Administrador |
| `/operations` | Operación ampliada | Administrador |
| `/users` | Administración de usuarios | Administrador |
| `/payments` | Pagos | Cliente y administrador |
| `/reviews` | Reseñas | Cliente y administrador |

Las acciones modifican datos únicamente mediante HTTP POST y verifican el token CSRF. Las rutas administrativas requieren el rol correspondiente.
El administrador y los empleados pueden registrar una cita con nombre, apellidos, teléfono y DNI sin crear una cuenta. Los clientes conservan el flujo de reserva con su sesión iniciada.

## Seguridad

- Contraseñas protegidas con `password_hash()` y verificadas con `password_verify()`.
- Consultas PDO con parámetros nombrados.
- Protección CSRF en formularios.
- Escape de salida con `htmlspecialchars`.
- Cookies de sesión `HttpOnly`, `SameSite=Lax` y `Secure` cuando la petición usa HTTPS.
- Regeneración del identificador de sesión al iniciar sesión.
- Control de acceso por rol en controladores.
- Variables de entorno fuera del repositorio.
- Cabeceras básicas de protección del navegador.

## Registros

Los errores de PHP se escriben en `storage/logs/app.log`. Permitir escritura a Apache/XAMPP para esta carpeta en despliegues reales.

## Credenciales de prueba

Las cuentas de revisión deben proporcionarse con el despliegue o mediante el proceso de creación incluido:

```powershell
php scripts/create_user.php admin
php scripts/create_user.php empleado
```

No incluir contraseñas reales en el repositorio.

## Scripts

- `scripts/create_user.php`: crea una cuenta administradora o de empleado por consola.
- `scripts/seed_demo.php`: carga datos demostrativos. Debe ejecutarse desde CLI.

## Respaldo y operación

El script/cron de respaldo, el almacenamiento fuera de la instancia y las pruebas de restauración deberán documentarse durante el despliegue AWS. RPO y RTO deben acordarse según las necesidades de disponibilidad del sistema.
