-- Ejecutar una sola vez en la base existente bd_citas.
-- Permite que una cita se registre sin usuario y conserva los datos de contacto.
ALTER TABLE citas
    MODIFY COLUMN id_cliente int(11) DEFAULT NULL,
    ADD COLUMN cliente_nombre varchar(100) DEFAULT NULL,
    ADD COLUMN cliente_apellidos varchar(100) DEFAULT NULL,
    ADD COLUMN cliente_telefono varchar(20) DEFAULT NULL,
    ADD COLUMN cliente_dni varchar(20) DEFAULT NULL;
