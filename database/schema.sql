-- database/schema.sql
-- MySQL 8+ script for 'cupons' database
CREATE DATABASE IF NOT EXISTS cupons CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cupons;

-- Tables
CREATE TABLE categoria (
  id_categoria INT AUTO_INCREMENT PRIMARY KEY,
  nom_categoria VARCHAR(25) NOT NULL
);

CREATE TABLE associado (
  cpf_associado VARCHAR(11) PRIMARY KEY,
  nom_associado VARCHAR(40) NOT NULL,
  dtn_associado DATE,
  end_associado VARCHAR(40),
  bai_associado VARCHAR(30),
  cep_associado VARCHAR(8),
  cid_associado VARCHAR(40),
  uf_associado CHAR(2),
  cel_associado VARCHAR(15),
  email_associado VARCHAR(50) UNIQUE,
  sen_associado VARCHAR(255) NOT NULL
);

CREATE TABLE comercio (
  cnpj_comercio VARCHAR(14) PRIMARY KEY,
  id_categoria INT NOT NULL,
  raz_social_comercio VARCHAR(50) NOT NULL,
  nom_fantasia_comercio VARCHAR(30) NOT NULL,
  end_comercio VARCHAR(40),
  bai_comercio VARCHAR(30),
  cep_comercio VARCHAR(8),
  cid_comercio VARCHAR(40),
  uf_comercio CHAR(2),
  con_comercio VARCHAR(15),
  email_comercio VARCHAR(50) UNIQUE,
  sen_comercio VARCHAR(255) NOT NULL,
  CONSTRAINT fk_comercio_categoria FOREIGN KEY (id_categoria) REFERENCES categoria(id_categoria)
);

CREATE TABLE cupom (
  num_cupom CHAR(12) PRIMARY KEY,
  tit_cupom VARCHAR(50) NOT NULL,
  cnpj_comercio VARCHAR(14) NOT NULL,
  dta_emissao_cupom DATE NOT NULL,
  dta_inicio_cupom DATE NOT NULL,
  dta_termino_cupom DATE NOT NULL,
  per_desc_cupom DECIMAL(5,2) NOT NULL CHECK (per_desc_cupom >= 0 AND per_desc_cupom <= 100),
  CONSTRAINT fk_cupom_comercio FOREIGN KEY (cnpj_comercio) REFERENCES comercio(cnpj_comercio)
);

CREATE TABLE cupom_associado (
  id_cupom_associado INT AUTO_INCREMENT PRIMARY KEY,
  num_cupom CHAR(12) NOT NULL,
  cpf_associado VARCHAR(11) NOT NULL,
  dta_cupom_associado DATE NOT NULL,
  dta_uso_cupom_associado DATE NULL,
  CONSTRAINT fk_ca_cupom FOREIGN KEY (num_cupom) REFERENCES cupom(num_cupom),
  CONSTRAINT fk_ca_associado FOREIGN KEY (cpf_associado) REFERENCES associado(cpf_associado),
  CONSTRAINT uq_reserva UNIQUE (num_cupom) -- garante 1 cupom -> 1 associado
);

-- Basic categories seed
INSERT INTO categoria (nom_categoria) VALUES 
 ('Alimentação'),('Saúde'),('Educação'),('Vestuário'),('Serviços'),('Outros');
