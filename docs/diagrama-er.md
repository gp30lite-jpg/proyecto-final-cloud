# Diagrama entidad-relación — CitaNova

Generado desde las claves primarias y foráneas declaradas en MySQL `bd_citas`.
El esquema contiene 30 tablas y 38 relaciones.

```mermaid
erDiagram
    auditoria_citas {
        int id_auditoria PK
    }
    ausencias_empleados {
        int id_ausencia PK
        int id_empleado FK
    }
    categorias_servicios {
        int id_categoria PK
    }
    citas {
        int id_cita PK
        int id_cliente FK
        int id_empleado FK
        int id_servicio FK
        int id_sucursal FK
    }
    citas_descuentos {
        int id_cita PK, FK
        int id_descuento PK, FK
    }
    citas_recursos {
        int id_cita PK, FK
        int id_recurso PK, FK
    }
    descuentos {
        int id_descuento PK
    }
    detalle_facturas {
        int id_detalle PK
        int id_factura FK
        int id_servicio FK
    }
    empleados {
        int id_empleado PK
        int id_usuario FK
        int id_especialidad FK
    }
    empleados_servicios {
        int id_empleado PK, FK
        int id_servicio PK, FK
    }
    especialidades {
        int id_especialidad PK
    }
    estados_cita {
        int id_estado PK
    }
    excepciones_horario {
        int id_excepcion PK
        int id_empleado FK
    }
    facturas {
        int id_factura PK
        int id_cita FK
    }
    historial_estados_cita {
        int id_historial PK
        int id_cita FK
        int id_usuario FK
    }
    horarios {
        int id_horario PK
        int id_empleado FK
    }
    listas_espera {
        int id_lista PK
        int id_cliente FK
        int id_servicio FK
        int id_empleado FK
        int id_sucursal FK
    }
    metodos_pago {
        int id_metodo PK
    }
    notificaciones {
        int id_notificacion PK
        int id_usuario FK
        int id_plantilla FK
        int id_cita FK
    }
    pagos {
        int id_pago PK
        int id_cita FK
    }
    plantillas_notificacion {
        int id_plantilla PK
    }
    recursos {
        int id_recurso PK
        int id_sucursal FK
    }
    resenas {
        int id_resena PK
        int id_cita FK
    }
    roles {
        int id_rol PK
    }
    servicios {
        int id_servicio PK
    }
    servicios_categorias {
        int id_servicio PK, FK
        int id_categoria PK, FK
    }
    sucursales {
        int id_sucursal PK
    }
    sucursales_empleados {
        int id_sucursal PK, FK
        int id_empleado PK, FK
    }
    sucursales_servicios {
        int id_sucursal PK, FK
        int id_servicio PK, FK
    }
    usuarios {
        int id_usuario PK
        int id_rol FK
        int creado_por FK
    }

    empleados ||--o{ ausencias_empleados : "id_empleado"
    usuarios ||--o{ citas : "id_cliente"
    empleados ||--o{ citas : "id_empleado"
    servicios ||--o{ citas : "id_servicio"
    sucursales o|--o{ citas : "id_sucursal"
    citas ||--o{ citas_descuentos : "id_cita"
    descuentos ||--o{ citas_descuentos : "id_descuento"
    citas ||--o{ citas_recursos : "id_cita"
    recursos ||--o{ citas_recursos : "id_recurso"
    facturas ||--o{ detalle_facturas : "id_factura"
    servicios o|--o{ detalle_facturas : "id_servicio"
    especialidades ||--o{ empleados : "id_especialidad"
    usuarios ||--o{ empleados : "id_usuario"
    empleados ||--o{ empleados_servicios : "id_empleado"
    servicios ||--o{ empleados_servicios : "id_servicio"
    empleados ||--o{ excepciones_horario : "id_empleado"
    citas ||--o| facturas : "id_cita"
    citas ||--o{ historial_estados_cita : "id_cita"
    usuarios o|--o{ historial_estados_cita : "id_usuario"
    empleados ||--o{ horarios : "id_empleado"
    usuarios ||--o{ listas_espera : "id_cliente"
    empleados o|--o{ listas_espera : "id_empleado"
    servicios ||--o{ listas_espera : "id_servicio"
    sucursales o|--o{ listas_espera : "id_sucursal"
    citas o|--o{ notificaciones : "id_cita"
    plantillas_notificacion o|--o{ notificaciones : "id_plantilla"
    usuarios ||--o{ notificaciones : "id_usuario"
    citas ||--o{ pagos : "id_cita"
    sucursales ||--o{ recursos : "id_sucursal"
    citas ||--o{ resenas : "id_cita"
    categorias_servicios ||--o{ servicios_categorias : "id_categoria"
    servicios ||--o{ servicios_categorias : "id_servicio"
    empleados ||--o{ sucursales_empleados : "id_empleado"
    sucursales ||--o{ sucursales_empleados : "id_sucursal"
    servicios ||--o{ sucursales_servicios : "id_servicio"
    sucursales ||--o{ sucursales_servicios : "id_sucursal"
    usuarios o|--o{ usuarios : "creado_por"
    roles ||--o{ usuarios : "id_rol"
```

## Relaciones principales

- `usuarios` se vincula con `roles`; `creado_por` también forma una relación recursiva.
- `citas` relaciona clientes, empleados, servicios y sucursales.
- `empleados_servicios`, `servicios_categorias`, `sucursales_empleados` y `sucursales_servicios` son tablas puente.
- Pagos, reseñas, facturas, historial y notificaciones se vinculan a sus entidades padre.
- La cardinalidad indicada se deriva de nulabilidad e índices únicos declarados; reglas de aplicación adicionales podrían limitar duplicados sin una restricción SQL.
