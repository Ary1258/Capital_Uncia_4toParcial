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
) ENGINE=InnoDB AUTO_INCREMENT=111 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `asiento` VALUES (1,1,1,'Ventana izquierda','ABC-123'),(2,2,1,'Pasillo','ABC-123'),(3,3,1,'Ventana derecha','ABC-123'),(4,4,1,'Ventana izquierda','ABC-123'),(5,5,1,'Pasillo','ABC-123'),(6,6,1,'Ventana derecha','ABC-123'),(7,7,1,'Ventana izquierda','ABC-123'),(8,8,1,'Pasillo','ABC-123'),(9,9,1,'Ventana derecha','ABC-123'),(10,10,1,'Ventana izquierda','ABC-123'),(11,11,1,'Pasillo','ABC-123'),(12,12,1,'Ventana derecha','ABC-123'),(13,13,1,'Ventana izquierda','ABC-123'),(14,14,1,'Pasillo','ABC-123'),(15,15,1,'Ventana derecha','ABC-123'),(16,16,1,'Ventana izquierda','ABC-123'),(17,17,1,'Pasillo','ABC-123'),(18,18,1,'Ventana derecha','ABC-123'),(19,19,1,'Ventana izquierda','ABC-123'),(20,20,1,'Pasillo','ABC-123'),(21,21,2,'Ventana derecha','ABC-123'),(22,22,2,'Ventana izquierda','ABC-123'),(23,23,2,'Pasillo','ABC-123'),(24,24,2,'Ventana derecha','ABC-123'),(25,25,2,'Ventana izquierda','ABC-123'),(26,26,2,'Pasillo','ABC-123'),(27,27,2,'Ventana derecha','ABC-123'),(28,28,2,'Ventana izquierda','ABC-123'),(29,29,2,'Pasillo','ABC-123'),(30,30,2,'Ventana derecha','ABC-123'),(31,31,2,'Ventana izquierda','ABC-123'),(32,32,2,'Pasillo','ABC-123'),(33,33,2,'Ventana derecha','ABC-123'),(34,34,2,'Ventana izquierda','ABC-123'),(35,35,2,'Pasillo','ABC-123'),(36,36,2,'Ventana derecha','ABC-123'),(37,37,2,'Ventana izquierda','ABC-123'),(38,38,2,'Pasillo','ABC-123'),(39,39,2,'Ventana derecha','ABC-123'),(40,40,2,'Ventana izquierda','ABC-123'),(41,1,1,'Ventana izquierda','POT-456'),(42,2,1,'Pasillo','POT-456'),(43,3,1,'Ventana derecha','POT-456'),(44,4,1,'Ventana izquierda','POT-456'),(45,5,1,'Pasillo','POT-456'),(46,6,1,'Ventana derecha','POT-456'),(47,7,1,'Ventana izquierda','POT-456'),(48,8,1,'Pasillo','POT-456'),(49,9,1,'Ventana derecha','POT-456'),(50,10,1,'Ventana izquierda','POT-456'),(51,11,1,'Pasillo','POT-456'),(52,12,1,'Ventana derecha','POT-456'),(53,13,1,'Ventana izquierda','POT-456'),(54,14,1,'Pasillo','POT-456'),(55,15,1,'Ventana derecha','POT-456'),(56,16,1,'Ventana izquierda','POT-456'),(57,17,1,'Pasillo','POT-456'),(58,18,1,'Ventana derecha','POT-456'),(59,19,1,'Ventana izquierda','POT-456'),(60,20,1,'Pasillo','POT-456'),(61,21,2,'Ventana derecha','POT-456'),(62,22,2,'Ventana izquierda','POT-456'),(63,23,2,'Pasillo','POT-456'),(64,24,2,'Ventana derecha','POT-456'),(65,25,2,'Ventana izquierda','POT-456'),(66,26,2,'Pasillo','POT-456'),(67,27,2,'Ventana derecha','POT-456'),(68,28,2,'Ventana izquierda','POT-456'),(69,29,2,'Pasillo','POT-456'),(70,30,2,'Ventana derecha','POT-456'),(71,31,2,'Ventana izquierda','POT-456'),(72,32,2,'Pasillo','POT-456'),(73,33,2,'Ventana derecha','POT-456'),(74,34,2,'Ventana izquierda','POT-456'),(75,35,2,'Pasillo','POT-456'),(76,36,2,'Ventana derecha','POT-456'),(77,37,2,'Ventana izquierda','POT-456'),(78,38,2,'Pasillo','POT-456'),(79,39,2,'Ventana derecha','POT-456'),(80,40,2,'Ventana izquierda','POT-456'),(81,1,1,'Ventana izquierda','SUR-789'),(82,2,1,'Pasillo','SUR-789'),(83,3,1,'Ventana derecha','SUR-789'),(84,4,1,'Ventana izquierda','SUR-789'),(85,5,1,'Pasillo','SUR-789'),(86,6,1,'Ventana derecha','SUR-789'),(87,7,1,'Ventana izquierda','SUR-789'),(88,8,1,'Pasillo','SUR-789'),(89,9,1,'Ventana derecha','SUR-789'),(90,10,1,'Ventana izquierda','SUR-789'),(91,11,1,'Pasillo','SUR-789'),(92,12,1,'Ventana derecha','SUR-789'),(93,13,1,'Ventana izquierda','SUR-789'),(94,14,1,'Pasillo','SUR-789'),(95,15,1,'Ventana derecha','SUR-789'),(96,16,2,'Ventana izquierda','SUR-789'),(97,17,2,'Pasillo','SUR-789'),(98,18,2,'Ventana derecha','SUR-789'),(99,19,2,'Ventana izquierda','SUR-789'),(100,20,2,'Pasillo','SUR-789'),(101,21,2,'Ventana derecha','SUR-789'),(102,22,2,'Ventana izquierda','SUR-789'),(103,23,2,'Pasillo','SUR-789'),(104,24,2,'Ventana derecha','SUR-789'),(105,25,2,'Ventana izquierda','SUR-789'),(106,26,2,'Pasillo','SUR-789'),(107,27,2,'Ventana derecha','SUR-789'),(108,28,2,'Ventana izquierda','SUR-789'),(109,29,2,'Pasillo','SUR-789'),(110,30,2,'Ventana derecha','SUR-789');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `boleto` VALUES (1,'B-1001','2026-12-01 10:15:00',120.00,'PAGADO',1),(2,'B-1002','2026-12-01 11:40:00',60.00,'PAGADO',1),(3,'B-1003','2026-12-02 09:00:00',120.00,'PAGADO',3),(4,'B-1004','2026-11-30 18:20:00',45.00,'PAGADO',5),(5,'B-1005','2026-12-02 08:30:00',160.00,'RESERVADO',6);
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
INSERT INTO `bus` VALUES ('ABC-123','Juan Carlos Mamani','Ejecutivo',40,1),('POT-456','María Elena Quispe','Semi Cama',40,1),('SUR-789','Pedro Flores Condori','Doble Piso',30,1);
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `detalle_boleto` VALUES (1,1,'4521876',1,1,60.00),(2,1,'6745123',1,2,60.00),(3,2,'8912345',1,3,60.00),(4,3,'5678901',3,45,120.00),(5,4,'9123456',5,90,45.00),(6,5,'2345678',6,92,80.00),(7,5,'3456789',6,93,80.00);
DROP TABLE IF EXISTS `empresa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `empresa` (
  `id_empresa` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_empresa` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_empresa`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `empresa` VALUES (1,'Capital Uncia','71234567');
DROP TABLE IF EXISTS `oficina`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `oficina` (
  `id_oficina` int(11) NOT NULL AUTO_INCREMENT,
  `id_empresa` int(11) NOT NULL,
  `ciudad` varchar(100) NOT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_oficina`),
  KEY `fk_oficina_empresa` (`id_empresa`),
  CONSTRAINT `fk_oficina_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresa` (`id_empresa`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `oficina` VALUES (1,1,'Uncia','Terminal de buses, oficina 1','71234567'),(2,1,'Cochabamba','Terminal de buses, oficina 12','72345678'),(3,1,'Llallagua','Av. Universitaria, oficina 3','73456789'),(4,1,'Sucre','Terminal de buses, oficina 6','74567890'),(5,1,'Oruro','Terminal de buses, oficina 8','75678901');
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
INSERT INTO `pasajero` VALUES ('2345678','Pedro','Cruz Soto',45,'78901234','Masculino','Tarija'),('3456789','José','Flores Nina',52,'76789012','Masculino','Uyuni'),('4521876','Ana','Quispe Mamani',28,'71234567','Femenino','Potosí'),('5678901','Carlos','Mamani Rojas',41,'74567890','Masculino','Oruro'),('6745123','Luis','Condori Flores',34,'72345678','Masculino','Sucre'),('7891234','Rosa','Villca Cruz',30,'75678901','Femenino','Potosí'),('8912345','María','Choque Vilca',25,'73456789','Femenino','La Paz'),('9123456','Elena','Apaza Lima',19,'77890123','Femenino','Sucre');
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `viaje` VALUES (1,'Potosí','Sucre','2026-12-05','07:30:00','2026-12-05','12:00:00','ABC-123','PROGRAMADO'),(2,'Sucre','Potosí','2026-12-05','14:00:00','2026-12-05','18:30:00','ABC-123','PROGRAMADO'),(3,'Potosí','La Paz','2026-12-06','21:00:00','2026-12-07','06:00:00','POT-456','PROGRAMADO'),(4,'La Paz','Potosí','2026-12-07','20:00:00','2026-12-08','05:00:00','POT-456','PROGRAMADO'),(5,'Potosí','Oruro','2026-12-04','08:00:00','2026-12-04','12:30:00','SUR-789','FINALIZADO'),(6,'Uyuni','Potosí','2026-12-08','06:00:00','2026-12-08','12:00:00','SUR-789','PROGRAMADO');

SET FOREIGN_KEY_CHECKS = 1;
SET UNIQUE_CHECKS = 1;
