-- Create Database


CREATE DATABASE IF NOT EXISTS farmacia_db;
USE farmacia_db;

-- Users Table
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('super_admin', 'admin', 'atendente') DEFAULT 'atendente',
    telefone VARCHAR(20),
    status ENUM('ativo', 'inativo') DEFAULT 'ativo',
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categorias Table
CREATE TABLE categorias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(50) NOT NULL,
    descricao TEXT,
    status ENUM('ativo', 'inativo') DEFAULT 'ativo'
);

-- Medicamentos Table
CREATE TABLE medicamentos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    categoria_id INT,
    codigo_barras VARCHAR(50) UNIQUE,
    principio_ativo VARCHAR(100),
    fabricante VARCHAR(100),
    dosagem VARCHAR(50),
    unidade VARCHAR(20),
    preco_compra DECIMAL(10,2),
    preco_venda DECIMAL(10,2),
    quantidade INT DEFAULT 0,
    quantidade_minima INT DEFAULT 10,
    lote VARCHAR(50),
    validade DATE,
    receita_obrigatoria BOOLEAN DEFAULT FALSE,
    status ENUM('ativo', 'inativo') DEFAULT 'ativo',
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
);

-- Clientes Table
CREATE TABLE clientes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) UNIQUE,
    rg VARCHAR(20),
    data_nascimento DATE,
    telefone VARCHAR(20),
    celular VARCHAR(20),
    email VARCHAR(100),
    cep VARCHAR(10),
    endereco VARCHAR(150),
    numero VARCHAR(10),
    complemento VARCHAR(50),
    bairro VARCHAR(50),
    cidade VARCHAR(50),
    estado CHAR(2),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Fornecedores Table
CREATE TABLE fornecedores (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    cnpj VARCHAR(18) UNIQUE,
    ie VARCHAR(20),
    telefone VARCHAR(20),
    celular VARCHAR(20),
    email VARCHAR(100),
    contato_nome VARCHAR(100),
    cep VARCHAR(10),
    endereco VARCHAR(150),
    numero VARCHAR(10),
    complemento VARCHAR(50),
    bairro VARCHAR(50),
    cidade VARCHAR(50),
    estado CHAR(2),
    status ENUM('ativo', 'inativo') DEFAULT 'ativo'
);

-- Vendas Table
CREATE TABLE vendas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero_venda VARCHAR(20) UNIQUE,
    cliente_id INT,
    usuario_id INT,
    data_venda TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    subtotal DECIMAL(10,2),
    desconto DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2),
    forma_pagamento ENUM('dinheiro', 'cartao_credito', 'cartao_debito', 'pix', 'boleto', 'convenio'),
    status ENUM('pendente', 'concluida', 'cancelada') DEFAULT 'concluida',
    observacoes TEXT,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Vendas Items Table
CREATE TABLE venda_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    venda_id INT,
    medicamento_id INT,
    quantidade INT,
    preco_unitario DECIMAL(10,2),
    subtotal DECIMAL(10,2),
    FOREIGN KEY (venda_id) REFERENCES vendas(id) ON DELETE CASCADE,
    FOREIGN KEY (medicamento_id) REFERENCES medicamentos(id)
);

-- Estoque Movements Table
CREATE TABLE estoque_movimentos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    medicamento_id INT,
    tipo ENUM('entrada', 'saida'),
    quantidade INT,
    motivo VARCHAR(100),
    usuario_id INT,
    data_movimento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medicamento_id) REFERENCES medicamentos(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Insert Default Super Admin
INSERT INTO usuarios (nome, email, senha, perfil, telefone, status) VALUES 
('Super Admin', 'superadmin@farmacia.com', '$2y$10$Ul1jNCQWIWiYg7700CC8Eu4r7eQbRbxwcdHzKi7ZtyJcDIt4gexQm', 'super_admin', '(11) 99999-9999', 'ativo');

-- Insert Demo Categories
INSERT INTO categorias (nome, descricao) VALUES
('Analgésicos', 'Medicamentos para alívio da dor'),
('Antibióticos', 'Medicamentos para infecções bacterianas'),
('Anti-inflamatórios', 'Medicamentos para inflamações'),
('Vitaminas', 'Suplementos vitamínicos'),
('Antitérmicos', 'Medicamentos para febre');

-- Insert Demo Medicamentos
INSERT INTO medicamentos (nome, categoria_id, codigo_barras, principio_ativo, fabricante, dosagem, preco_compra, preco_venda, quantidade, quantidade_minima) VALUES
('Paracetamol 500mg', 1, '789123456001', 'Paracetamol', 'EMS', '500mg', 5.00, 12.90, 100, 20),
('Ibuprofeno 400mg', 3, '789123456002', 'Ibuprofeno', 'Neo Química', '400mg', 8.00, 18.90, 80, 15),
('Amoxicilina 500mg', 2, '789123456003', 'Amoxicilina', 'Germed', '500mg', 15.00, 32.90, 50, 10),
('Vitamina C 1g', 4, '789123456004', 'Ácido Ascórbico', 'Cimed', '1g', 10.00, 24.90, 120, 30),
('Dipirona 500mg', 1, '789123456005', 'Dipirona Sódica', 'Sanofi', '500mg', 4.00, 9.90, 200, 40);

-- Insert Demo Clients
INSERT INTO clientes (nome, cpf, telefone, email, cidade, estado) VALUES
('João Silva', '123.456.789-00', '(11) 91234-5678', 'joao@email.com', 'São Paulo', 'SP'),
('Maria Santos', '987.654.321-00', '(11) 99876-5432', 'maria@email.com', 'São Paulo', 'SP');

-- Insert Demo Suppliers
INSERT INTO fornecedores (nome, cnpj, telefone, email, cidade, estado, status) VALUES
('Distribuidora Pharma LTDA', '12.345.678/0001-90', '(11) 3456-7890', 'contato@pharma.com', 'São Paulo', 'SP', 'ativo'),
('Medicamentos Brasil', '98.765.432/0001-10', '(11) 9876-5432', 'vendas@medbrasil.com', 'Rio de Janeiro', 'RJ', 'ativo');