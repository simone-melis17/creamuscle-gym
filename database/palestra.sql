-- Database per il sito Creamuscle Gym
-- Eseguire in phpMyAdmin o da riga di comando MySQL

CREATE DATABASE IF NOT EXISTS palestra
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE palestra;

CREATE TABLE IF NOT EXISTS utenti (
  id INT AUTO_INCREMENT PRIMARY KEY,
  Nome VARCHAR(100) NOT NULL,
  Cognome VARCHAR(100) NOT NULL,
  Gmail VARCHAR(255) NOT NULL UNIQUE,
  Password VARCHAR(255) NOT NULL,
  Eta INT DEFAULT NULL,
  Telefono VARCHAR(30) DEFAULT NULL,
  Conferma_pass VARCHAR(255) DEFAULT NULL,
  token VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
