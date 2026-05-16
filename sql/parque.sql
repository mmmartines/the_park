CREATE database dbParque;
USE dbParque ;

CREATE  TABLE tbIngresso(
  id_ingresso INT NOT NULL AUTO_INCREMENT ,
  tipo_ingresso VARCHAR(45) NOT NULL ,
  valor_ingresso FLOAT NOT NULL ,
  ativa_ingresso TINYINT(1) NULL ,
  PRIMARY KEY (id_ingresso) ,
  UNIQUE INDEX tipo_ingresso_UNIQUE (tipo_ingresso ASC) 
);

CREATE  TABLE tbBrinquedo (
  id_brinquedo INT NOT NULL AUTO_INCREMENT ,
  nome_brinquedo VARCHAR(45) NOT NULL ,
  imagem_brinquedo VARCHAR(45) NULL ,
  sessao_brinquedo INT NOT NULL ,
  capacidade_brinquedo INT NOT NULL ,
  ativa_brinquedo TINYINT(1) NULL ,
  tbIngresso_id_ingresso INT NOT NULL ,
  PRIMARY KEY (id_brinquedo, tbIngresso_id_ingresso) ,
  INDEX fk_tbBrinquedo_tbIngresso_idx (tbIngresso_id_ingresso ASC) ,
  UNIQUE INDEX nome_brinquedo_UNIQUE (nome_brinquedo ASC) ,
  UNIQUE INDEX imagem_brinquedo_UNIQUE (imagem_brinquedo ASC) ,
  CONSTRAINT fk_tbBrinquedo_tbIngresso
    FOREIGN KEY (tbIngresso_id_ingresso)
    REFERENCES tbIngresso (id_ingresso)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION
);

CREATE  TABLE tbPacote(
  id_pacote INT NOT NULL AUTO_INCREMENT ,
  nome_pacote VARCHAR(45) NOT NULL ,
  quantidade_ingresso INT NOT NULL ,
  valor_pacote FLOAT NOT NULL ,
  ativa_pacote TINYINT(1) NULL ,
  tbIngresso_id_ingresso INT NOT NULL ,
  PRIMARY KEY (id_pacote, tbIngresso_id_ingresso),
  INDEX fk_tbPacote_tbIngresso1_idx (tbIngresso_id_ingresso ASC),
  UNIQUE INDEX nome_pacote_UNIQUE (nome_pacote ASC),
  CONSTRAINT fk_tbPacote_tbIngresso1
    FOREIGN KEY (tbIngresso_id_ingresso)
    REFERENCES tbIngresso (id_ingresso)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION
);

CREATE  TABLE tbCliente (
  id_cliente INT NOT NULL AUTO_INCREMENT ,
  nome_cliente VARCHAR(45) NOT NULL ,
  data_nasc_cliente DATE NOT NULL ,
  rg_cliente VARCHAR(20) NOT NULL ,
  cpf_cliente VARCHAR(20) NOT NULL ,
  telefone_cliente VARCHAR(20) NOT NULL ,
  email_cliente VARCHAR(45) NOT NULL ,
  senha_cliente VARCHAR(45) NOT NULL ,
  ativa_cliente TINYINT(1) NULL ,
  PRIMARY KEY (id_cliente) ,
  UNIQUE INDEX rg_cliente_UNIQUE (rg_cliente ASC) ,
  UNIQUE INDEX cpf_cliente_UNIQUE (cpf_cliente ASC) ,
  UNIQUE INDEX telefone_cliente_UNIQUE (telefone_cliente ASC) ,
  UNIQUE INDEX email_cliente_UNIQUE (email_cliente ASC) 
);

INSERT INTO tbCliente (id_cliente, nome_cliente, data_nasc_cliente, rg_cliente, cpf_cliente, telefone_cliente, email_cliente, senha_cliente, ativa_cliente) VALUES (null, 'usuario', '1983/01/31', '12.321.232-5', '03.212.432-29', '(45)35212012', 'usuario@hotmail.com', 'usuario123', 1);

CREATE  TABLE tbVenda(
  id_venda INT NOT NULL AUTO_INCREMENT ,
  data_venda DATE NOT NULL ,
  valor_venda FLOAT NOT NULL ,
  tbCliente_id_cliente INT NOT NULL ,
  PRIMARY KEY (id_venda, tbCliente_id_cliente) ,
  INDEX fk_tbVenda_tbCliente1_idx (tbCliente_id_cliente ASC),
  CONSTRAINT fk_tbVenda_tbCliente1
    FOREIGN KEY (tbCliente_id_cliente)
    REFERENCES tbCliente (id_cliente)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION
);

CREATE  TABLE tbAdministrador (
  id_adm INT NOT NULL AUTO_INCREMENT ,
  nome_adm VARCHAR(45) NOT NULL ,
  data_nasc_adm DATE NOT NULL ,
  rg_adm VARCHAR(20) NOT NULL ,
  cpf_adm VARCHAR(20) NOT NULL ,
  telefone_adm VARCHAR(20) NOT NULL ,
  email_adm VARCHAR(45) NOT NULL ,
  senha_adm VARCHAR(45) NOT NULL ,
  ativa_adm TINYINT(1) NULL ,
  PRIMARY KEY (id_adm) ,
  UNIQUE INDEX rg_adm_UNIQUE (rg_adm ASC) ,
  UNIQUE INDEX cpf_adm_UNIQUE (cpf_adm ASC) ,
  UNIQUE INDEX telefone_adm_UNIQUE (telefone_adm ASC) ,
  UNIQUE INDEX email_adm_UNIQUE (email_adm ASC) 
);

INSERT INTO tbAdministrador (id_adm, nome_adm, data_nasc_adm, rg_adm, cpf_adm, telefone_adm, email_adm, senha_adm, ativa_adm) VALUES (null, 'admin', '1984/01/31', '12.321.232-4', '03.212.432-23', '(45)30212012', 'admin@gmail.com', 'admin123', 1);

CREATE  TABLE tbCambio (
  data_cambio Date NOT NULL ,
  valor_dolar FLOAT NOT NULL ,
  valor_peso FLOAT NOT NULL ,
  valor_euro FLOAT NOT NULL ,
  PRIMARY KEY (data_cambio) 
);

CREATE  TABLE tbVendaIngresso (
  tbIngresso_id_ingresso INT NOT NULL ,
  tbVenda_id_venda INT NOT NULL ,
  quantidade_ing INT NOT NULL ,
  PRIMARY KEY (tbVenda_id_venda, tbIngresso_id_ingresso),
  INDEX fk_tbIngressoVenda_tbVenda1_idx (tbVenda_id_venda ASC) ,
  INDEX fk_tbIngressoVenda_tbIngresso1_idx (tbIngresso_id_ingresso ASC) ,
  CONSTRAINT fk_tbIngressoVenda_tbIngresso1
    FOREIGN KEY (tbIngresso_id_ingresso)
    REFERENCES tbIngresso (id_ingresso)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT fk_tbIngressoVenda_tbVenda1
    FOREIGN KEY (tbVenda_id_venda)
    REFERENCES tbVenda (id_venda)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION
);

CREATE  TABLE tbVendaPacote (
  tbVenda_id_venda INT NOT NULL ,
  tbPacote_id_pacote INT NOT NULL ,
  quantidade_pac INT NOT NULL ,
  PRIMARY KEY (tbVenda_id_venda, tbPacote_id_pacote) ,
  INDEX fk_tbVendaPacote_tbPacote1_idx (tbPacote_id_pacote ASC) ,
  INDEX fk_tbVendaPacote_tbVenda1_idx (tbVenda_id_venda ASC) ,
  CONSTRAINT fk_tbVendaPacote_tbVenda1
    FOREIGN KEY (tbVenda_id_venda )
    REFERENCES tbVenda (id_venda )
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT fk_tbVendaPacote_tbPacote1
    FOREIGN KEY (tbPacote_id_pacote)
    REFERENCES tbPacote (id_pacote)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION
);

SHOW TABLES;
