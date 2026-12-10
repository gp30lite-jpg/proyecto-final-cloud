# Arquitectura de CitaNova

## Vista general

```text
Usuario
  -> Dominio o IP
  -> Servidor web Apache/Nginx
  -> public/index.php
  -> Router
  -> Controladores
  -> Modelos
  -> MySQL/MariaDB
```

## Punto de entrada

Toda petición HTTP pasa por `public/index.php`. El archivo carga variables de entorno, sesión, configuración, helpers, conexión PDO y clases de aplicación.

## Router

`routes/Router.php` contiene la definición de rutas limpias y registra controladores para los métodos HTTP GET y POST. Las rutas se conectan desde `routes/web.php`.

## Controladores

Los controladores reciben los datos de formularios y parámetros, realizan validaciones básicas, verifican CSRF y coordinan la ejecución de modelos. No contienen consultas SQL.

## Modelos

Los modelos contienen el acceso a datos mediante PDO y sentencias preparadas. También mantienen las reglas y transacciones relacionadas con citas, pagos y reseñas.

## Registro de citas

Los clientes que iniciaron sesión reservan citas vinculadas a su cuenta. El administrador y los empleados también pueden agendar para una persona sin cuenta: nombre, apellidos, teléfono y DNI se guardan en la cita, sin crear un usuario ni credenciales de acceso. La cuenta del cliente es opcional; las citas sin cuenta siguen apareciendo en las agendas y en los registros administrativos.

## Vistas

Las vistas generan HTML separado de las reglas de negocio. `app/views/layout.php` actúa como layout principal y las plantillas específicas se incluyen dentro de él.

## Configuración

Las credenciales se leen desde variables de entorno cargadas por `config/env.php`. Los valores locales pueden establecerse en un archivo `.env`, excluido por `.gitignore`.
