-- ============================================================
-- Informa Igreja - Schema Completo do Banco de Dados
-- Versão: 1.0.0
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "-03:00";

CREATE DATABASE IF NOT EXISTS `informa_igreja` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `informa_igreja`;

-- ============================================================
-- TABELA: igrejas (Multi-tenant)
-- ============================================================
CREATE TABLE `igrejas` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(255) NOT NULL,
    `cnpj` VARCHAR(20) DEFAULT NULL,
    `email` VARCHAR(255) DEFAULT NULL,
    `telefone` VARCHAR(20) DEFAULT NULL,
    `whatsapp` VARCHAR(20) DEFAULT NULL,
    `endereco` VARCHAR(255) DEFAULT NULL,
    `cidade` VARCHAR(100) DEFAULT NULL,
    `estado` VARCHAR(2) DEFAULT NULL,
    `cep` VARCHAR(10) DEFAULT NULL,
    `logo` VARCHAR(255) DEFAULT NULL,
    `website` VARCHAR(255) DEFAULT NULL,
    `instagram` VARCHAR(255) DEFAULT NULL,
    `facebook` VARCHAR(255) DEFAULT NULL,
    `youtube` VARCHAR(255) DEFAULT NULL,
    `timezone` VARCHAR(50) DEFAULT 'America/Sao_Paulo',
    `idioma` VARCHAR(10) DEFAULT 'pt_BR',
    `status` ENUM('ativo', 'inativo') DEFAULT 'ativo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_igrejas_cnpj` (`cnpj`),
    KEY `idx_igrejas_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: grupos de permissão
-- ============================================================
CREATE TABLE `grupos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(100) NOT NULL,
    `descricao` TEXT DEFAULT NULL,
    `slug` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_grupos_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: permissões
-- ============================================================
CREATE TABLE `permissoes` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(100) NOT NULL,
    `descricao` TEXT DEFAULT NULL,
    `slug` VARCHAR(100) NOT NULL,
    `modulo` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_permissoes_slug` (`slug`),
    KEY `idx_permissoes_modulo` (`modulo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: relação grupo-permissão
-- ============================================================
CREATE TABLE `grupo_permissao` (
    `grupo_id` INT UNSIGNED NOT NULL,
    `permissao_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`grupo_id`, `permissao_id`),
    KEY `idx_gp_permissao` (`permissao_id`),
    CONSTRAINT `fk_gp_grupo` FOREIGN KEY (`grupo_id`) REFERENCES `grupos` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_gp_permissao` FOREIGN KEY (`permissao_id`) REFERENCES `permissoes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: usuarios
-- ============================================================
CREATE TABLE `usuarios` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED DEFAULT NULL,
    `nome` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `senha` VARCHAR(255) NOT NULL,
    `avatar` VARCHAR(255) DEFAULT NULL,
    `telefone` VARCHAR(20) DEFAULT NULL,
    `status` ENUM('ativo', 'inativo', 'pendente') DEFAULT 'ativo',
    `ultimo_acesso` TIMESTAMP NULL DEFAULT NULL,
    `token_recuperacao` VARCHAR(255) DEFAULT NULL,
    `token_expira` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_usuarios_email` (`email`),
    KEY `idx_usuarios_igreja` (`igreja_id`),
    KEY `idx_usuarios_status` (`status`),
    CONSTRAINT `fk_usuarios_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: relação usuario-grupo
-- ============================================================
CREATE TABLE `usuario_grupo` (
    `usuario_id` INT UNSIGNED NOT NULL,
    `grupo_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`usuario_id`, `grupo_id`),
    KEY `idx_ug_grupo` (`grupo_id`),
    CONSTRAINT `fk_ug_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ug_grupo` FOREIGN KEY (`grupo_id`) REFERENCES `grupos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: categorias
-- ============================================================
CREATE TABLE `categorias` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `nome` VARCHAR(100) NOT NULL,
    `descricao` TEXT DEFAULT NULL,
    `cor` VARCHAR(7) DEFAULT '#007bff',
    `icone` VARCHAR(50) DEFAULT 'fa-tag',
    `tipo` ENUM('aviso', 'evento', 'noticia') DEFAULT 'aviso',
    `ordem` INT DEFAULT 0,
    `status` ENUM('ativo', 'inativo') DEFAULT 'ativo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_categorias_igreja` (`igreja_id`),
    KEY `idx_categorias_tipo` (`tipo`),
    CONSTRAINT `fk_categorias_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: avisos
-- ============================================================
CREATE TABLE `avisos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `categoria_id` INT UNSIGNED DEFAULT NULL,
    `titulo` VARCHAR(255) NOT NULL,
    `descricao` TEXT DEFAULT NULL,
    `imagem` VARCHAR(255) DEFAULT NULL,
    `video` VARCHAR(255) DEFAULT NULL,
    `data_inicio` DATE DEFAULT NULL,
    `data_fim` DATE DEFAULT NULL,
    `prioridade` ENUM('baixa', 'normal', 'alta', 'urgente') DEFAULT 'normal',
    `status` ENUM('rascunho', 'publicado', 'arquivado') DEFAULT 'rascunho',
    `agendado` TINYINT(1) DEFAULT 0,
    `exibir_na_tv` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_avisos_igreja` (`igreja_id`),
    KEY `idx_avisos_categoria` (`categoria_id`),
    KEY `idx_avisos_status` (`status`),
    KEY `idx_avisos_prioridade` (`prioridade`),
    KEY `idx_avisos_datas` (`data_inicio`, `data_fim`),
    CONSTRAINT `fk_avisos_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_avisos_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: eventos
-- ============================================================
CREATE TABLE `eventos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `categoria_id` INT UNSIGNED DEFAULT NULL,
    `nome` VARCHAR(255) NOT NULL,
    `descricao` TEXT DEFAULT NULL,
    `data` DATE NOT NULL,
    `hora` TIME DEFAULT NULL,
    `local` VARCHAR(255) DEFAULT NULL,
    `imagem` VARCHAR(255) DEFAULT NULL,
    `responsavel` VARCHAR(255) DEFAULT NULL,
    `email_responsavel` VARCHAR(255) DEFAULT NULL,
    `telefone_responsavel` VARCHAR(20) DEFAULT NULL,
    `vagas` INT DEFAULT NULL,
    `inscricao_necessaria` TINYINT(1) DEFAULT 0,
    `valor` DECIMAL(10,2) DEFAULT 0.00,
    `qr_code` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('rascunho', 'publicado', 'cancelado', 'finalizado') DEFAULT 'rascunho',
    `destaque` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_eventos_igreja` (`igreja_id`),
    KEY `idx_eventos_categoria` (`categoria_id`),
    KEY `idx_eventos_data` (`data`),
    KEY `idx_eventos_status` (`status`),
    CONSTRAINT `fk_eventos_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_eventos_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: cultos
-- ============================================================
CREATE TABLE `cultos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `nome` VARCHAR(255) NOT NULL,
    `descricao` TEXT DEFAULT NULL,
    `dia_semana` TINYINT NOT NULL COMMENT '0=Dom, 1=Seg, 2=Ter, 3=Qua, 4=Qui, 5=Sex, 6=Sab',
    `hora_inicio` TIME NOT NULL,
    `hora_fim` TIME DEFAULT NULL,
    `local` VARCHAR(255) DEFAULT NULL,
    `responsavel` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('ativo', 'inativo') DEFAULT 'ativo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_cultos_igreja` (`igreja_id`),
    KEY `idx_cultos_dia` (`dia_semana`),
    CONSTRAINT `fk_cultos_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: versiculos
-- ============================================================
CREATE TABLE `versiculos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `livro` VARCHAR(100) NOT NULL,
    `capitulo` INT NOT NULL,
    `versiculo` INT NOT NULL,
    `texto` TEXT NOT NULL,
    `referencia` VARCHAR(200) NOT NULL,
    `categoria` VARCHAR(50) DEFAULT NULL,
    `status` ENUM('ativo', 'inativo') DEFAULT 'ativo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_versiculos_igreja` (`igreja_id`),
    KEY `idx_versiculos_livro` (`livro`),
    KEY `idx_versiculos_categoria` (`categoria`),
    CONSTRAINT `fk_versiculos_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: ministerios
-- ============================================================
CREATE TABLE `ministerios` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `nome` VARCHAR(255) NOT NULL,
    `descricao` TEXT DEFAULT NULL,
    `icone` VARCHAR(50) DEFAULT 'fa-users',
    `cor` VARCHAR(7) DEFAULT '#28a745',
    `lider` VARCHAR(255) DEFAULT NULL,
    `telefone_lider` VARCHAR(20) DEFAULT NULL,
    `email_lider` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('ativo', 'inativo') DEFAULT 'ativo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_ministerios_igreja` (`igreja_id`),
    CONSTRAINT `fk_ministerios_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: escalas
-- ============================================================
CREATE TABLE `escalas` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `ministerio_id` INT UNSIGNED NOT NULL,
    `culto_id` INT UNSIGNED DEFAULT NULL,
    `nome` VARCHAR(255) NOT NULL,
    `data` DATE NOT NULL,
    `hora` TIME DEFAULT NULL,
    `local` VARCHAR(255) DEFAULT NULL,
    `observacoes` TEXT DEFAULT NULL,
    `status` ENUM('rascunho', 'publicada', 'cancelada') DEFAULT 'rascunho',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_escalas_igreja` (`igreja_id`),
    KEY `idx_escalas_ministerio` (`ministerio_id`),
    KEY `idx_escalas_culto` (`culto_id`),
    KEY `idx_escalas_data` (`data`),
    CONSTRAINT `fk_escalas_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_escalas_ministerio` FOREIGN KEY (`ministerio_id`) REFERENCES `ministerios` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_escalas_culto` FOREIGN KEY (`culto_id`) REFERENCES `cultos` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: escala_membros
-- ============================================================
CREATE TABLE `escala_membros` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `escala_id` INT UNSIGNED NOT NULL,
    `usuario_id` INT UNSIGNED DEFAULT NULL,
    `nome` VARCHAR(255) DEFAULT NULL,
    `funcao` VARCHAR(100) DEFAULT NULL,
    `status` ENUM('confirmado', 'pendente', 'ausente') DEFAULT 'pendente',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_em_escala` (`escala_id`),
    KEY `idx_em_usuario` (`usuario_id`),
    CONSTRAINT `fk_em_escala` FOREIGN KEY (`escala_id`) REFERENCES `escalas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_em_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: categorias_midia
-- ============================================================
CREATE TABLE `categorias_midia` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `nome` VARCHAR(100) NOT NULL,
    `tipo` ENUM('imagem', 'video', 'documento') DEFAULT 'imagem',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_cm_igreja` (`igreja_id`),
    CONSTRAINT `fk_cm_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: midias
-- ============================================================
CREATE TABLE `midias` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `categoria_midia_id` INT UNSIGNED DEFAULT NULL,
    `nome` VARCHAR(255) NOT NULL,
    `arquivo` VARCHAR(255) NOT NULL,
    `tipo` ENUM('imagem', 'video', 'documento') NOT NULL,
    `mime_type` VARCHAR(100) DEFAULT NULL,
    `tamanho` INT UNSIGNED DEFAULT NULL,
    `largura` INT DEFAULT NULL,
    `altura` INT DEFAULT NULL,
    `duracao` INT DEFAULT NULL COMMENT 'Duração em segundos (vídeos)',
    `miniatura` VARCHAR(255) DEFAULT NULL,
    `descricao` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_midias_igreja` (`igreja_id`),
    KEY `idx_midias_categoria` (`categoria_midia_id`),
    KEY `idx_midias_tipo` (`tipo`),
    CONSTRAINT `fk_midias_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_midias_categoria` FOREIGN KEY (`categoria_midia_id`) REFERENCES `categorias_midia` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: temas
-- ============================================================
CREATE TABLE `temas` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `nome` VARCHAR(100) NOT NULL,
    `tipo` ENUM('claro', 'escuro') DEFAULT 'escuro',
    `cor_primaria` VARCHAR(7) DEFAULT '#007bff',
    `cor_secundaria` VARCHAR(7) DEFAULT '#6c757d',
    `cor_fundo` VARCHAR(7) DEFAULT '#ffffff',
    `cor_texto` VARCHAR(7) DEFAULT '#333333',
    `cor_menu` VARCHAR(7) DEFAULT '#343a40',
    `logo` VARCHAR(255) DEFAULT NULL,
    `wallpaper` VARCHAR(255) DEFAULT NULL,
    `fonte` VARCHAR(100) DEFAULT 'Roboto',
    `padrao` TINYINT(1) DEFAULT 0,
    `status` ENUM('ativo', 'inativo') DEFAULT 'ativo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_temas_igreja` (`igreja_id`),
    CONSTRAINT `fk_temas_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: wallpapers
-- ============================================================
CREATE TABLE `wallpapers` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `nome` VARCHAR(255) NOT NULL,
    `arquivo` VARCHAR(255) NOT NULL,
    `tipo` ENUM('imagem', 'video') DEFAULT 'imagem',
    `resolucao` VARCHAR(20) DEFAULT NULL,
    `status` ENUM('ativo', 'inativo') DEFAULT 'ativo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_wallpapers_igreja` (`igreja_id`),
    CONSTRAINT `fk_wallpapers_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: templates
-- ============================================================
CREATE TABLE `templates` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `nome` VARCHAR(255) NOT NULL,
    `descricao` TEXT DEFAULT NULL,
    `layout` JSON NOT NULL COMMENT 'Configuração JSON do layout',
    `thumbnail` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('ativo', 'inativo') DEFAULT 'ativo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_templates_igreja` (`igreja_id`),
    CONSTRAINT `fk_templates_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: playlists
-- ============================================================
CREATE TABLE `playlists` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `nome` VARCHAR(255) NOT NULL,
    `descricao` TEXT DEFAULT NULL,
    `tipo` ENUM('slides', 'midias', 'misto') DEFAULT 'slides',
    `loop` TINYINT(1) DEFAULT 1,
    `tempo_slide` INT DEFAULT 10 COMMENT 'Tempo padrão em segundos',
    `status` ENUM('ativo', 'inativo') DEFAULT 'ativo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_playlists_igreja` (`igreja_id`),
    CONSTRAINT `fk_playlists_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: slides
-- ============================================================
CREATE TABLE `slides` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `playlist_id` INT UNSIGNED DEFAULT NULL,
    `template_id` INT UNSIGNED DEFAULT NULL,
    `titulo` VARCHAR(255) DEFAULT NULL,
    `tipo` ENUM('imagem', 'video', 'texto', 'versiculo', 'data', 'hora', 'mixto') DEFAULT 'texto',
    `conteudo` TEXT DEFAULT NULL COMMENT 'Conteúdo HTML ou texto',
    `imagem` VARCHAR(255) DEFAULT NULL,
    `video` VARCHAR(255) DEFAULT NULL,
    `versiculo_id` INT UNSIGNED DEFAULT NULL,
    `logo` VARCHAR(255) DEFAULT NULL,
    `fundo` VARCHAR(255) DEFAULT NULL,
    `cor_fundo` VARCHAR(7) DEFAULT NULL,
    `cor_texto` VARCHAR(7) DEFAULT '#ffffff',
    `fonte_tamanho` INT DEFAULT 48,
    `animacao` VARCHAR(50) DEFAULT 'fadeIn',
    `transicao` VARCHAR(50) DEFAULT 'fade',
    `tempo_exibicao` INT DEFAULT 10 COMMENT 'Tempo em segundos',
    `ordem` INT DEFAULT 0,
    `ativo` TINYINT(1) DEFAULT 1,
    `data_inicio` DATE DEFAULT NULL,
    `data_fim` DATE DEFAULT NULL,
    `hora_inicio` TIME DEFAULT NULL,
    `hora_fim` TIME DEFAULT NULL,
    `dias_semana` VARCHAR(20) DEFAULT NULL COMMENT 'JSON array dos dias',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_slides_igreja` (`igreja_id`),
    KEY `idx_slides_playlist` (`playlist_id`),
    KEY `idx_slides_template` (`template_id`),
    KEY `idx_slides_ordem` (`ordem`),
    KEY `idx_slides_ativo` (`ativo`),
    CONSTRAINT `fk_slides_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_slides_playlist` FOREIGN KEY (`playlist_id`) REFERENCES `playlists` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_slides_template` FOREIGN KEY (`template_id`) REFERENCES `templates` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: playlist_midias
-- ============================================================
CREATE TABLE `playlist_midias` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `playlist_id` INT UNSIGNED NOT NULL,
    `midia_id` INT UNSIGNED NOT NULL,
    `slide_id` INT UNSIGNED DEFAULT NULL,
    `ordem` INT DEFAULT 0,
    `tempo_exibicao` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_pm_playlist` (`playlist_id`),
    KEY `idx_pm_midia` (`midia_id`),
    KEY `idx_pm_slide` (`slide_id`),
    CONSTRAINT `fk_pm_playlist` FOREIGN KEY (`playlist_id`) REFERENCES `playlists` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pm_midia` FOREIGN KEY (`midia_id`) REFERENCES `midias` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pm_slide` FOREIGN KEY (`slide_id`) REFERENCES `slides` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: noticias
-- ============================================================
CREATE TABLE `noticias` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `categoria_id` INT UNSIGNED DEFAULT NULL,
    `titulo` VARCHAR(255) NOT NULL,
    `resumo` TEXT DEFAULT NULL,
    `conteudo` LONGTEXT DEFAULT NULL,
    `imagem` VARCHAR(255) DEFAULT NULL,
    `autor` VARCHAR(255) DEFAULT NULL,
    `fonte` VARCHAR(255) DEFAULT NULL,
    `url_original` VARCHAR(500) DEFAULT NULL,
    `data_publicacao` DATE DEFAULT NULL,
    `status` ENUM('rascunho', 'publicado', 'arquivado') DEFAULT 'rascunho',
    `destaque` TINYINT(1) DEFAULT 0,
    `visualizacoes` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_noticias_igreja` (`igreja_id`),
    KEY `idx_noticias_categoria` (`categoria_id`),
    KEY `idx_noticias_status` (`status`),
    KEY `idx_noticias_data` (`data_publicacao`),
    CONSTRAINT `fk_noticias_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_noticias_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: anuncios
-- ============================================================
CREATE TABLE `anuncios` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `titulo` VARCHAR(255) NOT NULL,
    `descricao` TEXT DEFAULT NULL,
    `imagem` VARCHAR(255) DEFAULT NULL,
    `link` VARCHAR(500) DEFAULT NULL,
    `posicao` ENUM('banner', 'sidebar', 'popup', 'ticker') DEFAULT 'banner',
    `data_inicio` DATE DEFAULT NULL,
    `data_fim` DATE DEFAULT NULL,
    `status` ENUM('ativo', 'inativo') DEFAULT 'ativo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_anuncios_igreja` (`igreja_id`),
    KEY `idx_anuncios_posicao` (`posicao`),
    KEY `idx_anuncios_datas` (`data_inicio`, `data_fim`),
    CONSTRAINT `fk_anuncios_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: configuracoes
-- ============================================================
CREATE TABLE `configuracoes` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `chave` VARCHAR(100) NOT NULL,
    `valor` TEXT DEFAULT NULL,
    `tipo` ENUM('texto', 'numero', 'boolean', 'json', 'imagem') DEFAULT 'texto',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_config_igreja_chave` (`igreja_id`, `chave`),
    CONSTRAINT `fk_config_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: logs de auditoria
-- ============================================================
CREATE TABLE `logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `usuario_id` INT UNSIGNED DEFAULT NULL,
    `acao` VARCHAR(100) NOT NULL,
    `tabela` VARCHAR(100) DEFAULT NULL,
    `registro_id` INT UNSIGNED DEFAULT NULL,
    `detalhes` TEXT DEFAULT NULL,
    `ip` VARCHAR(45) DEFAULT NULL,
    `user_agent` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_logs_usuario` (`usuario_id`),
    KEY `idx_logs_acao` (`acao`),
    KEY `idx_logs_tabela` (`tabela`),
    KEY `idx_logs_data` (`created_at`),
    CONSTRAINT `fk_logs_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: telas (monitoramento de TVs)
-- ============================================================
CREATE TABLE `telas` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `igreja_id` INT UNSIGNED NOT NULL,
    `nome` VARCHAR(255) NOT NULL,
    `identificador` VARCHAR(100) NOT NULL COMMENT 'ID único da tela',
    `playlist_id` INT UNSIGNED DEFAULT NULL,
    `resolucao` VARCHAR(20) DEFAULT '1920x1080',
    `orientacao` ENUM('paisagem', 'retrato') DEFAULT 'paisagem',
    `status` ENUM('online', 'offline', 'manutencao') DEFAULT 'offline',
    `ultimo_acesso` TIMESTAMP NULL DEFAULT NULL,
    `ip` VARCHAR(45) DEFAULT NULL,
    `player_versao` VARCHAR(20) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_telas_identificador` (`identificador`),
    KEY `idx_telas_igreja` (`igreja_id`),
    KEY `idx_telas_playlist` (`playlist_id`),
    KEY `idx_telas_status` (`status`),
    CONSTRAINT `fk_telas_igreja` FOREIGN KEY (`igreja_id`) REFERENCES `igrejas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_telas_playlist` FOREIGN KEY (`playlist_id`) REFERENCES `playlists` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABELA: backup_logs
-- ============================================================
CREATE TABLE `backup_logs` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `arquivo` VARCHAR(255) NOT NULL,
    `tamanho` INT UNSIGNED DEFAULT NULL,
    `status` ENUM('sucesso', 'erro') DEFAULT 'sucesso',
    `observacoes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_backup_data` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
