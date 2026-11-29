# Manual de usuario — CitaNova

**CitaNova** permite reservar y administrar citas. Los clientes crean reservas y pagos, los empleados gestionan su agenda y el administrador controla citas, servicios, usuarios y operación.

> **Dirección del sistema:** `http://localhost/reservas/public`
> **Capturas:** las imágenes se encuentran en `docs/img/`.

## 1. Antes de empezar

Necesitas un navegador actualizado y una cuenta según tu rol.

| Rol | Funciones principales |
|---|---|
| Cliente | Reservar citas, consultar estados, registrar pagos y reseñas |
| Empleado | Ver citas asignadas y actualizar su estado |
| Administrador | Gestionar citas, servicios, equipo, usuarios y operación |

## 2. Acceso al sistema

### Iniciar sesión

Abre la dirección, escribe el correo y la contraseña y pulsa **Iniciar sesión**.

![Pantalla de inicio de sesión](img/01-login.png)

### Crear una cuenta de cliente

Pulsa **Crear cuenta** y completa nombre, correo y contraseña.

![Formulario de registro](img/02-registro.png)

Las cuentas de empleado y administrador las crea un administrador desde **Usuarios**.

## 3. Guía para el cliente

### Panel general

El panel muestra las citas del cliente y su estado.

![Panel del cliente](img/03-panel-cliente.png)

### Reservar una cita

1. Abre **Reservar cita**.
2. Selecciona sucursal, servicio, profesional, fecha y hora.
3. Confirma la solicitud.

![Formulario de reserva](img/04-reservar-cita.png)

### Pagos y reseñas

Desde **Pagos** se registra el pago y se consulta el historial. Desde **Reseñas** se califica una cita completada.

![Pantalla de pagos](img/05-pagos.png)

![Pantalla de reseñas](img/06-resena.png)

## 4. Guía para el empleado

### Mi agenda

La tabla muestra las citas asignadas. El empleado puede cambiar únicamente el estado de sus citas.

![Agenda del empleado](img/07-agenda-empleado.png)

## 5. Guía para el administrador

### Panel general

Muestra citas del día, pendientes, clientes e ingresos.

![Panel del administrador](img/08-panel-admin.png)

### Citas

Permite crear citas, aplicar filtros y actualizar estados.

![Gestión de citas](img/09-citas-admin.png)

### Servicios

Permite crear, editar y eliminar servicios del catálogo.

![Servicios](img/10-servicios.png)

### Equipo y horarios

Permite configurar el perfil del profesional, sus servicios y horario semanal.

![Equipo y horarios](img/11-equipo-horarios.png)

### Operación ampliada

Reúne sucursales, categorías, recursos, descuentos, horarios excepcionales y métodos de pago.

![Operación ampliada](img/12-operacion-ampliada.png)

### Usuarios

Permite crear cuentas internas y consultar las cuentas registradas.

![Usuarios](img/13-usuarios.png)

## 6. Problemas frecuentes

| Mensaje | Causa | Solución |
|---|---|---|
| El correo o la contraseña no son correctos | Datos incorrectos | Revisa ambos campos |
| Acceso restringido | El rol no tiene permiso | Regresa a tu panel |
| Página no encontrada | La dirección no existe | Usa el menú lateral |

![Acceso restringido](img/14-acceso-restringido.png)

### Página no encontrada

Al abrir una dirección que no existe, CitaNova muestra una página 404.

![Página no encontrada](img/15-pagina-404.png)

## Anexo A: credenciales de prueba

> Estas cuentas son solo para revisión. No publiques las contraseñas en GitHub.

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin.demo@citanova.test` | `CitaDemo_Admin_26!` |
| Empleado | `profesional.demo@citanova.test` | `CitaDemo_Empleado_26!` |
| Cliente | `sofia.demo@citanova.test` | `CitaDemo_Cliente_26!` |
