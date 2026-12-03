
CREATE DATABASE IF NOT EXISTS habitquest
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE habitquest;


CREATE TABLE usuarios (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome        VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL,
  senha_hash  VARCHAR(255) NOT NULL,
  perfil      ENUM('admin','usuario') NOT NULL DEFAULT 'usuario',
  xp          INT UNSIGNED NOT NULL DEFAULT 0,
  moedas      INT UNSIGNED NOT NULL DEFAULT 0,
  criado_em   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB;


CREATE TABLE habitos (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id       INT UNSIGNED NOT NULL,
  nome             VARCHAR(100) NOT NULL,
  dias_semana      VARCHAR(13) NOT NULL,
  streak_atual     INT UNSIGNED NOT NULL DEFAULT 0,
  ultima_conclusao DATE NULL,
  criado_em        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_habitos_usuario (usuario_id),
  CONSTRAINT fk_habitos_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE conclusoes (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  habito_id  INT UNSIGNED NOT NULL,
  data       DATE NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_conclusao_dia (habito_id, data),
  CONSTRAINT fk_conclusoes_habito FOREIGN KEY (habito_id)
    REFERENCES habitos (id) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE recompensas (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id   INT UNSIGNED NOT NULL,
  nome         VARCHAR(100) NOT NULL,
  custo_moedas INT UNSIGNED NOT NULL,
  criado_em    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_recompensas_usuario (usuario_id),
  CONSTRAINT fk_recompensas_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE medalhas (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome              VARCHAR(100) NOT NULL,
  descricao         VARCHAR(200) NOT NULL,
  streak_necessario INT UNSIGNED NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB;


CREATE TABLE usuario_medalhas (
  usuario_id     INT UNSIGNED NOT NULL,
  medalha_id     INT UNSIGNED NOT NULL,
  habito_id      INT UNSIGNED NULL,
  conquistada_em DATE NOT NULL,
  PRIMARY KEY (usuario_id, medalha_id),
  CONSTRAINT fk_um_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios (id) ON DELETE CASCADE,
  CONSTRAINT fk_um_medalha FOREIGN KEY (medalha_id)
    REFERENCES medalhas (id) ON DELETE CASCADE,
  CONSTRAINT fk_um_habito FOREIGN KEY (habito_id)
    REFERENCES habitos (id) ON DELETE SET NULL
) ENGINE=InnoDB;


INSERT INTO medalhas (nome, descricao, streak_necessario)
VALUES ('Uma Semana Firme!', 'Mantenha um hábito por 7 dias seguidos.', 7);

-- O primeiro admin: /setup/primeiro_admin.php


