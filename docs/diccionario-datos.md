# Diccionario de datos — CitaNova

Generado desde el esquema MySQL local `bd_citas` el 28 de noviembre de 2026 y revisado junto con el código de la aplicación.

**Resumen:** 30 tablas, 158 columnas y 38 claves foráneas.

Las descripciones operativas se basan en el uso encontrado en modelos, controladores y vistas. Cuando el código no demuestra una regla, se indica el alcance de lo que sí se puede confirmar.
Los precios se guardan como números decimales; la interfaz los presenta en soles.
La definición de `listas_espera.turno_preferido` se corrigió en la base local para que `Mañana` coincida con la opción del formulario. Si se usa un volcado SQL anterior, aplicar `docs/correccion-enum-lista-espera.sql` o volver a exportar la base corregida.

## `auditoria_citas` — Auditoría de citas

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_auditoria` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_cita` | `int(11)` | NO | — | — | — | Identificador de la cita asociada al evento de auditoría; la tabla no declara una FK para este campo. |
| `accion` | `varchar(50)` | NO | — | — | — | Acción registrada; el modelo anota la creación de la cita y los cambios de estado. |
| `detalles` | `text` | YES | — | `NULL` | — | Mensaje complementario del evento, por ejemplo, “Cita registrada” o el nuevo estado. |
| `fecha_cambio` | `timestamp` | NO | — | `current_timestamp()` | — | Fecha y hora del evento de auditoría. |

## `ausencias_empleados` — Ausencias de empleados

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_ausencia` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_empleado` | `int(11)` | NO | Índice, FK | — | `empleados.id_empleado` | Identificador relacionado con Perfiles de empleados. |
| `fecha_inicio` | `date` | NO | — | — | — | Primer día del periodo de ausencia del empleado. |
| `fecha_fin` | `date` | NO | — | — | — | Último día del periodo de ausencia del empleado. |
| `motivo` | `varchar(255)` | NO | — | — | — | Motivo escrito para registrar la ausencia. |
| `estado` | `enum('Pendiente','Aprobada','Rechazada')` | NO | — | `'Aprobada'` | — | Situación de la ausencia; al registrar una ausencia, el controlador la crea como `Aprobada`. |

## `categorias_servicios` — Categorías de servicios

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_categoria` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `nombre` | `varchar(100)` | NO | Única | — | — | Nombre visible. |
| `descripcion` | `text` | YES | — | `NULL` | — | Descripción del registro. |
| `activa` | `tinyint(1)` | NO | — | `1` | — | Indica si la categoría está habilitada para seleccionarse. |

## `citas` — Reservas de citas

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_cita` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_cliente` | `int(11)` | YES | Índice, FK | `NULL` | `usuarios.id_usuario` | Cuenta opcional del cliente; las citas creadas por empleados o administradores pueden guardar los datos de contacto directamente. |
| `id_empleado` | `int(11)` | NO | Índice, FK | — | `empleados.id_empleado` | Identificador relacionado con Perfiles de empleados. |
| `id_servicio` | `int(11)` | NO | Índice, FK | — | `servicios.id_servicio` | Identificador relacionado con Catálogo de servicios. |
| `id_sucursal` | `int(11)` | YES | Índice, FK | `NULL` | `sucursales.id_sucursal` | Identificador relacionado con Sucursales. |
| `fecha_cita` | `date` | NO | — | — | — | Día solicitado para la reserva; el formulario solo acepta fechas futuras. |
| `hora_cita` | `time` | NO | — | — | — | Hora solicitada para la reserva; el formulario valida el formato y que no haya pasado. |
| `estado` | `varchar(30)` | YES | — | `'Pendiente'` | — | Situación actual de la cita; sus opciones se consultan de `estados_cita` y se validan en el controlador, sin FK declarada. |
| `fecha_registro` | `timestamp` | NO | — | `current_timestamp()` | — | Fecha de registro. |
| `cliente_nombre` | `varchar(100)` | YES | — | `NULL` | — | Nombre capturado al agendar para una persona sin cuenta. |
| `cliente_apellidos` | `varchar(100)` | YES | — | `NULL` | — | Apellidos capturados al agendar para una persona sin cuenta. |
| `cliente_telefono` | `varchar(20)` | YES | — | `NULL` | — | Teléfono de contacto capturado al agendar. |
| `cliente_dni` | `varchar(20)` | YES | — | `NULL` | — | DNI capturado al agendar para una persona sin cuenta; el formulario acepta ocho dígitos. |

## `citas_descuentos` — Relación entre citas y descuentos

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_cita` | `int(11)` | NO | PK, FK | — | `citas.id_cita` | Identificador primario del registro. |
| `id_descuento` | `int(11)` | NO | PK, FK | — | `descuentos.id_descuento` | Identificador primario del registro. |
| `monto_aplicado` | `decimal(10,2)` | NO | — | — | — | Importe del descuento guardado para la cita. El modelo calcula porcentajes sobre el precio del servicio o usa el monto fijo, y limita el descuento al precio. |

## `citas_recursos` — Asignación de recursos a citas

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_cita` | `int(11)` | NO | PK, FK | — | `citas.id_cita` | Identificador primario del registro. |
| `id_recurso` | `int(11)` | NO | PK, FK | — | `recursos.id_recurso` | Identificador primario del registro. |

## `descuentos` — Descuentos

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_descuento` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `codigo` | `varchar(40)` | NO | Única | — | — | Código identificador. |
| `descripcion` | `varchar(255)` | YES | — | `NULL` | — | Descripción del registro. |
| `tipo` | `enum('Porcentaje','Monto')` | NO | — | — | — | Indica si `valor` representa un porcentaje del servicio o un importe fijo. |
| `valor` | `decimal(10,2)` | NO | — | — | — | Porcentaje o importe del descuento, según `tipo`. |
| `fecha_inicio` | `date` | NO | — | — | — | Primer día de vigencia del descuento; se compara con la fecha de la cita. |
| `fecha_fin` | `date` | NO | — | — | — | Último día de vigencia del descuento; se compara con la fecha de la cita. |
| `activo` | `tinyint(1)` | NO | — | `1` | — | Indica si el descuento aparece entre las opciones activas y puede evaluarse al reservar. |

## `detalle_facturas` — Detalle de facturas

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_detalle` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_factura` | `int(11)` | NO | Índice, FK | — | `facturas.id_factura` | Identificador relacionado con Facturas. |
| `id_servicio` | `int(11)` | YES | Índice, FK | `NULL` | `servicios.id_servicio` | Identificador relacionado con Catálogo de servicios. |
| `descripcion` | `varchar(255)` | NO | — | — | — | Descripción del registro. |
| `cantidad` | `decimal(10,2)` | NO | — | `1.00` | — | Unidades registradas en la línea; el flujo actual crea las líneas con cantidad 1. |
| `precio_unitario` | `decimal(10,2)` | NO | — | — | — | Precio por unidad en la línea de factura; la línea de descuento guarda un valor negativo. |
| `importe` | `decimal(10,2)` | NO | — | — | — | Importe total de la línea; el descuento se registra como línea negativa. |

## `empleados` — Perfiles de empleados

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_empleado` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_usuario` | `int(11)` | NO | Índice, FK | — | `usuarios.id_usuario` | Identificador relacionado con Cuentas de usuario. |
| `id_especialidad` | `int(11)` | NO | Índice, FK | — | `especialidades.id_especialidad` | Identificador relacionado con Especialidades. |
| `telefono` | `varchar(20)` | NO | — | — | — | Número telefónico de contacto. |

## `empleados_servicios` — Relación entre empleados y servicios

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_empleado` | `int(11)` | NO | PK, FK | — | `empleados.id_empleado` | Identificador primario del registro. |
| `id_servicio` | `int(11)` | NO | PK, FK | — | `servicios.id_servicio` | Identificador primario del registro. |

## `especialidades` — Especialidades

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_especialidad` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `nombre_especialidad` | `varchar(100)` | NO | — | — | — | Nombre de la especialidad asociado al perfil del empleado y mostrado en el equipo. |
| `descripcion` | `text` | YES | — | `NULL` | — | Descripción del registro. |

## `estados_cita` — Estados de cita

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_estado` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `nombre` | `varchar(30)` | NO | Única | — | — | Nombre visible. |
| `color` | `varchar(20)` | NO | — | `'neutral'` | — | Valor de color asociado al estado. No se encontró una lectura de esta columna en el flujo actual de la aplicación. |

## `excepciones_horario` — Excepciones de horario

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_excepcion` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_empleado` | `int(11)` | NO | Índice, FK | — | `empleados.id_empleado` | Identificador relacionado con Perfiles de empleados. |
| `fecha` | `date` | NO | — | — | — | Día en que se aplica el bloqueo o el horario especial del empleado. |
| `hora_inicio` | `time` | YES | — | `NULL` | — | Hora inicial del intervalo. |
| `hora_fin` | `time` | YES | — | `NULL` | — | Hora final del intervalo. |
| `tipo` | `enum('Bloqueo','Horario especial')` | NO | — | — | — | Define si el intervalo bloquea la disponibilidad o establece un horario especial. |
| `motivo` | `varchar(255)` | YES | — | `NULL` | — | Motivo opcional indicado para la excepción de horario. |

## `facturas` — Facturas

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_factura` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_cita` | `int(11)` | NO | Única, FK | — | `citas.id_cita` | Identificador relacionado con Reservas de citas. |
| `folio` | `varchar(40)` | NO | Única | — | — | Código único generado como `CN-<id de cita>-<fecha y hora>`. |
| `fecha_emision` | `timestamp` | NO | — | `current_timestamp()` | — | Fecha y hora en que se crea la factura; la base asigna el valor predeterminado. |
| `subtotal` | `decimal(10,2)` | NO | — | — | — | Precio del servicio registrado en la factura antes de descontar el descuento aplicado. |
| `impuesto` | `decimal(10,2)` | NO | — | `0.00` | — | Importe de impuesto; el flujo actual crea las facturas con valor 0. |
| `total` | `decimal(10,2)` | NO | — | — | — | Total facturado después de restar el descuento, sin permitir un resultado menor que cero. |
| `estado` | `enum('Emitida','Cancelada')` | NO | — | `'Emitida'` | — | Situación de la factura; el modelo genera facturas con estado `Emitida`. |

## `historial_estados_cita` — Historial de estados de cita

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_historial` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_cita` | `int(11)` | NO | Índice, FK | — | `citas.id_cita` | Identificador relacionado con Reservas de citas. |
| `id_usuario` | `int(11)` | YES | Índice, FK | `NULL` | `usuarios.id_usuario` | Identificador relacionado con Cuentas de usuario. |
| `estado_anterior` | `varchar(30)` | YES | — | `NULL` | — | Estado de la cita antes del cambio; queda nulo al registrar su estado inicial. |
| `estado_nuevo` | `varchar(30)` | NO | — | — | — | Estado asignado a la cita tras el cambio. |
| `fecha_cambio` | `timestamp` | NO | — | `current_timestamp()` | — | Fecha y hora en que se registra el cambio de estado. |

## `horarios` — Horarios de empleados

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_horario` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_empleado` | `int(11)` | NO | Índice, FK | — | `empleados.id_empleado` | Identificador relacionado con Perfiles de empleados. |
| `dia_semana` | `varchar(20)` | NO | — | — | — | Día de la semana. |
| `hora_inicio` | `time` | NO | — | — | — | Hora inicial del intervalo. |
| `hora_fin` | `time` | NO | — | — | — | Hora final del intervalo. |

## `listas_espera` — Lista de espera

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_lista` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_cliente` | `int(11)` | NO | Índice, FK | — | `usuarios.id_usuario` | Identificador relacionado con Cuentas de usuario. |
| `id_servicio` | `int(11)` | NO | Índice, FK | — | `servicios.id_servicio` | Identificador relacionado con Catálogo de servicios. |
| `id_empleado` | `int(11)` | YES | Índice, FK | `NULL` | `empleados.id_empleado` | Identificador relacionado con Perfiles de empleados. |
| `id_sucursal` | `int(11)` | YES | Índice, FK | `NULL` | `sucursales.id_sucursal` | Identificador relacionado con Sucursales. |
| `fecha_preferida` | `date` | YES | — | `NULL` | — | Día que el cliente prefiere para ser atendido; puede quedar sin indicar. |
| `turno_preferido` | `enum('Mañana','Tarde','Indiferente')` | NO | — | `'Indiferente'` | — | Franja horaria preferida por el cliente, elegida entre mañana, tarde o indiferente. |
| `estado` | `enum('Activa','Notificada','Atendida','Cancelada')` | NO | — | `'Activa'` | — | Situación de la solicitud en la lista de espera. |
| `fecha_registro` | `timestamp` | NO | — | `current_timestamp()` | — | Fecha de registro. |

## `metodos_pago` — Métodos de pago

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_metodo` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `nombre` | `varchar(50)` | NO | Única | — | — | Nombre visible. |
| `activo` | `tinyint(1)` | NO | — | `1` | — | Indica si el método aparece como opción al registrar un pago. |

## `notificaciones` — Notificaciones

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_notificacion` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_usuario` | `int(11)` | NO | Índice, FK | — | `usuarios.id_usuario` | Identificador relacionado con Cuentas de usuario. |
| `id_plantilla` | `int(11)` | YES | Índice, FK | `NULL` | `plantillas_notificacion.id_plantilla` | Identificador relacionado con Plantillas de notificación. |
| `id_cita` | `int(11)` | YES | Índice, FK | `NULL` | `citas.id_cita` | Identificador relacionado con Reservas de citas. |
| `canal` | `enum('Email','Sistema')` | NO | — | `'Sistema'` | — | Canal registrado para la notificación; el flujo actual crea avisos con el canal `Sistema`. |
| `destinatario` | `varchar(160)` | NO | — | — | — | Dirección de correo del usuario asociado que se guarda como destinatario. |
| `estado` | `enum('Pendiente','Enviada','Fallida')` | NO | — | `'Pendiente'` | — | Situación de la notificación; el flujo actual registra avisos como `Pendiente`. |
| `fecha_programada` | `datetime` | NO | — | `current_timestamp()` | — | Fecha y hora programadas; el flujo actual usa el valor predeterminado de la base. |
| `fecha_envio` | `datetime` | YES | — | `NULL` | — | Fecha y hora de envío. El flujo actual deja este campo nulo y no se encontró una rutina que lo actualice. |

## `pagos` — Pagos

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_pago` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_cita` | `int(11)` | NO | Índice, FK | — | `citas.id_cita` | Identificador relacionado con Reservas de citas. |
| `monto` | `decimal(10,2)` | NO | — | — | — | Importe monetario. |
| `metodo_pago` | `varchar(50)` | NO | — | — | — | Nombre del método elegido; el controlador valida que esté activo en `metodos_pago`, pero no hay una FK desde esta columna. |
| `estado_pago` | `varchar(30)` | YES | — | `'Completado'` | — | Situación del pago; el controlador registra los pagos validados como `Completado`. |
| `fecha_pago` | `timestamp` | NO | — | `current_timestamp()` | — | Fecha y hora de registro del pago. |

## `plantillas_notificacion` — Plantillas de notificación

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_plantilla` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `codigo` | `varchar(60)` | NO | Única | — | — | Código identificador. |
| `asunto` | `varchar(160)` | NO | — | — | — | Asunto guardado para la plantilla de notificación. |
| `contenido` | `text` | NO | — | — | — | Texto guardado como contenido de la plantilla; no se encontró una rutina que lo envíe en el flujo actual. |
| `activa` | `tinyint(1)` | NO | — | `1` | — | Indica si la plantilla está habilitada. |

## `recursos` — Recursos de sucursal

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_recurso` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_sucursal` | `int(11)` | NO | Índice, FK | — | `sucursales.id_sucursal` | Identificador relacionado con Sucursales. |
| `nombre` | `varchar(100)` | NO | — | — | — | Nombre visible. |
| `tipo` | `varchar(50)` | NO | — | — | — | Clasificación del recurso, por ejemplo, consultorio. |
| `capacidad` | `int(11)` | NO | — | `1` | — | Número máximo de citas simultáneas que el modelo permite asignar al recurso. |
| `activo` | `tinyint(1)` | NO | — | `1` | — | Indica si el recurso puede seleccionarse; el modelo solo ofrece recursos activos al reservar. |

## `resenas` — Reseñas

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_resena` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `id_cita` | `int(11)` | NO | Índice, FK | — | `citas.id_cita` | Identificador relacionado con Reservas de citas. |
| `calificacion` | `int(11)` | NO | — | — | — | Puntuación de la reseña. |
| `comentario` | `text` | YES | — | `NULL` | — | Comentario asociado. |
| `fecha_resena` | `timestamp` | NO | — | `current_timestamp()` | — | Fecha y hora en que se registra la reseña. |

## `roles` — Roles de acceso

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_rol` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `nombre_rol` | `varchar(50)` | NO | — | — | — | Nombre del rol que se asigna a una cuenta y se consulta para autorizar el acceso. |

## `servicios` — Catálogo de servicios

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_servicio` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `nombre` | `varchar(100)` | NO | — | — | — | Nombre visible. |
| `descripcion` | `text` | YES | — | `NULL` | — | Descripción del registro. |
| `precio` | `decimal(10,2)` | NO | — | — | — | Precio numérico; la interfaz lo presenta en soles. |
| `duracion_minutos` | `int(11)` | NO | — | — | — | Duración del servicio en minutos. |

## `servicios_categorias` — Relación entre servicios y categorías

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_servicio` | `int(11)` | NO | PK, FK | — | `servicios.id_servicio` | Identificador primario del registro. |
| `id_categoria` | `int(11)` | NO | PK, FK | — | `categorias_servicios.id_categoria` | Identificador primario del registro. |

## `sucursales` — Sucursales

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_sucursal` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `nombre` | `varchar(100)` | NO | Única | — | — | Nombre visible. |
| `direccion` | `varchar(255)` | NO | — | — | — | Dirección de la sucursal, mostrada en la sección de operaciones. |
| `telefono` | `varchar(20)` | YES | — | `NULL` | — | Número telefónico de contacto. |
| `zona_horaria` | `varchar(64)` | NO | — | `'America/Mexico_City'` | — | Zona horaria guardada para la sucursal y mostrada en administración; el calendario de la aplicación usa además `APP_TIMEZONE` global. |
| `activa` | `tinyint(1)` | NO | — | `1` | — | Indica si la sucursal se muestra como disponible en las opciones de la aplicación. |

## `sucursales_empleados` — Relación entre sucursales y empleados

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_sucursal` | `int(11)` | NO | PK, FK | — | `sucursales.id_sucursal` | Identificador primario del registro. |
| `id_empleado` | `int(11)` | NO | PK, FK | — | `empleados.id_empleado` | Identificador primario del registro. |
| `activo` | `tinyint(1)` | NO | — | `1` | — | Indica si la relación empleado-sucursal está habilitada. |

## `sucursales_servicios` — Relación entre sucursales y servicios

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_sucursal` | `int(11)` | NO | PK, FK | — | `sucursales.id_sucursal` | Identificador primario del registro. |
| `id_servicio` | `int(11)` | NO | PK, FK | — | `servicios.id_servicio` | Identificador primario del registro. |
| `precio_especial` | `decimal(10,2)` | YES | — | `NULL` | — | Precio del servicio en esta sucursal; si es nulo, el modelo usa el precio general de `servicios`. |
| `activo` | `tinyint(1)` | NO | — | `1` | — | Indica si el servicio puede ofrecerse en la sucursal; el modelo filtra las relaciones activas. |

## `usuarios` — Cuentas de usuario

| Campo | Tipo | Nulo | Clave | Predeterminado | Referencia | Descripción |
|---|---|---:|---|---|---|---|
| `id_usuario` | `int(11)` | NO | PK, auto_increment | — | — | Identificador primario del registro. |
| `nombre` | `varchar(100)` | NO | — | — | — | Nombre visible. |
| `email` | `varchar(100)` | NO | Única | — | — | Correo electrónico de la cuenta. |
| `password` | `varchar(255)` | NO | — | — | — | Hash de contraseña; no almacenar texto plano. |
| `id_rol` | `int(11)` | NO | Índice, FK | — | `roles.id_rol` | Identificador relacionado con Roles de acceso. |
| `fecha_creacion` | `timestamp` | NO | — | `current_timestamp()` | — | Fecha de creación del registro. |
| `creado_por` | `int(11)` | YES | Índice, FK | `NULL` | `usuarios.id_usuario` | Identificador relacionado con Cuentas de usuario. |

## Relaciones con clave foránea

| Tabla hija | Campo | Tabla padre | Campo referenciado |
|---|---|---|---|
| `ausencias_empleados` | `id_empleado` | `empleados` | `id_empleado` |
| `citas` | `id_cliente` | `usuarios` | `id_usuario` |
| `citas` | `id_empleado` | `empleados` | `id_empleado` |
| `citas` | `id_servicio` | `servicios` | `id_servicio` |
| `citas` | `id_sucursal` | `sucursales` | `id_sucursal` |
| `citas_descuentos` | `id_cita` | `citas` | `id_cita` |
| `citas_descuentos` | `id_descuento` | `descuentos` | `id_descuento` |
| `citas_recursos` | `id_cita` | `citas` | `id_cita` |
| `citas_recursos` | `id_recurso` | `recursos` | `id_recurso` |
| `detalle_facturas` | `id_factura` | `facturas` | `id_factura` |
| `detalle_facturas` | `id_servicio` | `servicios` | `id_servicio` |
| `empleados` | `id_especialidad` | `especialidades` | `id_especialidad` |
| `empleados` | `id_usuario` | `usuarios` | `id_usuario` |
| `empleados_servicios` | `id_empleado` | `empleados` | `id_empleado` |
| `empleados_servicios` | `id_servicio` | `servicios` | `id_servicio` |
| `excepciones_horario` | `id_empleado` | `empleados` | `id_empleado` |
| `facturas` | `id_cita` | `citas` | `id_cita` |
| `historial_estados_cita` | `id_cita` | `citas` | `id_cita` |
| `historial_estados_cita` | `id_usuario` | `usuarios` | `id_usuario` |
| `horarios` | `id_empleado` | `empleados` | `id_empleado` |
| `listas_espera` | `id_cliente` | `usuarios` | `id_usuario` |
| `listas_espera` | `id_empleado` | `empleados` | `id_empleado` |
| `listas_espera` | `id_servicio` | `servicios` | `id_servicio` |
| `listas_espera` | `id_sucursal` | `sucursales` | `id_sucursal` |
| `notificaciones` | `id_cita` | `citas` | `id_cita` |
| `notificaciones` | `id_plantilla` | `plantillas_notificacion` | `id_plantilla` |
| `notificaciones` | `id_usuario` | `usuarios` | `id_usuario` |
| `pagos` | `id_cita` | `citas` | `id_cita` |
| `recursos` | `id_sucursal` | `sucursales` | `id_sucursal` |
| `resenas` | `id_cita` | `citas` | `id_cita` |
| `servicios_categorias` | `id_categoria` | `categorias_servicios` | `id_categoria` |
| `servicios_categorias` | `id_servicio` | `servicios` | `id_servicio` |
| `sucursales_empleados` | `id_empleado` | `empleados` | `id_empleado` |
| `sucursales_empleados` | `id_sucursal` | `sucursales` | `id_sucursal` |
| `sucursales_servicios` | `id_servicio` | `servicios` | `id_servicio` |
| `sucursales_servicios` | `id_sucursal` | `sucursales` | `id_sucursal` |
| `usuarios` | `creado_por` | `usuarios` | `id_usuario` |
| `usuarios` | `id_rol` | `roles` | `id_rol` |