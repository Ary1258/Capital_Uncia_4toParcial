SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET UNIQUE_CHECKS = 0;
DROP TABLE IF EXISTS `asiento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asiento` (
  `id_asiento` int(11) NOT NULL AUTO_INCREMENT,
  `nro_asiento` int(11) NOT NULL,
  `piso` int(11) NOT NULL,
  `ubicacion` varchar(30) NOT NULL,
  `placa` varchar(15) NOT NULL,
  PRIMARY KEY (`id_asiento`),
  UNIQUE KEY `uq_asiento_bus` (`placa`,`nro_asiento`),
  CONSTRAINT `fk_asiento_bus` FOREIGN KEY (`placa`) REFERENCES `bus` (`placa`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `boleto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `boleto` (
  `id_boleto` int(11) NOT NULL AUTO_INCREMENT,
  `nro_control` varchar(30) NOT NULL,
  `fecha_compra` datetime NOT NULL DEFAULT current_timestamp(),
  `monto_total` decimal(10,2) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'PAGADO',
  `id_viaje` int(11) NOT NULL,
  PRIMARY KEY (`id_boleto`),
  UNIQUE KEY `nro_control` (`nro_control`),
  KEY `fk_boleto_viaje` (`id_viaje`),
  CONSTRAINT `fk_boleto_viaje` FOREIGN KEY (`id_viaje`) REFERENCES `viaje` (`id_viaje`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `bus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bus` (
  `placa` varchar(15) NOT NULL,
  `propietario` varchar(100) NOT NULL,
  `tipo_bus` varchar(50) NOT NULL,
  `capacidad` int(11) NOT NULL,
  `id_empresa` int(11) NOT NULL,
  PRIMARY KEY (`placa`),
  KEY `fk_bus_empresa` (`id_empresa`),
  CONSTRAINT `fk_bus_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresa` (`id_empresa`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `detalle_boleto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detalle_boleto` (
  `id_detalle` int(11) NOT NULL AUTO_INCREMENT,
  `id_boleto` int(11) NOT NULL,
  `ci_pasajero` varchar(20) NOT NULL,
  `id_viaje` int(11) NOT NULL,
  `id_asiento` int(11) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_detalle`),
  UNIQUE KEY `uq_pasajero_compra` (`id_boleto`,`ci_pasajero`),
  UNIQUE KEY `uq_asiento_viaje` (`id_viaje`,`id_asiento`),
  KEY `fk_detalle_pasajero` (`ci_pasajero`),
  KEY `fk_detalle_asiento` (`id_asiento`),
  CONSTRAINT `fk_detalle_asiento` FOREIGN KEY (`id_asiento`) REFERENCES `asiento` (`id_asiento`) ON UPDATE CASCADE,
  CONSTRAINT `fk_detalle_boleto` FOREIGN KEY (`id_boleto`) REFERENCES `boleto` (`id_boleto`) ON UPDATE CASCADE,
  CONSTRAINT `fk_detalle_pasajero` FOREIGN KEY (`ci_pasajero`) REFERENCES `pasajero` (`ci_pasajero`) ON UPDATE CASCADE,
  CONSTRAINT `fk_detalle_viaje` FOREIGN KEY (`id_viaje`) REFERENCES `viaje` (`id_viaje`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `empresa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `empresa` (
  `id_empresa` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_empresa` varchar(100) NOT NULL,
  `oficina` varchar(150) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_empresa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pasajero`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pasajero` (
  `ci_pasajero` varchar(20) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `edad` int(11) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `genero` varchar(20) DEFAULT NULL,
  `procedencia` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ci_pasajero`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `viaje`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `viaje` (
  `id_viaje` int(11) NOT NULL AUTO_INCREMENT,
  `origen` varchar(100) NOT NULL,
  `destino` varchar(100) NOT NULL,
  `fecha_partida` date NOT NULL,
  `hora_salida` time NOT NULL,
  `fecha_llegada` date DEFAULT NULL,
  `hora_llegada` time DEFAULT NULL,
  `placa` varchar(15) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'PROGRAMADO',
  PRIMARY KEY (`id_viaje`),
  KEY `fk_viaje_bus` (`placa`),
  CONSTRAINT `fk_viaje_bus` FOREIGN KEY (`placa`) REFERENCES `bus` (`placa`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET FOREIGN_KEY_CHECKS = 1;
SET UNIQUE_CHECKS = 1;
