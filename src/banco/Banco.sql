-- MySQL dump 10.13  Distrib 8.0.40, for Win64 (x86_64)
--
-- Host: localhost    Database: agendsaude
-- ------------------------------------------------------
-- Server version	8.3.0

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

--
-- Table structure for table `comentarios`
--

DROP TABLE IF EXISTS `comentarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comentarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `mensagem` text NOT NULL,
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comentarios`
--

LOCK TABLES `comentarios` WRITE;
/*!40000 ALTER TABLE `comentarios` DISABLE KEYS */;
INSERT INTO `comentarios` VALUES (4,'Maria Vitoria: Muito bom o atendimento! O agendamento foi rápido e bem organizado.','2026-05-22 11:42:00'),(5,'Jose Arthur: Excelente iniciativa para ajudar a comunidade. Fui muito bem atendido.','2026-05-22 11:42:11'),(6,'Victor: Parabéns pela organização! O sistema de agendamento facilitou bastante.','2026-05-22 11:42:21'),(10,'Cleviton: Muito bom ver iniciativas que ajudam a comunidade de forma gratuita. Excelente Projeto. PARABENS com letras maiúsculas!','2026-05-22 11:44:46'),(8,'Felipe: Gostei bastante do atendimento, mas poderia ter mais horários disponíveis.','2026-05-22 11:42:50'),(9,'Andre: Participar desse projeto foi uma oportunidade incrível de aprendizado.','2026-05-22 11:43:09'),(11,'Ana: Site incrivel','2026-05-26 11:22:11');
/*!40000 ALTER TABLE `comentarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `participantes`
--

DROP TABLE IF EXISTS `participantes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `participantes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `identidade` varchar(30) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `data_agendamento` date NOT NULL,
  `servico` varchar(100) NOT NULL,
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `participantes`
--

LOCK TABLES `participantes` WRITE;
/*!40000 ALTER TABLE `participantes` DISABLE KEYS */;
/*!40000 ALTER TABLE `participantes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `voluntarios`
--

DROP TABLE IF EXISTS `voluntarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `voluntarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `foto` varchar(255) DEFAULT NULL,
  `nome` varchar(100) NOT NULL,
  `identidade` varchar(30) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `data_nascimento` date NOT NULL,
  `especialidade` varchar(100) NOT NULL,
  `conselho` varchar(100) DEFAULT NULL,
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `senha` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `voluntarios`
--

LOCK TABLES `voluntarios` WRITE;
/*!40000 ALTER TABLE `voluntarios` DISABLE KEYS */;
INSERT INTO `voluntarios` VALUES (10,'../uploads/1779884215_cartoon-pictures-jexj8mrkgxyvzrcw.jpg','Matine','rg-332322','70755822622','oi@senaceduminas.edu','31982063331','2009-05-31','Enfermeiro(a)','0000000000000001','2026-05-26 14:29:55','$2y$10$VQfV88GAOU1EJCAKUOhh3.vDAOPeMvF89.mQj9oDd6hxejsMkvZly'),(12,'../img/voluntarios/1779884453_pngwing.com (1).png','victor angelo Fernander Rodrigues Ayres','rg-332322','70755822622','Victor@gmail.com','31982063331','2009-05-31','Enfermeiro(a)','0000000000000001','2026-05-27 12:20:53','$2y$10$l/W6pwOK/jcRP7DqtigGUOqE6/q6Po8ff9VLEA2S0H9FXCe5gnLSa'),(13,'../img/voluntarios/1779884550_pngwing.com.png','victor angelo Fernander Rodrigues Ayres','rg-332322','70755822622','Victor@gmail.com','31982063331','2009-05-31','Agente de Saúde','9934827385','2026-05-27 12:22:30','$2y$10$l/W6pwOK/jcRP7DqtigGUOqE6/q6Po8ff9VLEA2S0H9FXCe5gnLSa'),(14,'../img/voluntarios/1779884593_Design sem nome.png','victor angelo Fernander Rodrigues Ayres','rg-332322','70755822622','oi@senaceduminas.edu','31982063331','2009-05-31','Enfermeiro(a)','0000000000000001','2026-05-27 12:23:13','$2y$10$VQfV88GAOU1EJCAKUOhh3.vDAOPeMvF89.mQj9oDd6hxejsMkvZly'),(15,'img/voluntarios/1779884828_Gogeta.jpg','victor angelo Fernander Rodrigues Ayres','rg-332322','70755822622','Coisa@gmail.com','31982063331','2009-05-31','Enfermeiro(a)','0000000000000001','2026-05-27 12:23:44','$2y$10$mgBBelfGCyVUDVb6dJ.3F.Pmz0s/Y7EA7gJgowcA9tmfeJ0w4qLUS');
/*!40000 ALTER TABLE `voluntarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-27  9:58:43
