-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: localhost    Database: foro_parcial_pw2
-- ------------------------------------------------------
-- Server version	8.0.42

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

CREATE DATABASE IF NOT EXISTS `foro_parcial_pw2` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `foro_parcial_pw2`;

--
-- Table structure for table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(200) NOT NULL,
  `color_etiqueta` varchar(50) NOT NULL,
  PRIMARY KEY (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias`
--

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` VALUES (1,'Desarrollo','Todo sobre programación','azul'),(2,'Diseño','UI/UX y maquetación','amarillo'),(7,'Off-topic','Nada relacionado a la programación','rojo'),(8,'Front-end','Todo lo relacionado al Front','azul'),(11,'Bases de datos','Todo lo relacionado a bases de datos','amarillo'),(12,'Back-end','Todo sobre back-end','rojo');
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `respuestas`
--

DROP TABLE IF EXISTS `respuestas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `respuestas` (
  `id_respuesta` int NOT NULL AUTO_INCREMENT,
  `contenido` text NOT NULL,
  `id_tema` int NOT NULL,
  `id_usuario` int NOT NULL,
  `likes` int NOT NULL DEFAULT '0',
  `fecha_creacion` datetime NOT NULL,
  PRIMARY KEY (`id_respuesta`),
  KEY `fk_respuestas_temas` (`id_tema`),
  KEY `fk_respuestas_usuarios` (`id_usuario`),
  CONSTRAINT `fk_respuestas_temas` FOREIGN KEY (`id_tema`) REFERENCES `temas` (`id_tema`),
  CONSTRAINT `fk_respuestas_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `respuestas`
--

LOCK TABLES `respuestas` WRITE;
/*!40000 ALTER TABLE `respuestas` DISABLE KEYS */;
INSERT INTO `respuestas` VALUES (1,'Hola, este es un comentario de prueba',1,1,3,'2026-11-08 11:03:58'),(4,'Sigo probando comentarios',2,1,0,'2026-11-08 11:22:07'),(6,'Comentario de prueba',3,1,4,'2026-11-08 21:17:43'),(10,'aguante boca',5,1,3,'2026-11-13 21:53:50'),(12,'Por ahora es aceptable. Boca recupero identidad y garra. Falta lo mas importante. Se puede cerrar el año de la mejor manera ganando la copa argentina y la copa sudamericana.',8,1,0,'2026-11-14 00:03:16'),(13,'probando 123!!',11,2,0,'2026-12-12 11:51:28'),(14,'muy buen posteo!!',16,5,0,'2026-12-12 13:01:29'),(15,'Hola',17,5,0,'2026-12-15 01:40:41');
/*!40000 ALTER TABLE `respuestas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sugerencias`
--

DROP TABLE IF EXISTS `sugerencias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sugerencias` (
  `id_sugerencia` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `motivo` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_envio` datetime NOT NULL,
  PRIMARY KEY (`id_sugerencia`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sugerencias`
--

LOCK TABLES `sugerencias` WRITE;
/*!40000 ALTER TABLE `sugerencias` DISABLE KEYS */;
INSERT INTO `sugerencias` VALUES (1,'Santiago','Cugliari','cugliari@gmail.com','mejora_visual','No me gustan los colores de los topicos','2026-11-12 20:45:55'),(2,'Carlos','Gonzalez','CarlitosGonzalez@gmail.com','falta_temas','No puedo publicar sobre bitcoin','2026-11-12 20:59:33'),(4,'Jose','Chiesa','josechiesa@gmail.com','mejora_visual','No me gusta el color de los botones','2026-12-12 12:59:59'),(5,'Lionel','Messi','lionelmessi@gmail.com','desbaneo','Porfa desbaneame','2026-12-12 13:22:16');
/*!40000 ALTER TABLE `sugerencias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `temas`
--

DROP TABLE IF EXISTS `temas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temas` (
  `id_tema` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) NOT NULL,
  `contenido` text NOT NULL,
  `id_categoria` int NOT NULL,
  `id_usuario` int NOT NULL,
  `vistas` int NOT NULL DEFAULT '0',
  `likes` int NOT NULL DEFAULT '0',
  `fecha_creacion` datetime NOT NULL,
  PRIMARY KEY (`id_tema`),
  KEY `fk_temas_categorias` (`id_categoria`),
  KEY `fk_temas_usuarios` (`id_usuario`),
  CONSTRAINT `fk_temas_categorias` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`),
  CONSTRAINT `fk_temas_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `temas`
--

LOCK TABLES `temas` WRITE;
/*!40000 ALTER TABLE `temas` DISABLE KEYS */;
INSERT INTO `temas` VALUES (1,'¿Cómo estructurar un proyecto desde cero?','Tengo dudas sobre cómo armar las carpetas...',1,1,134,27,'2026-11-07 14:11:43'),(2,'Teoría del color aplicada a interfaces web','Les comparto esta guía que armé...',2,1,56,25,'2026-11-07 14:11:43'),(3,'Publicacion de prueba','Esto es una publicacion de prueba',1,1,25,6,'2026-11-08 21:17:16'),(5,'Publicacion parte 2819','Otra publicacion de prueba mas',1,1,45,26,'2026-11-09 17:44:31'),(8,'Campaña de Boca Juniors 2026','Que opinan de la campaña de Boca Juniors este 2026? Cumplió con las expectativas o dejo que desear?',7,1,3,0,'2026-11-14 00:02:36'),(9,'¿Qué opinan de ReactJS?','Quiero que me den su opinion sincera sobre ReactJS. Quiero empezar a usarla asi que dejen algunos tips para aprender el lenguaje',8,1,4,0,'2026-11-14 00:06:59'),(10,'Primer posteo con la logica de usuarios desarrollada','Estoy probando la logica de usuarios :)',1,1,6,0,'2026-12-04 19:09:39'),(11,'Probando la logica de usuarios','Estoy probando el nuevo desarrollo de la logica de usuarios',1,2,22,1,'2026-12-04 19:12:42'),(16,'Probando la nueva categoria','sajdhajdhsjdhajd',11,2,4,9,'2026-12-12 13:00:49'),(17,'¿Que opinan de mi mundial 2026?','Porfa dejen sus opiniones',7,5,1,0,'2026-12-15 01:37:37'),(18,'Mi primer tema','SIUUUUU',1,6,0,0,'2026-12-15 01:41:36');
/*!40000 ALTER TABLE `temas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `contraseña` varchar(300) NOT NULL,
  `rol` varchar(20) NOT NULL DEFAULT 'usuario',
  `esta_baneado` tinyint NOT NULL DEFAULT '0',
  `fecha_registro` datetime NOT NULL,
  PRIMARY KEY (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'admin_foro','adminforo@gmail.com','12345','usuario',1,'2026-11-07 14:10:07'),(2,'santi_cugliari','santicugliari@gmail.com','$2y$10$1V6pzPV2YJiLQUCm5nemj.ly5EhHzPCm4yYGQ/EnFOiAz/7dc7DCC','admin',0,'2026-12-04 18:24:30'),(4,'oscarperez23','oscarperez23@gmail.com','$2y$10$GoJ6I6LLFMOpuRHsv2MQGexjWnFlbZ1TmDKOFJHf/AQX/KgMCqIPu','usuario',1,'2026-12-07 18:44:44'),(5,'lio_messi10','lionelmessi@gmail.com','$2y$10$wkhHg1Iyte3pManOyS2ypeLh1/Py9a36VghKd870e8Q3b0iLhw9rG','usuario',0,'2026-12-12 12:24:47'),(6,'cristiano_ronaldo7','cristianoronaldo@gmail.com','$2y$10$8xnwr8yW4sANGRrU6TNHQudVuVYHpID86bE/iPtF23VxfwE3jIqQ.','usuario',0,'2026-12-12 14:44:15'),(7,'user_prueba','userprueba@gmail.com','$2y$10$Vr4wAvMyI5hN8uJMQ9SrweOjBljsTdDmp1Hw5X0KUiAw0ogl9CMi6','usuario',0,'2026-12-15 10:10:33');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-15 10:59:42
