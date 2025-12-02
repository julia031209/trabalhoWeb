CREATE DATABASE  IF NOT EXISTS bd_hanahaki /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci*/ /*!80016 DEFAULT ENCRYPTION='N'*/;
USE bd_hanahaki;
-- MySQL dump 10.13  Distrib 8.0.43, for Win64 (x86_64)
--
-- Host: localhost    Database: bd_hanahaki
-- ------------------------------------------------------
-- Server version    8.0.43

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT*/;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS*/;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION*/;
/*!SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0*/;
/*!50503 SET NAMES utf8*/;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE*/;

DROP TABLE IF EXISTS categorias;
/*!40101 SET @saved_cs_client     = @@character_set_client*/;
/*!50503 SET character_set_client = utf8mb4*/;
CREATE TABLE categorias (
  id_categoria int NOT NULL AUTO_INCREMENT,
  categoria varchar(50) NOT NULL,
  PRIMARY KEY (id_categoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client*/;

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` VALUES (1,'Arranjos'),(3,'Flores soltas');
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;

DROP TABLE IF EXISTS `tbproduto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbproduto` (
  `id_produto` int NOT NULL AUTO_INCREMENT,
  `nome_produto` varchar(50) NOT NULL,
  `descricao_produto` text,
  `valor_produto` float NOT NULL,
  `categoria_id` int DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_produto`),
  KEY `fk_categoria` (`categoria_id`),
  CONSTRAINT `fk_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;


LOCK TABLES tbproduto WRITE;
/*!40000 ALTER TABLE tbproduto DISABLE KEYS*/;
/*!40000 ALTER TABLE tbproduto ENABLE KEYS*/;
UNLOCK TABLES;

--
-- Table structure for table tbusuario
--

DROP TABLE IF EXISTS tbusuario;
/*!40101 SET @saved_cs_client     = @@character_set_client*/;
/*!50503 SET character_set_client = utf8mb4*/;
CREATE TABLE tbusuario (
  id_usuario int NOT NULL AUTO_INCREMENT,
  email_usuario varchar(255) NOT NULL,
  senha_usuario varchar(255) NOT NULL,
  perfil varchar(20),
  PRIMARY KEY (id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS*/;~

