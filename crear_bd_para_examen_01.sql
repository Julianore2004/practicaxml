CREATE DATABASE IF NOT EXISTS para_examen_01 CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE para_examen_01;

-- TABLA PROGRAMAS DE ESTUDIO
CREATE TABLE IF NOT EXISTS programa_estudios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(10) NOT NULL,
  tipo VARCHAR(20) NOT NULL,
  nombre VARCHAR(200) NOT NULL
);

-- TABLA PLANES DE ESTUDIO
CREATE TABLE IF NOT EXISTS planes_estudio (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_programa INT NOT NULL,
  nombre VARCHAR(20) NOT NULL,
  resolucion VARCHAR(100) NOT NULL,
  fecha_registro DATETIME NOT NULL,
  perfil_egresado TEXT NOT NULL,
  FOREIGN KEY (id_programa) REFERENCES programa_estudios(id)
);

-- TABLA MODULO FORMATIVO
CREATE TABLE IF NOT EXISTS modulo_formativo (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_plan INT NOT NULL,
  nombre VARCHAR(500) NOT NULL,
  nro_modulo INT NOT NULL,
  FOREIGN KEY (id_plan) REFERENCES planes_estudio(id)
);

-- TABLA PERIODOS
CREATE TABLE IF NOT EXISTS periodos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_modulo INT NOT NULL,
  nombre VARCHAR(10) NOT NULL,
  FOREIGN KEY (id_modulo) REFERENCES modulo_formativo(id)
);

-- TABLA UNIDADES DIDACTICAS
CREATE TABLE IF NOT EXISTS unidades_didacticas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_periodo INT NOT NULL,
  nombre VARCHAR(200) NOT NULL,
  creditos_teorico INT NOT NULL,
  creditos_practico INT NOT NULL,
  tipo VARCHAR(50) NOT NULL,
  horas_semanales INT NOT NULL,
  horas_semestrales INT NOT NULL,
  FOREIGN KEY (id_periodo) REFERENCES periodos(id)
);
