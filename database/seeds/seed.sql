-- ============================================================
-- Informa Igreja - Dados Iniciais (Seeds)
-- ============================================================

USE `informa_igreja`;

-- ============================================================
-- Igreja padrão
-- ============================================================
INSERT INTO `igrejas` (`nome`, `email`, `telefone`, `endereco`, `cidade`, `estado`, `timezone`, `idioma`, `status`) VALUES
('Igreja Modelo', 'contato@igrejamodelo.com.br', '(11) 99999-9999', 'Rua Principal, 123', 'São Paulo', 'SP', 'America/Sao_Paulo', 'pt_BR', 'ativo');

-- ============================================================
-- Grupos de permissão
-- ============================================================
INSERT INTO `grupos` (`nome`, `descricao`, `slug`) VALUES
('Administrador', 'Acesso total ao sistema', 'admin'),
('Editor', 'Pode editar e publicar conteúdo', 'editor'),
('Operador', 'Pode operar o player e ver conteúdo', 'operador'),
('Visitante', 'Acesso apenas de visualização', 'visitante');

-- ============================================================
-- Permissões
-- ============================================================
INSERT INTO `permissoes` (`nome`, `descricao`, `slug`, `modulo`) VALUES
-- Avisos
('Criar avisos', 'Criar novos avisos', 'avisos.criar', 'avisos'),
('Editar avisos', 'Editar avisos existentes', 'avisos.editar', 'avisos'),
('Excluir avisos', 'Excluir avisos', 'avisos.excluir', 'avisos'),
('Visualizar avisos', 'Ver lista de avisos', 'avisos.visualizar', 'avisos'),
-- Eventos
('Criar eventos', 'Criar novos eventos', 'eventos.criar', 'eventos'),
('Editar eventos', 'Editar eventos existentes', 'eventos.editar', 'eventos'),
('Excluir eventos', 'Excluir eventos', 'eventos.excluir', 'eventos'),
('Visualizar eventos', 'Ver lista de eventos', 'eventos.visualizar', 'eventos'),
-- Slides
('Criar slides', 'Criar novos slides', 'slides.criar', 'slides'),
('Editar slides', 'Editar slides existentes', 'slides.editar', 'slides'),
('Excluir slides', 'Excluir slides', 'slides.excluir', 'slides'),
('Visualizar slides', 'Ver lista de slides', 'slides.visualizar', 'slides'),
-- Playlists
('Criar playlists', 'Criar novas playlists', 'playlists.criar', 'playlists'),
('Editar playlists', 'Editar playlists existentes', 'playlists.editar', 'playlists'),
('Excluir playlists', 'Excluir playlists', 'playlists.excluir', 'playlists'),
('Visualizar playlists', 'Ver lista de playlists', 'playlists.visualizar', 'playlists'),
-- Mídias
('Upload de mídias', 'Fazer upload de arquivos', 'midias.upload', 'midias'),
('Excluir mídias', 'Excluir mídias', 'midias.excluir', 'midias'),
('Visualizar mídias', 'Ver biblioteca de mídias', 'midias.visualizar', 'midias'),
-- Versículos
('Criar versículos', 'Criar novos versículos', 'versiculos.criar', 'versiculos'),
('Editar versículos', 'Editar versículos existentes', 'versiculos.editar', 'versiculos'),
('Excluir versículos', 'Excluir versículos', 'versiculos.excluir', 'versiculos'),
('Visualizar versículos', 'Ver lista de versículos', 'versiculos.visualizar', 'versiculos'),
-- Escalas
('Criar escalas', 'Criar novas escalas', 'escalas.criar', 'escalas'),
('Editar escalas', 'Editar escalas existentes', 'escalas.editar', 'escalas'),
('Excluir escalas', 'Excluir escalas', 'escalas.excluir', 'escalas'),
('Visualizar escalas', 'Ver lista de escalas', 'escalas.visualizar', 'escalas'),
-- Notícias
('Criar notícias', 'Criar novas notícias', 'noticias.criar', 'noticias'),
('Editar notícias', 'Editar notícias existentes', 'noticias.editar', 'noticias'),
('Excluir notícias', 'Excluir notícias', 'noticias.excluir', 'noticias'),
('Visualizar notícias', 'Ver lista de notícias', 'noticias.visualizar', 'noticias'),
-- Configurações
('Acessar configurações', 'Acessar painel de configurações', 'configuracoes.acessar', 'configuracoes'),
('Editar configurações', 'Alterar configurações do sistema', 'configuracoes.editar', 'configuracoes'),
-- Usuários
('Criar usuários', 'Criar novos usuários', 'usuarios.criar', 'usuarios'),
('Editar usuários', 'Editar usuários existentes', 'usuarios.editar', 'usuarios'),
('Excluir usuários', 'Excluir usuários', 'usuarios.excluir', 'usuarios'),
('Visualizar usuários', 'Ver lista de usuários', 'usuarios.visualizar', 'usuarios'),
-- Dashboard
('Acessar dashboard', 'Acessar painel principal', 'dashboard.acessar', 'dashboard'),
-- TV
('Acessar TV', 'Acessar player de TV', 'tv.acessar', 'tv'),
('Controlar TV', 'Controlar player de TV', 'tv.controlar', 'tv');

-- ============================================================
-- Permissões para Admin (todas)
-- ============================================================
INSERT INTO `grupo_permissao` (`grupo_id`, `permissao_id`)
SELECT 1, id FROM `permissoes`;

-- ============================================================
-- Permissões para Editor
-- ============================================================
INSERT INTO `grupo_permissao` (`grupo_id`, `permissao_id`)
SELECT 2, id FROM `permissoes` WHERE slug IN (
    'avisos.criar', 'avisos.editar', 'avisos.visualizar',
    'eventos.criar', 'eventos.editar', 'eventos.visualizar',
    'slides.criar', 'slides.editar', 'slides.visualizar',
    'playlists.criar', 'playlists.editar', 'playlists.visualizar',
    'midias.upload', 'midias.visualizar',
    'versiculos.criar', 'versiculos.editar', 'versiculos.visualizar',
    'noticias.criar', 'noticias.editar', 'noticias.visualizar',
    'dashboard.acessar', 'tv.acessar'
);

-- ============================================================
-- Permissões para Operador
-- ============================================================
INSERT INTO `grupo_permissao` (`grupo_id`, `permissao_id`)
SELECT 3, id FROM `permissoes` WHERE slug IN (
    'avisos.visualizar',
    'eventos.visualizar',
    'slides.visualizar',
    'playlists.visualizar',
    'midias.visualizar',
    'versiculos.visualizar',
    'dashboard.acessar',
    'tv.acessar', 'tv.controlar'
);

-- ============================================================
-- Permissões para Visitante
-- ============================================================
INSERT INTO `grupo_permissao` (`grupo_id`, `permissao_id`)
SELECT 4, id FROM `permissoes` WHERE slug IN (
    'avisos.visualizar',
    'eventos.visualizar',
    'versiculos.visualizar',
    'tv.acessar'
);

-- ============================================================
-- Usuário admin padrão
-- ============================================================
INSERT INTO `usuarios` (`igreja_id`, `nome`, `email`, `senha`, `status`) VALUES
(1, 'Administrador', 'admin@informa-igreja.com', '$2y$12$LJ3m4ks8hH1g2h5k5k5k5eOkC3k5k5k5k5k5k5k5k5k5k5k5k', 'ativo');

INSERT INTO `usuario_grupo` (`usuario_id`, `grupo_id`) VALUES (1, 1);

-- ============================================================
-- Categorias padrão
-- ============================================================
INSERT INTO `categorias` (`igreja_id`, `nome`, `descricao`, `cor`, `icone`, `tipo`, `ordem`) VALUES
(1, 'Geral', 'Avisos gerais da igreja', '#007bff', 'fa-info-circle', 'aviso', 1),
(1, 'Urgente', 'Avisos urgentes', '#dc3545', 'fa-exclamation-triangle', 'aviso', 2),
(1, 'Evento', 'Eventos da igreja', '#28a745', 'fa-calendar', 'evento', 1),
(1, 'Retiro', 'Retiros e encontros', '#17a2b8', 'fa-campground', 'evento', 2),
(1, 'Culto', 'Cultos especiais', '#6f42c1', 'fa-church', 'evento', 3),
(1, 'Notícia', 'Notícias da igreja', '#fd7e14', 'fa-newspaper', 'noticia', 1);

-- ============================================================
-- Configurações padrão
-- ============================================================
INSERT INTO `configuracoes` (`igreja_id`, `chave`, `valor`, `tipo`) VALUES
(1, 'nome_igreja', 'Igreja Modelo', 'texto'),
(1, 'horario_cultos', '{"domingo":"10:00,18:00","quarta":"19:30","sexta":"19:30"}', 'json'),
(1, 'versiculo_dia_automatico', 'true', 'boolean'),
(1, 'tempo_slide_padrao', '10', 'numero'),
(1, 'modo_emergencia', 'false', 'boolean'),
(1, 'mensagem_emergencia', '', 'texto'),
(1, 'api_clima_chave', '', 'texto'),
(1, 'cidade_clima', 'São Paulo', 'texto'),
(1, 'mostrar_relogio', 'true', 'boolean'),
(1, 'mostrar_clima', 'true', 'boolean'),
(1, 'mostrar_versiculo', 'true', 'boolean'),
(1, 'mostrar_agenda', 'true', 'boolean'),
(1, 'mostrar_noticias', 'true', 'boolean'),
(1, 'mostrar_redes_sociais', 'true', 'boolean'),
(1, 'instagram', '', 'texto'),
(1, 'facebook', '', 'texto'),
(1, 'youtube', '', 'texto');

-- ============================================================
-- Tema padrão
-- ============================================================
INSERT INTO `temas` (`igreja_id`, `nome`, `tipo`, `cor_primaria`, `cor_secundaria`, `cor_fundo`, `cor_texto`, `cor_menu`, `fonte`, `padrao`, `status`) VALUES
(1, 'Tema Escuro Padrão', 'escuro', '#1a1a2e', '#16213e', '#0f0f23', '#ffffff', '#1a1a2e', 'Roboto', 1, 'ativo'),
(1, 'Tema Claro Padrão', 'claro', '#007bff', '#6c757d', '#ffffff', '#333333', '#343a40', 'Roboto', 0, 'ativo');

-- ============================================================
-- Cultos padrão
-- ============================================================
INSERT INTO `cultos` (`igreja_id`, `nome`, `descricao`, `dia_semana`, `hora_inicio`, `hora_fim`, `local`, `status`) VALUES
(1, 'Culto Dominical', 'Culto principal de domingo', 0, '10:00:00', '12:00:00', 'Templo Principal', 'ativo'),
(1, 'Culto Dominical Noite', 'Culto da noite de domingo', 0, '18:30:00', '20:00:00', 'Templo Principal', 'ativo'),
(1, 'Culto de Oração', 'Culto de oração e intercessão', 3, '19:30:00', '21:00:00', 'Templo Principal', 'ativo'),
(1, 'Culto de Jovens', 'Culto da juventude', 5, '19:30:00', '21:30:00', 'Templo Principal', 'ativo');

-- ============================================================
-- Versículos de exemplo
-- ============================================================
INSERT INTO `versiculos` (`igreja_id`, 'livro`, `capitulo`, `versiculo`, `texto`, `referencia`, `categoria`, `status`) VALUES
(1, 'Gênesis', 1, 1, 'No princípio criou Deus os céus e a terra.', 'Gênesis 1:1', 'criação', 'ativo'),
(1, 'Salmos', 23, 1, 'O Senhor é o meu pastor; nada me faltará.', 'Salmos 23:1', 'confiança', 'ativo'),
(1, 'Provérbios', 3, 5, 'Confia no Senhor de todo o teu coração e não te estribes no teu próprio entendimento.', 'Provérbios 3:5', 'confiança', 'ativo'),
(1, 'Isaías', 40, 31, 'Mas os que esperam no Senhor renovarão as suas forças.', 'Isaías 40:31', 'força', 'ativo'),
(1, 'Mateus', 11, 28, 'Vinde a mim, todos os que estais cansados e oprimidos, e eu vos aliviarei.', 'Mateus 11:28', 'conforto', 'ativo'),
(1, 'João', 3, 16, 'Porque Deus amou o mundo de tal maneira que deu o seu Filho unigênito.', 'João 3:16', 'amor', 'ativo'),
(1, 'Romanos', 8, 28, 'E sabemos que todas as coisas contribuem juntamente para o bem daqueles que amam a Deus.', 'Romanos 8:28', 'proteção', 'ativo'),
(1, 'Filipenses', 4, 13, 'Posso todas as coisas naquele que me fortalece.', 'Filipenses 4:13', 'força', 'ativo'),
(1, '1 Coríntios', 13, 4, 'O amor é sofredor, é benigno; o amor não é invejoso.', '1 Coríntios 13:4', 'amor', 'ativo'),
(1, 'Hebreus', 11, 1, 'Ora, a fé é o firme fundamento das coisas que se esperam.', 'Hebreus 11:1', 'fé', 'ativo');

-- ============================================================
-- Música/Ministérios padrão
-- ============================================================
INSERT INTO `ministerios` (`igreja_id`, `nome`, `descricao`, `icone`, `cor`, `status`) VALUES
(1, 'Louvor e Adoração', 'Ministério de louvor e adoração', 'fa-music', '#e83e8c', 'ativo'),
(1, 'Escola Bíblica', 'Escola bíblica dominical', 'fa-book', '#007bff', 'ativo'),
(1, 'Mulheres', 'Ministério feminino', 'fa-venus', '#e83e8c', 'ativo'),
(1, 'Homens', 'Ministério masculino', 'fa-mars', '#007bff', 'ativo'),
(1, 'Jovens', 'Ministério da juventude', 'fa-fire', '#fd7e14', 'ativo'),
(1, 'Crianças', 'Ministério infantil', 'fa-child', '#28a745', 'ativo'),
(1, 'Diaconia', 'Ministério de diáconos', 'fa-hands-helping', '#6f42c1', 'ativo'),
(1, 'Mídia', 'Ministério de mídia e comunicação', 'fa-camera', '#17a2b8', 'ativo');

-- ============================================================
-- Playlist padrão
-- ============================================================
INSERT INTO `playlists` (`igreja_id`, `nome`, `descricao`, `tipo`, `loop`, `tempo_slide`, `status`) VALUES
(1, 'Apresentação Padrão', 'Playlist principal para exibição na TV', 'slides', 1, 10, 'ativo'),
(1, 'Avisos da Semana', 'Avisos rotativos da semana', 'slides', 1, 8, 'ativo');
