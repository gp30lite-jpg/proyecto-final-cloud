-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: bd_citas
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `bd_citas`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `bd_citas` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `bd_citas`;

--
-- Table structure for table `auditoria_citas`
--

DROP TABLE IF EXISTS `auditoria_citas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `auditoria_citas` (
  `id_auditoria` int(11) NOT NULL AUTO_INCREMENT,
  `id_cita` int(11) NOT NULL,
  `accion` varchar(50) NOT NULL,
  `detalles` text DEFAULT NULL,
  `fecha_cambio` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_auditoria`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auditoria_citas`
--

LOCK TABLES `auditoria_citas` WRITE;
/*!40000 ALTER TABLE `auditoria_citas` DISABLE KEYS */;
INSERT INTO `auditoria_citas` VALUES (1,1,'Creación','Reserva de demostración registrada','2026-10-25 02:27:13'),(2,2,'Creación','Reserva de demostración registrada','2026-10-25 02:27:13'),(3,3,'Creación','Cita registrada','2026-11-24 02:53:56'),(4,4,'Creación','Cita registrada','2026-11-29 02:03:29'),(5,5,'Creación','Cita registrada','2026-11-29 02:03:36'),(6,6,'Creación','Cita registrada','2026-11-29 02:03:36'),(7,7,'Creación','Cita registrada','2026-11-29 02:03:37'),(8,8,'Creación','Cita registrada','2026-11-29 02:03:37'),(9,9,'Creación','Cita registrada','2026-11-29 02:03:38'),(10,10,'Creación','Cita registrada','2026-11-29 02:03:39'),(11,11,'Creación','Cita registrada','2026-11-29 02:03:39'),(12,1,'Cambio de estado','Nuevo estado: Completada','2026-11-29 02:03:47'),(13,3,'Cambio de estado','Nuevo estado: Completada','2026-11-29 02:03:48'),(14,7,'Cambio de estado','Nuevo estado: Confirmada','2026-11-29 02:04:08');
/*!40000 ALTER TABLE `auditoria_citas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ausencias_empleados`
--

DROP TABLE IF EXISTS `ausencias_empleados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ausencias_empleados` (
  `id_ausencia` int(11) NOT NULL AUTO_INCREMENT,
  `id_empleado` int(11) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `motivo` varchar(255) NOT NULL,
  `estado` enum('Pendiente','Aprobada','Rechazada') NOT NULL DEFAULT 'Aprobada',
  PRIMARY KEY (`id_ausencia`),
  KEY `idx_ausencia_empleado_fechas` (`id_empleado`,`fecha_inicio`,`fecha_fin`),
  CONSTRAINT `fk_ausencia_empleado` FOREIGN KEY (`id_empleado`) REFERENCES `empleados` (`id_empleado`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ausencias_empleados`
--

LOCK TABLES `ausencias_empleados` WRITE;
/*!40000 ALTER TABLE `ausencias_empleados` DISABLE KEYS */;
/*!40000 ALTER TABLE `ausencias_empleados` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorias_servicios`
--

DROP TABLE IF EXISTS `categorias_servicios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categorias_servicios` (
  `id_categoria` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `activa` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_categoria`),
  UNIQUE KEY `uq_categoria_servicio_nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias_servicios`
--

LOCK TABLES `categorias_servicios` WRITE;
/*!40000 ALTER TABLE `categorias_servicios` DISABLE KEYS */;
INSERT INTO `categorias_servicios` VALUES (1,'General','Categor├¡a predeterminada para los servicios existentes.',1);
/*!40000 ALTER TABLE `categorias_servicios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `citas`
--

DROP TABLE IF EXISTS `citas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `citas` (
  `id_cita` int(11) NOT NULL AUTO_INCREMENT,
  `id_cliente` int(11) DEFAULT NULL,
  `id_empleado` int(11) NOT NULL,
  `id_servicio` int(11) NOT NULL,
  `id_sucursal` int(11) DEFAULT NULL,
  `fecha_cita` date NOT NULL,
  `hora_cita` time NOT NULL,
  `estado` varchar(30) DEFAULT 'Pendiente',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `cliente_nombre` varchar(100) DEFAULT NULL,
  `cliente_apellidos` varchar(100) DEFAULT NULL,
  `cliente_telefono` varchar(20) DEFAULT NULL,
  `cliente_dni` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_cita`),
  KEY `fk_cita_cliente` (`id_cliente`),
  KEY `fk_cita_empleado` (`id_empleado`),
  KEY `fk_cita_servicio` (`id_servicio`),
  KEY `fk_cita_sucursal` (`id_sucursal`),
  CONSTRAINT `fk_cita_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE,
  CONSTRAINT `fk_cita_empleado` FOREIGN KEY (`id_empleado`) REFERENCES `empleados` (`id_empleado`) ON UPDATE CASCADE,
  CONSTRAINT `fk_cita_servicio` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`) ON UPDATE CASCADE,
  CONSTRAINT `fk_cita_sucursal` FOREIGN KEY (`id_sucursal`) REFERENCES `sucursales` (`id_sucursal`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `citas`
--

LOCK TABLES `citas` WRITE;
/*!40000 ALTER TABLE `citas` DISABLE KEYS */;
INSERT INTO `citas` (`id_cita`,`id_cliente`,`id_empleado`,`id_servicio`,`id_sucursal`,`fecha_cita`,`hora_cita`,`estado`,`fecha_registro`) VALUES (1,3,1,1,1,'2026-10-26','10:00:00','Completada','2026-10-25 02:27:13'),(2,4,1,2,1,'2026-10-27','11:30:00','Confirmada','2026-10-25 02:27:13'),(3,3,1,1,1,'2026-11-24','10:00:00','Completada','2026-11-24 02:53:56'),(4,3,1,1,1,'2026-12-01','10:00:00','Pendiente','2026-11-29 02:03:29'),(5,4,1,1,1,'2026-12-02','10:00:00','Pendiente','2026-11-29 02:03:36'),(6,4,1,1,1,'2026-12-03','10:00:00','Pendiente','2026-11-29 02:03:36'),(7,3,1,1,1,'2026-12-04','10:00:00','Confirmada','2026-11-29 02:03:37'),(8,4,1,1,1,'2026-12-07','10:00:00','Pendiente','2026-11-29 02:03:37'),(9,4,1,1,1,'2026-12-08','10:00:00','Pendiente','2026-11-29 02:03:38'),(10,4,1,1,1,'2026-12-09','10:00:00','Pendiente','2026-11-29 02:03:39'),(11,4,1,1,1,'2026-12-10','10:00:00','Pendiente','2026-11-29 02:03:39');
/*!40000 ALTER TABLE `citas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `citas_descuentos`
--

DROP TABLE IF EXISTS `citas_descuentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `citas_descuentos` (
  `id_cita` int(11) NOT NULL,
  `id_descuento` int(11) NOT NULL,
  `monto_aplicado` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_cita`,`id_descuento`),
  KEY `fk_cita_descuento_descuento` (`id_descuento`),
  CONSTRAINT `fk_cita_descuento_cita` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_cita_descuento_descuento` FOREIGN KEY (`id_descuento`) REFERENCES `descuentos` (`id_descuento`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `citas_descuentos`
--

LOCK TABLES `citas_descuentos` WRITE;
/*!40000 ALTER TABLE `citas_descuentos` DISABLE KEYS */;
/*!40000 ALTER TABLE `citas_descuentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `citas_recursos`
--

DROP TABLE IF EXISTS `citas_recursos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `citas_recursos` (
  `id_cita` int(11) NOT NULL,
  `id_recurso` int(11) NOT NULL,
  PRIMARY KEY (`id_cita`,`id_recurso`),
  KEY `fk_cita_recurso_recurso` (`id_recurso`),
  CONSTRAINT `fk_cita_recurso_cita` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_cita_recurso_recurso` FOREIGN KEY (`id_recurso`) REFERENCES `recursos` (`id_recurso`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `citas_recursos`
--

LOCK TABLES `citas_recursos` WRITE;
/*!40000 ALTER TABLE `citas_recursos` DISABLE KEYS */;
INSERT INTO `citas_recursos` VALUES (1,1),(2,1);
/*!40000 ALTER TABLE `citas_recursos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `descuentos`
--

DROP TABLE IF EXISTS `descuentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `descuentos` (
  `id_descuento` int(11) NOT NULL AUTO_INCREMENT,
  `codigo` varchar(40) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `tipo` enum('Porcentaje','Monto') NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_descuento`),
  UNIQUE KEY `uq_descuento_codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `descuentos`
--

LOCK TABLES `descuentos` WRITE;
/*!40000 ALTER TABLE `descuentos` DISABLE KEYS */;
/*!40000 ALTER TABLE `descuentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detalle_facturas`
--

DROP TABLE IF EXISTS `detalle_facturas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detalle_facturas` (
  `id_detalle` int(11) NOT NULL AUTO_INCREMENT,
  `id_factura` int(11) NOT NULL,
  `id_servicio` int(11) DEFAULT NULL,
  `descripcion` varchar(255) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL DEFAULT 1.00,
  `precio_unitario` decimal(10,2) NOT NULL,
  `importe` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_detalle`),
  KEY `fk_detalle_factura` (`id_factura`),
  KEY `fk_detalle_servicio` (`id_servicio`),
  CONSTRAINT `fk_detalle_factura` FOREIGN KEY (`id_factura`) REFERENCES `facturas` (`id_factura`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_detalle_servicio` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detalle_facturas`
--

LOCK TABLES `detalle_facturas` WRITE;
/*!40000 ALTER TABLE `detalle_facturas` DISABLE KEYS */;
INSERT INTO `detalle_facturas` VALUES (1,1,1,'Consulta inicial (demo)',1.00,650.00,650.00),(2,2,1,'Consulta inicial (demo)',1.00,650.00,650.00);
/*!40000 ALTER TABLE `detalle_facturas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `empleados`
--

DROP TABLE IF EXISTS `empleados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `empleados` (
  `id_empleado` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `id_especialidad` int(11) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  PRIMARY KEY (`id_empleado`),
  KEY `fk_empleado_usuario` (`id_usuario`),
  KEY `fk_empleado_especialidad` (`id_especialidad`),
  CONSTRAINT `fk_empleado_especialidad` FOREIGN KEY (`id_especialidad`) REFERENCES `especialidades` (`id_especialidad`) ON UPDATE CASCADE,
  CONSTRAINT `fk_empleado_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `empleados`
--

LOCK TABLES `empleados` WRITE;
/*!40000 ALTER TABLE `empleados` DISABLE KEYS */;
INSERT INTO `empleados` VALUES (1,2,1,'+52 55 5555 0101');
/*!40000 ALTER TABLE `empleados` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `empleados_servicios`
--

DROP TABLE IF EXISTS `empleados_servicios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `empleados_servicios` (
  `id_empleado` int(11) NOT NULL,
  `id_servicio` int(11) NOT NULL,
  PRIMARY KEY (`id_empleado`,`id_servicio`),
  KEY `fk_empleado_servicio_servicio` (`id_servicio`),
  CONSTRAINT `fk_empleado_servicio_empleado` FOREIGN KEY (`id_empleado`) REFERENCES `empleados` (`id_empleado`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_empleado_servicio_servicio` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `empleados_servicios`
--

LOCK TABLES `empleados_servicios` WRITE;
/*!40000 ALTER TABLE `empleados_servicios` DISABLE KEYS */;
INSERT INTO `empleados_servicios` VALUES (1,1),(1,2),(1,3);
/*!40000 ALTER TABLE `empleados_servicios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `especialidades`
--

DROP TABLE IF EXISTS `especialidades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `especialidades` (
  `id_especialidad` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_especialidad` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  PRIMARY KEY (`id_especialidad`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `especialidades`
--

LOCK TABLES `especialidades` WRITE;
/*!40000 ALTER TABLE `especialidades` DISABLE KEYS */;
INSERT INTO `especialidades` VALUES (1,'Atención integral (demo)','Especialidad de ejemplo para presentar el sistema.');
/*!40000 ALTER TABLE `especialidades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estados_cita`
--

DROP TABLE IF EXISTS `estados_cita`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `estados_cita` (
  `id_estado` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(30) NOT NULL,
  `color` varchar(20) NOT NULL DEFAULT 'neutral',
  PRIMARY KEY (`id_estado`),
  UNIQUE KEY `uq_estado_cita_nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estados_cita`
--

LOCK TABLES `estados_cita` WRITE;
/*!40000 ALTER TABLE `estados_cita` DISABLE KEYS */;
INSERT INTO `estados_cita` VALUES (1,'Pendiente','warning'),(2,'Confirmada','success'),(3,'Completada','success'),(4,'Cancelada','danger');
/*!40000 ALTER TABLE `estados_cita` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `excepciones_horario`
--

DROP TABLE IF EXISTS `excepciones_horario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `excepciones_horario` (
  `id_excepcion` int(11) NOT NULL AUTO_INCREMENT,
  `id_empleado` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora_inicio` time DEFAULT NULL,
  `hora_fin` time DEFAULT NULL,
  `tipo` enum('Bloqueo','Horario especial') NOT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_excepcion`),
  KEY `idx_excepcion_empleado_fecha` (`id_empleado`,`fecha`),
  CONSTRAINT `fk_excepcion_empleado` FOREIGN KEY (`id_empleado`) REFERENCES `empleados` (`id_empleado`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `excepciones_horario`
--

LOCK TABLES `excepciones_horario` WRITE;
/*!40000 ALTER TABLE `excepciones_horario` DISABLE KEYS */;
/*!40000 ALTER TABLE `excepciones_horario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facturas`
--

DROP TABLE IF EXISTS `facturas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `facturas` (
  `id_factura` int(11) NOT NULL AUTO_INCREMENT,
  `id_cita` int(11) NOT NULL,
  `folio` varchar(40) NOT NULL,
  `fecha_emision` timestamp NOT NULL DEFAULT current_timestamp(),
  `subtotal` decimal(10,2) NOT NULL,
  `impuesto` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `estado` enum('Emitida','Cancelada') NOT NULL DEFAULT 'Emitida',
  PRIMARY KEY (`id_factura`),
  UNIQUE KEY `uq_factura_cita` (`id_cita`),
  UNIQUE KEY `uq_factura_folio` (`folio`),
  CONSTRAINT `fk_factura_cita` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facturas`
--

LOCK TABLES `facturas` WRITE;
/*!40000 ALTER TABLE `facturas` DISABLE KEYS */;
INSERT INTO `facturas` VALUES (1,1,'CN-1-20261128200347','2026-11-29 02:03:47',650.00,0.00,650.00,'Emitida'),(2,3,'CN-3-20261128200348','2026-11-29 02:03:48',650.00,0.00,650.00,'Emitida');
/*!40000 ALTER TABLE `facturas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `historial_estados_cita`
--

DROP TABLE IF EXISTS `historial_estados_cita`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `historial_estados_cita` (
  `id_historial` int(11) NOT NULL AUTO_INCREMENT,
  `id_cita` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `estado_anterior` varchar(30) DEFAULT NULL,
  `estado_nuevo` varchar(30) NOT NULL,
  `fecha_cambio` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_historial`),
  KEY `fk_historial_estado_usuario` (`id_usuario`),
  KEY `idx_historial_estado_cita_fecha` (`id_cita`,`fecha_cambio`),
  CONSTRAINT `fk_historial_estado_cita` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_historial_estado_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `historial_estados_cita`
--

LOCK TABLES `historial_estados_cita` WRITE;
/*!40000 ALTER TABLE `historial_estados_cita` DISABLE KEYS */;
INSERT INTO `historial_estados_cita` VALUES (1,1,NULL,NULL,'Pendiente','2026-10-25 02:27:13'),(2,2,NULL,NULL,'Confirmada','2026-10-25 02:27:13'),(3,3,3,NULL,'Pendiente','2026-11-24 02:53:56'),(4,4,3,NULL,'Pendiente','2026-11-29 02:03:29'),(5,5,4,NULL,'Pendiente','2026-11-29 02:03:36'),(6,6,4,NULL,'Pendiente','2026-11-29 02:03:36'),(7,7,3,NULL,'Pendiente','2026-11-29 02:03:37'),(8,8,4,NULL,'Pendiente','2026-11-29 02:03:37'),(9,9,4,NULL,'Pendiente','2026-11-29 02:03:38'),(10,10,4,NULL,'Pendiente','2026-11-29 02:03:39'),(11,11,4,NULL,'Pendiente','2026-11-29 02:03:39'),(12,1,NULL,'Pendiente','Completada','2026-11-29 02:03:47'),(13,3,NULL,'Pendiente','Completada','2026-11-29 02:03:48'),(14,7,NULL,'Pendiente','Confirmada','2026-11-29 02:04:08');
/*!40000 ALTER TABLE `historial_estados_cita` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `horarios`
--

DROP TABLE IF EXISTS `horarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `horarios` (
  `id_horario` int(11) NOT NULL AUTO_INCREMENT,
  `id_empleado` int(11) NOT NULL,
  `dia_semana` varchar(20) NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  PRIMARY KEY (`id_horario`),
  KEY `fk_horario_empleado` (`id_empleado`),
  CONSTRAINT `fk_horario_empleado` FOREIGN KEY (`id_empleado`) REFERENCES `empleados` (`id_empleado`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `horarios`
--

LOCK TABLES `horarios` WRITE;
/*!40000 ALTER TABLE `horarios` DISABLE KEYS */;
INSERT INTO `horarios` VALUES (1,1,'Lunes','09:00:00','17:00:00'),(2,1,'Martes','09:00:00','17:00:00'),(3,1,'Miércoles','09:00:00','17:00:00'),(4,1,'Jueves','09:00:00','17:00:00'),(5,1,'Viernes','09:00:00','17:00:00');
/*!40000 ALTER TABLE `horarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `listas_espera`
--

DROP TABLE IF EXISTS `listas_espera`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `listas_espera` (
  `id_lista` int(11) NOT NULL AUTO_INCREMENT,
  `id_cliente` int(11) NOT NULL,
  `id_servicio` int(11) NOT NULL,
  `id_empleado` int(11) DEFAULT NULL,
  `id_sucursal` int(11) DEFAULT NULL,
  `fecha_preferida` date DEFAULT NULL,
  `turno_preferido` enum('Mañana','Tarde','Indiferente') NOT NULL DEFAULT 'Indiferente',
  `estado` enum('Activa','Notificada','Atendida','Cancelada') NOT NULL DEFAULT 'Activa',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_lista`),
  KEY `fk_lista_cliente` (`id_cliente`),
  KEY `fk_lista_servicio` (`id_servicio`),
  KEY `fk_lista_empleado` (`id_empleado`),
  KEY `fk_lista_sucursal` (`id_sucursal`),
  CONSTRAINT `fk_lista_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_lista_empleado` FOREIGN KEY (`id_empleado`) REFERENCES `empleados` (`id_empleado`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_lista_servicio` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_lista_sucursal` FOREIGN KEY (`id_sucursal`) REFERENCES `sucursales` (`id_sucursal`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `listas_espera`
--

LOCK TABLES `listas_espera` WRITE;
/*!40000 ALTER TABLE `listas_espera` DISABLE KEYS */;
/*!40000 ALTER TABLE `listas_espera` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metodos_pago`
--

DROP TABLE IF EXISTS `metodos_pago`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `metodos_pago` (
  `id_metodo` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_metodo`),
  UNIQUE KEY `uq_metodo_pago_nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metodos_pago`
--

LOCK TABLES `metodos_pago` WRITE;
/*!40000 ALTER TABLE `metodos_pago` DISABLE KEYS */;
INSERT INTO `metodos_pago` VALUES (1,'Efectivo',1),(2,'Tarjeta',1),(3,'Transferencia',1);
/*!40000 ALTER TABLE `metodos_pago` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notificaciones`
--

DROP TABLE IF EXISTS `notificaciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notificaciones` (
  `id_notificacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `id_plantilla` int(11) DEFAULT NULL,
  `id_cita` int(11) DEFAULT NULL,
  `canal` enum('Email','Sistema') NOT NULL DEFAULT 'Sistema',
  `destinatario` varchar(160) NOT NULL,
  `estado` enum('Pendiente','Enviada','Fallida') NOT NULL DEFAULT 'Pendiente',
  `fecha_programada` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_envio` datetime DEFAULT NULL,
  PRIMARY KEY (`id_notificacion`),
  KEY `fk_notificacion_plantilla` (`id_plantilla`),
  KEY `fk_notificacion_cita` (`id_cita`),
  KEY `idx_notificacion_usuario_fecha` (`id_usuario`,`fecha_programada`),
  CONSTRAINT `fk_notificacion_cita` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_notificacion_plantilla` FOREIGN KEY (`id_plantilla`) REFERENCES `plantillas_notificacion` (`id_plantilla`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_notificacion_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notificaciones`
--

LOCK TABLES `notificaciones` WRITE;
/*!40000 ALTER TABLE `notificaciones` DISABLE KEYS */;
INSERT INTO `notificaciones` VALUES (1,3,1,3,'Sistema','sofia.demo@citanova.test','Pendiente','2026-11-23 21:53:56',NULL),(2,3,1,4,'Sistema','sofia.demo@citanova.test','Pendiente','2026-11-28 21:03:29',NULL),(3,4,1,5,'Sistema','diego.demo@citanova.test','Pendiente','2026-11-28 21:03:36',NULL),(4,4,1,6,'Sistema','diego.demo@citanova.test','Pendiente','2026-11-28 21:03:36',NULL),(5,3,1,7,'Sistema','sofia.demo@citanova.test','Pendiente','2026-11-28 21:03:37',NULL),(6,4,1,8,'Sistema','diego.demo@citanova.test','Pendiente','2026-11-28 21:03:37',NULL),(7,4,1,9,'Sistema','diego.demo@citanova.test','Pendiente','2026-11-28 21:03:38',NULL),(8,4,1,10,'Sistema','diego.demo@citanova.test','Pendiente','2026-11-28 21:03:39',NULL),(9,4,1,11,'Sistema','diego.demo@citanova.test','Pendiente','2026-11-28 21:03:39',NULL),(10,3,2,1,'Sistema','sofia.demo@citanova.test','Pendiente','2026-11-28 21:03:47',NULL),(11,3,2,3,'Sistema','sofia.demo@citanova.test','Pendiente','2026-11-28 21:03:48',NULL),(12,3,2,7,'Sistema','sofia.demo@citanova.test','Pendiente','2026-11-28 21:04:08',NULL);
/*!40000 ALTER TABLE `notificaciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pagos`
--

DROP TABLE IF EXISTS `pagos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pagos` (
  `id_pago` int(11) NOT NULL AUTO_INCREMENT,
  `id_cita` int(11) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `metodo_pago` varchar(50) NOT NULL,
  `estado_pago` varchar(30) DEFAULT 'Completado',
  `fecha_pago` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_pago`),
  KEY `fk_pago_cita` (`id_cita`),
  CONSTRAINT `fk_pago_cita` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pagos`
--

LOCK TABLES `pagos` WRITE;
/*!40000 ALTER TABLE `pagos` DISABLE KEYS */;
INSERT INTO `pagos` VALUES (1,3,650.00,'Efectivo','Completado','2026-11-29 02:05:10');
/*!40000 ALTER TABLE `pagos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `plantillas_notificacion`
--

DROP TABLE IF EXISTS `plantillas_notificacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `plantillas_notificacion` (
  `id_plantilla` int(11) NOT NULL AUTO_INCREMENT,
  `codigo` varchar(60) NOT NULL,
  `asunto` varchar(160) NOT NULL,
  `contenido` text NOT NULL,
  `activa` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_plantilla`),
  UNIQUE KEY `uq_plantilla_codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plantillas_notificacion`
--

LOCK TABLES `plantillas_notificacion` WRITE;
/*!40000 ALTER TABLE `plantillas_notificacion` DISABLE KEYS */;
INSERT INTO `plantillas_notificacion` VALUES (1,'cita_creada','Solicitud de cita recibida','Tu solicitud de cita fue registrada.',1),(2,'cita_estado','Actualizaci├│n de tu cita','El estado de tu cita fue actualizado.',1);
/*!40000 ALTER TABLE `plantillas_notificacion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recursos`
--

DROP TABLE IF EXISTS `recursos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recursos` (
  `id_recurso` int(11) NOT NULL AUTO_INCREMENT,
  `id_sucursal` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `capacidad` int(11) NOT NULL DEFAULT 1,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_recurso`),
  UNIQUE KEY `uq_recurso_sucursal_nombre` (`id_sucursal`,`nombre`),
  CONSTRAINT `fk_recurso_sucursal` FOREIGN KEY (`id_sucursal`) REFERENCES `sucursales` (`id_sucursal`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recursos`
--

LOCK TABLES `recursos` WRITE;
/*!40000 ALTER TABLE `recursos` DISABLE KEYS */;
INSERT INTO `recursos` VALUES (1,1,'Consultorio 1','Consultorio',1,1);
/*!40000 ALTER TABLE `recursos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resenas`
--

DROP TABLE IF EXISTS `resenas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `resenas` (
  `id_resena` int(11) NOT NULL AUTO_INCREMENT,
  `id_cita` int(11) NOT NULL,
  `calificacion` int(11) NOT NULL CHECK (`calificacion` between 1 and 5),
  `comentario` text DEFAULT NULL,
  `fecha_resena` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_resena`),
  KEY `fk_resena_cita` (`id_cita`),
  CONSTRAINT `fk_resena_cita` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resenas`
--

LOCK TABLES `resenas` WRITE;
/*!40000 ALTER TABLE `resenas` DISABLE KEYS */;
INSERT INTO `resenas` VALUES (1,3,5,'La atención fue puntual y el proceso resultó sencillo.','2026-11-29 02:05:19');
/*!40000 ALTER TABLE `resenas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_rol` varchar(50) NOT NULL,
  PRIMARY KEY (`id_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Administrador'),(2,'Empleado'),(3,'Cliente');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `servicios`
--

DROP TABLE IF EXISTS `servicios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `servicios` (
  `id_servicio` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `duracion_minutos` int(11) NOT NULL,
  PRIMARY KEY (`id_servicio`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `servicios`
--

LOCK TABLES `servicios` WRITE;
/*!40000 ALTER TABLE `servicios` DISABLE KEYS */;
INSERT INTO `servicios` VALUES (1,'Consulta inicial (demo)','Servicio de ejemplo para la demostración.',650.00,45),(2,'Sesión de seguimiento (demo)','Servicio breve de seguimiento para la demostración.',420.00,30),(3,'Consulta de bienestar','Consulta personalizada de orientación y bienestar.',500.00,45);
/*!40000 ALTER TABLE `servicios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `servicios_categorias`
--

DROP TABLE IF EXISTS `servicios_categorias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `servicios_categorias` (
  `id_servicio` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  PRIMARY KEY (`id_servicio`,`id_categoria`),
  KEY `fk_servicio_categoria_categoria` (`id_categoria`),
  CONSTRAINT `fk_servicio_categoria_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categorias_servicios` (`id_categoria`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_servicio_categoria_servicio` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `servicios_categorias`
--

LOCK TABLES `servicios_categorias` WRITE;
/*!40000 ALTER TABLE `servicios_categorias` DISABLE KEYS */;
INSERT INTO `servicios_categorias` VALUES (1,1),(2,1),(3,1);
/*!40000 ALTER TABLE `servicios_categorias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sucursales`
--

DROP TABLE IF EXISTS `sucursales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sucursales` (
  `id_sucursal` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `zona_horaria` varchar(64) NOT NULL DEFAULT 'America/Mexico_City',
  `activa` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_sucursal`),
  UNIQUE KEY `uq_sucursal_nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sucursales`
--

LOCK TABLES `sucursales` WRITE;
/*!40000 ALTER TABLE `sucursales` DISABLE KEYS */;
INSERT INTO `sucursales` VALUES (1,'Sucursal principal','Dirección pendiente de configurar',NULL,'America/Mexico_City',1);
/*!40000 ALTER TABLE `sucursales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sucursales_empleados`
--

DROP TABLE IF EXISTS `sucursales_empleados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sucursales_empleados` (
  `id_sucursal` int(11) NOT NULL,
  `id_empleado` int(11) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_sucursal`,`id_empleado`),
  KEY `fk_sucursal_empleado_empleado` (`id_empleado`),
  CONSTRAINT `fk_sucursal_empleado_empleado` FOREIGN KEY (`id_empleado`) REFERENCES `empleados` (`id_empleado`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sucursal_empleado_sucursal` FOREIGN KEY (`id_sucursal`) REFERENCES `sucursales` (`id_sucursal`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sucursales_empleados`
--

LOCK TABLES `sucursales_empleados` WRITE;
/*!40000 ALTER TABLE `sucursales_empleados` DISABLE KEYS */;
INSERT INTO `sucursales_empleados` VALUES (1,1,1);
/*!40000 ALTER TABLE `sucursales_empleados` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sucursales_servicios`
--

DROP TABLE IF EXISTS `sucursales_servicios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sucursales_servicios` (
  `id_sucursal` int(11) NOT NULL,
  `id_servicio` int(11) NOT NULL,
  `precio_especial` decimal(10,2) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_sucursal`,`id_servicio`),
  KEY `fk_sucursal_servicio_servicio` (`id_servicio`),
  CONSTRAINT `fk_sucursal_servicio_servicio` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sucursal_servicio_sucursal` FOREIGN KEY (`id_sucursal`) REFERENCES `sucursales` (`id_sucursal`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sucursales_servicios`
--

LOCK TABLES `sucursales_servicios` WRITE;
/*!40000 ALTER TABLE `sucursales_servicios` DISABLE KEYS */;
INSERT INTO `sucursales_servicios` VALUES (1,1,NULL,1),(1,2,NULL,1),(1,3,NULL,1);
/*!40000 ALTER TABLE `sucursales_servicios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `creado_por` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `email` (`email`),
  KEY `fk_usuario_rol` (`id_rol`),
  KEY `fk_usuario_creador` (`creado_por`),
  CONSTRAINT `fk_usuario_creador` FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (2,'Alex Rivera · Demo','profesional.demo@citanova.test','$2y$10$3OgArSXlymvkHYj9m4uWvOYyQC6yHGBshS6TUarnjJyMyv/jRZ0hW',2,'2026-10-25 02:27:12',NULL),(3,'Sofía Martínez · Demo','sofia.demo@citanova.test','$2y$10$v1tShMpHVyqwkTGNOZvUEe3rWnuPlwgjxYCVsZm4slErU4JdUF58G',3,'2026-10-25 02:27:13',NULL),(4,'Diego Hernández · Demo','diego.demo@citanova.test','$2y$10$.5Qg5YqMNDgugTG5in4ChuMLmF.6a8Tz4VT1pysFiKo/ZGhk1KMWa',3,'2026-10-25 02:27:13',NULL),(7,'Administrador Demo','admin.demo@citanova.test','$2y$10$1vYxx.rVqarOOFN3NmR7z.opboIkiAKhIauy34rIRiQ5bmXNW15tm',1,'2026-11-29 02:02:41',NULL);
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'bd_citas'
--

--
-- Dumping routines for database 'bd_citas'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-29 12:38:01
