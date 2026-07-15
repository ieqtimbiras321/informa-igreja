# Plano de Melhoria - Estilo Holyrics
## Informa Igreja v2.0

---

## Sumário

1. [Visão Geral](#1-visão-geral)
2. [Análise Comparativa](#2-análise-comparativa)
3. [Nova Arquitetura](#3-nova-arquitetura)
4. [Estrutura de Banco de Dados](#4-estrutura-de-banco-de-dados)
5. [Módulos de Melhoria](#5-módulos-de-melhoria)
6. [API REST](#6-api-rest)
7. [Interface de Apresentação](#7-interface-de-apresentação)
8. [Controle Remoto (PWA)](#8-controle-remoto-pwa)
9. [Roadmap de Implementação](#9-roadmap-de-implementação)
10. [Guia de Migração](#10-guia-de-migração)

---

## 1. Visão Geral

### Objetivo

Transformar o Informa Igreja em um sistema de apresentação completo, inspirado no Holyrics, adicionando funcionalidades de:

- **Letras de músicas** com temas personalizados
- **Bíblia integrada** com múltiplas versões
- **Player de áudio/vídeo** nativo
- **Controle remoto** via celular (PWA)
- **Visão do palco** para monitores de retorno
- **Apresentação automática** com sequenciamento
- **Relatórios** de uso e estatísticas

### Diferencial

O Informa Igreja manterá suas funcionalidades atuais (avisos, eventos, slides, escalas) e adicionará novos módulos sem quebrar o sistema existente.

---

## 2. Análise Comparativa

### Funcionalidades do Holyrics vs Informa Igreja Atual

| Funcionalidade | Holyrics | Informa Igreja v1.0 | Informa Igreja v2.0 |
|----------------|----------|---------------------|---------------------|
| **Letras de Músicas** | ✅ Completo | ❌ Não tem | ✅ Novo módulo |
| **Editor de Letras** | ✅ Completo | ❌ Não tem | ✅ Criado |
| **Cifras** | ✅ Simples | ❌ Não tem | ✅ Básico |
| **Bíblia** | ✅ Multi-versão | ⚠️ Parcial | ✅ Completo |
| **Versículo Aleatório** | ✅ Sim | ✅ Sim | ✅ Melhorado |
| **Temas Visuais** | ✅ Completo | ❌ Não tem | ✅ Novo módulo |
| **Fundo Animado (Vídeo)** | ✅ Sim | ❌ Não tem | ✅ Simples |
| **Player de Áudio** | ✅ VLC | ❌ Não tem | ✅ HTML5 Audio |
| **Player de Vídeo** | ✅ Integrado | ⚠️ Básico | ✅ HTML5 Video |
| **Slides** | ⚠️ Básico | ⚠️ Parcial | ✅ Melhorado |
| **Playlists** | ✅ Completo | ⚠️ Básico | ✅ Melhorado |
| **Ordem Manual** | ✅ Sim | ❌ Não tem | ✅ Drag & Drop |
| **Grupos de Músicas** | ✅ Sim | ❌ Não tem | ✅ Criado |
| **Busca na Web** | ✅ Sim | ❌ Não tem | ✅ API |
| **Histórico** | ✅ Completo | ❌ Não tem | ✅ Criado |
| **Relatórios** | ✅ Completo | ❌ Não tem | ✅ Criado |
| **Escala** | ✅ Completo | ⚠️ Básico | ✅ Melhorado |
| **Controle Remoto (App)** | ✅ Nativo | ❌ Não tem | ✅ PWA |
| **Visão do Palco** | ✅ Completo | ❌ Não tem | ✅ Criado |
| **Painel de Comunicação** | ✅ Sim | ❌ Não tem | ✅ Criado |
| **Contagem Regressiva** | ✅ Sim | ❌ Não tem | ✅ Criado |
| **Apresentação Automática** | ✅ Completo | ⚠️ Parcial | ✅ Completo |
| **Transições** | ✅ Múltiplas | ❌ Não tem | ✅ Criado |
| **Edição em Tempo Real** | ✅ Sim | ❌ Não tem | ✅ Criado |
| **Atalhos de Teclado** | ✅ Editáveis | ❌ Não tem | ✅ Criado |
| **Variáveis Dinâmicas** | ✅ @hora_minuto | ❌ Não tem | ✅ Criado |
| **Backup/Restore** | ✅ Simples | ❌ Não tem | ✅ Completo |
| **Exportar Vídeo** | ✅ Sim | ❌ Não tem | ✅ Básico |
| **Multi-tenant** | ❌ Não | ✅ Sim | ✅ Mantido |
| **Gratuito** | ✅ Sim | ✅ Sim | ✅ Sim |

---

## 3. Nova Arquitetura

### Estrutura de Diretórios Atualizada

```
informa-igreja/
├── app/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   ├── AvisoApiController.php
│   │   │   ├── EventoApiController.php
│   │   │   ├── SlideApiController.php
│   │   │   ├── VersiculoApiController.php
│   │   │   ├── ConfiguracaoApiController.php
│   │   │   ├── TVApiController.php
│   │   │   ├── MusicaApiController.php      ← NOVO
│   │   │   ├── PlayerApiController.php      ← NOVO
│   │   │   └── PresentationApiController.php ← NOVO
│   │   ├── AuthController.php
│   │   ├── AvisoController.php
│   │   ├── EventoController.php
│   │   ├── SlideController.php
│   │   ├── PlaylistController.php
│   │   ├── MidiaController.php
│   │   ├── VersiculoController.php
│   │   ├── EscalaController.php
│   │   ├── MinisterioController.php
│   │   ├── NoticiaController.php
│   │   ├── ConfiguracaoController.php
│   │   ├── UsuarioController.php
│   │   ├── CultoController.php
│   │   ├── TVController.php
│   │   ├── MusicaController.php             ← NOVO
│   │   ├── TemaController.php               ← NOVO
│   │   └── HistoricoController.php          ← NOVO
│   ├── Core/
│   │   ├── App.php
│   │   ├── Controller.php
│   │   ├── Database.php
│   │   ├── Model.php
│   │   ├── Router.php
│   │   └── View.php
│   ├── Helpers/
│   │   ├── I18n.php
│   │   ├── Security.php
│   │   ├── Str.php
│   │   └── Upload.php
│   ├── Services/
│   │   ├── AuditService.php
│   │   ├── BackupService.php
│   │   ├── QRCodeService.php
│   │   ├── ScreenMonitor.php
│   │   ├── SlideScheduler.php
│   │   ├── WeatherService.php
│   │   ├── LyricSearchService.php           ← NOVO
│   │   ├── BibleService.php                 ← NOVO
│   │   ├── PresentationService.php          ← NOVO
│   │   └── WebSocketService.php             ← NOVO
│   ├── Views/
│   │   ├── admin/
│   │   │   ├── musicas/
│   │   │   │   ├── index.php                ← NOVO
│   │   │   │   ├── form.php                 ← NOVO
│   │   │   │   └── player.php               ← NOVO
│   │   │   ├── temas/
│   │   │   │   ├── index.php                ← NOVO
│   │   │   │   └── form.php                 ← NOVO
│   │   │   ├── playlists/
│   │   │   │   └── form.php                 ← MELHORADO
│   │   │   ├── historico/
│   │   │   │   └── index.php                ← NOVO
│   │   │   └── relatorios/
│   │   │       └── index.php                ← NOVO
│   │   ├── tv/
│   │   │   ├── index.php                    ← REESCRITO
│   │   │   ├── kiosk.php                    ← REESCRITO
│   │   │   ├── screen.php                   ← REESCRITO
│   │   │   ├── presentation.php             ← NOVO
│   │   │   └── stage-view.php               ← NOVO
│   │   └── pwa/
│   │       ├── control.php                  ← NOVO
│   │       └── manifest.json                ← NOVO
│   └── Routes/
│       ├── web.php                          ← ATUALIZADO
│       └── api.php                          ← ATUALIZADO
├── database/
│   ├── schema.sql                           ← ATUALIZADO
│   └── seeds/
│       └── seed.sql                         ← ATUALIZADO
└── public/
    └── assets/
        ├── css/
        │   ├── admin.css
        │   ├── presentation.css             ← NOVO
        │   └── pwa.css                      ← NOVO
        └── js/
            ├── admin.js
            ├── presentation.js              ← NOVO
            ├── player.js                    ← NOVO
            └── pwa.js                       ← NOVO
```

---

## 4. Estrutura de Banco de Dados

### Tabelas Existentes (Manter)

```sql
-- Tabelas que já existem e serão mantidas
igrejas, usuarios, grupos, permissoes,
avisos, eventos, cultos, noticias,
ministerios, escalas, escala_membros,
midias, categorias, configuracoes, logs, telas
```

### Tabelas Novas

#### 4.1 Tabela `musicas`

```sql
CREATE TABLE musicas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    igreja_id INT NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    artista VARCHAR(255),
    album VARCHAR(255),
    tonalidade VARCHAR(10),
    bpm INT,
    letra TEXT NOT NULL,
    letra_formatada TEXT,
    cifra TEXT,
    grupo VARCHAR(100),
    idioma VARCHAR(10) DEFAULT 'pt_BR',
    fonte VARCHAR(100),
    fonte_url VARCHAR(500),
    tema_id INT,
    favorito BOOLEAN DEFAULT FALSE,
    status ENUM('publicado', 'rascunho') DEFAULT 'publicado',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (igreja_id) REFERENCES igrejas(id) ON DELETE CASCADE,
    FOREIGN KEY (tema_id) REFERENCES temas(id) ON DELETE SET NULL,
    INDEX idx_igreja_titulo (igreja_id, titulo),
    INDEX idx_igreja_grupo (igreja_id, grupo),
    FULLTEXT idx_busca (titulo, artista, letra)
);
```

#### 4.2 Tabela `temas`

```sql
CREATE TABLE temas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    igreja_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    -- Cores
    cor_fundo VARCHAR(20) DEFAULT '#1a1a2e',
    cor_texto VARCHAR(20) DEFAULT '#ffffff',
    cor_titulo VARCHAR(20) DEFAULT '#ffffff',
    cor_subtitulo VARCHAR(20) DEFAULT '#cccccc',
    -- Fonte
    fonte VARCHAR(100) DEFAULT 'Arial',
    tamanho_titulo INT DEFAULT 48,
    tamanho_texto INT DEFAULT 36,
    tamanho_subtitulo INT DEFAULT 24,
    estilo_texto ENUM('normal', 'negrito', 'italico', 'negrito_italico') DEFAULT 'normal',
    -- Fundo
    tipo_fundo ENUM('cor', 'imagem', 'video') DEFAULT 'cor',
    imagem_fundo VARCHAR(500),
    video_fundo VARCHAR(500),
    opacity_fundo DECIMAL(3,2) DEFAULT 1.00,
    -- Animação
    animacao_entrada ENUM('nenhuma', 'fade', 'slide_direita', 'slide_esquerda', 'zoom', 'flip') DEFAULT 'fade',
    duracao_animacao DECIMAL(3,1) DEFAULT 0.5,
    -- Layout
    alinhamento_h ENUM('esquerda', 'centro', 'direita') DEFAULT 'centro',
    alinhamento_v ENUM('topo', 'centro', 'base') DEFAULT 'centro',
    padding INT DEFAULT 50,
    -- Status
    padrao BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (igreja_id) REFERENCES igrejas(id) ON DELETE CASCADE,
    INDEX idx_igreja (igreja_id)
);
```

#### 4.3 Tabela `versiculos_biblia`

```sql
CREATE TABLE versiculos_biblia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    livro VARCHAR(50) NOT NULL,
    livro_abrev VARCHAR(10) NOT NULL,
    capitulo INT NOT NULL,
    versiculo INT NOT NULL,
    texto TEXT NOT NULL,
    versao VARCHAR(50) DEFAULT 'NVI',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_livro (livro),
    INDEX idx_ref (livro_abrev, capitulo, versiculo),
    FULLTEXT idx_texto (texto)
);
```

#### 4.4 Tabela `playlist_itens`

```sql
CREATE TABLE playlist_itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    playlist_id INT NOT NULL,
    tipo ENUM('musica', 'versiculo', 'midia', 'texto', 'versiculo_aleatorio', 'anuncio') NOT NULL,
    item_id INT,
    ordem INT NOT NULL DEFAULT 0,
    duracao INT DEFAULT 0,
    dados_json JSON,
    tema_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (playlist_id) REFERENCES playlists(id) ON DELETE CASCADE,
    FOREIGN KEY (tema_id) REFERENCES temas(id) ON DELETE SET NULL,
    INDEX idx_playlist_ordem (playlist_id, ordem)
);
```

#### 4.5 Tabela `historico_apresentacoes`

```sql
CREATE TABLE historico_apresentacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    igreja_id INT NOT NULL,
    culto_id INT,
    item_tipo ENUM('musica', 'versiculo', 'midia', 'texto', 'anuncio') NOT NULL,
    item_id INT,
    item_titulo VARCHAR(255),
    data_hora DATETIME NOT NULL,
    duracao INT,
    usuario_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (igreja_id) REFERENCES igrejas(id) ON DELETE CASCADE,
    INDEX idx_igreja_data (igreja_id, data_hora),
    INDEX idx_item (item_tipo, item_id)
);
```

#### 4.6 Tabela `apresentacoes`

```sql
CREATE TABLE apresentacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    igreja_id INT NOT NULL,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    playlist_id INT,
    modo ENUM('manual', 'automatico', 'loop') DEFAULT 'manual',
    intervalo_slide INT DEFAULT 5,
    status ENUM('pausado', 'reproduzindo', 'parado') DEFAULT 'parado',
    item_atual INT,
    usuario_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (igreja_id) REFERENCES igrejas(id) ON DELETE CASCADE,
    FOREIGN KEY (playlist_id) REFERENCES playlists(id) ON DELETE SET NULL
);
```

#### 4.7 Tabela `gatilhos`

```sql
CREATE TABLE gatilhos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    igreja_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    evento ENUM('fim_musica', 'fim_playlist', 'horario_especifico', 'comando_remoto') NOT NULL,
    acao ENUM('proximo_item', 'trocar_tema', 'exibir_anuncio', 'tocar_audio', 'parar') NOT NULL,
    dados_json JSON,
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (igreja_id) REFERENCES igrejas(id) ON DELETE CASCADE
);
```

#### 4.8 Tabela `atualizacoes_pwa`

```sql
CREATE TABLE atualizacoes_pwa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    igreja_id INT NOT NULL,
    tipo VARCHAR(50) NOT NULL,
    dados_json JSON NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (igreja_id) REFERENCES igrejas(id) ON DELETE CASCADE,
    INDEX idx_igreja_tipo (igreja_id, tipo)
);
```

### Diagrama ER Atualizado

```
igrejas ─┬─< musicas
         ├─< temas
         ├─< versiculos_biblia
         ├─< apresentacoes
         ├─< historico_apresentacoes
         ├─< gatilhos
         ├─< atualizacoes_pwa
         └─< (outras tabelas existentes)

musicas ──< playlist_itens
temas ────< playlist_itens (tema_id)
playlists ──< playlist_itens
apresentacoes ──< playlists
```

---

## 5. Módulos de Melhoria

### 5.1 Módulo de Músicas

#### Controller: `MusicaController.php`

```php
<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class MusicaController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $busca = $this->input('busca');
        $grupo = $this->input('grupo');

        $where = 'm.igreja_id = ?';
        $params = [$igrejaId];

        if ($busca) {
            $where .= ' AND (m.titulo LIKE ? OR m.artista LIKE ?)';
            $params[] = "%{$busca}%";
            $params[] = "%{$busca}%";
        }

        if ($grupo) {
            $where .= ' AND m.grupo = ?';
            $params[] = $grupo;
        }

        $musicas = $this->db->fetchAll(
            "SELECT m.*, t.nome as tema_nome
             FROM musicas m
             LEFT JOIN temas t ON m.tema_id = t.id
             WHERE {$where}
             ORDER BY m.titulo ASC",
            $params
        );

        $grupos = $this->db->fetchAll(
            "SELECT DISTINCT grupo FROM musicas WHERE igreja_id = ? AND grupo IS NOT NULL ORDER BY grupo",
            [$igrejaId]
        );

        $this->render('admin.musicas.index', [
            'title' => 'Músicas',
            'musicas' => $musicas,
            'grupos' => $grupos,
            'busca' => $busca,
            'grupo' => $grupo,
        ]);
    }

    public function create(): void
    {
        $temas = $this->db->fetchAll(
            'SELECT id, nome FROM temas WHERE igreja_id = ? ORDER BY nome',
            [$_SESSION['user']['igreja_id'] ?? 1]
        );

        $this->render('admin.musicas.form', [
            'title' => 'Nova Música',
            'musica' => null,
            'temas' => $temas,
        ]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/musicas');
        }

        $data = $this->sanitize($this->all());
        $data['igreja_id'] = $_SESSION['user']['igreja_id'] ?? 1;

        // Processar letras
        $data['letra_formatada'] = $this->formatarLetra($data['letra'] ?? '');

        $errors = $this->validate($data, [
            'titulo' => 'required|min:2',
            'letra' => 'required',
        ]);

        if (!empty($errors)) {
            $this->flash('danger', 'Corrija os erros: ' . implode(', ', $errors));
            $this->redirect('/admin/musicas/criar');
        }

        $this->db->insert('musicas', $data);

        $this->flash('success', 'Música criada com sucesso!');
        $this->redirect('/admin/musicas');
    }

    public function edit(string $id): void
    {
        $musica = $this->db->fetch(
            'SELECT * FROM musicas WHERE id = ? AND igreja_id = ?',
            [$id, $_SESSION['user']['igreja_id'] ?? 1]
        );

        if (!$musica) {
            $this->flash('danger', 'Música não encontrada');
            $this->redirect('/admin/musicas');
        }

        $temas = $this->db->fetchAll(
            'SELECT id, nome FROM temas WHERE igreja_id = ? ORDER BY nome',
            [$_SESSION['user']['igreja_id'] ?? 1]
        );

        $this->render('admin.musicas.form', [
            'title' => 'Editar Música',
            'musica' => $musica,
            'temas' => $temas,
        ]);
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/musicas');
        }

        $data = $this->sanitize($this->all());
        $data['letra_formatada'] = $this->formatarLetra($data['letra'] ?? '');

        $this->db->update('musicas', $data, 'id = ? AND igreja_id = ?', [
            $id, $_SESSION['user']['igreja_id'] ?? 1
        ]);

        $this->flash('success', 'Música atualizada com sucesso!');
        $this->redirect('/admin/musicas');
    }

    public function destroy(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/musicas');
        }

        $this->db->delete('musicas', 'id = ? AND igreja_id = ?', [
            $id, $_SESSION['user']['igreja_id'] ?? 1
        ]);

        $this->flash('success', 'Música excluída com sucesso!');
        $this->redirect('/admin/musicas');
    }

    private function formatarLetra(string $letra): string
    {
        $linhas = explode("\n", $letra);
        $formatado = [];
        $estrofeAtual = [];

        foreach ($linhas as $linha) {
            $linha = trim($linha);

            if ($linha === '') {
                if (!empty($estrofeAtual)) {
                    $formatado[] = '<div class="estrofe">' . implode('<br>', $estrofeAtual) . '</div>';
                    $estrofeAtual = [];
                }
            } else {
                $estrofeAtual[] = htmlspecialchars($linha);
            }
        }

        if (!empty($estrofeAtual)) {
            $formatado[] = '<div class="estrofe">' . implode('<br>', $estrofeAtual) . '</div>';
        }

        return implode("\n", $formatado);
    }
}
```

#### Views: `admin/musicas/`

**index.php** - Lista de músicas com busca e filtros

**form.php** - Formulário de criação/edição com editor de letras

### 5.2 Módulo de Temas

#### Controller: `TemaController.php`

```php
<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class TemaController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $temas = $this->db->fetchAll(
            'SELECT * FROM temas WHERE igreja_id = ? ORDER BY nome',
            [$igrejaId]
        );

        $this->render('admin.temas.index', [
            'title' => 'Temas Visuais',
            'temas' => $temas,
        ]);
    }

    public function create(): void
    {
        $this->render('admin.temas.form', [
            'title' => 'Novo Tema',
            'tema' => null,
        ]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/temas');
        }

        $data = $this->sanitize($this->all());
        $data['igreja_id'] = $_SESSION['user']['igreja_id'] ?? 1;

        // Upload de imagem de fundo
        if (!empty($_FILES['imagem_fundo']['tmp_name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['imagem_fundo'], 'temas');
            if ($upload) {
                $data['imagem_fundo'] = $upload;
            }
        }

        // Upload de vídeo de fundo
        if (!empty($_FILES['video_fundo']['tmp_name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['video_fundo'], 'temas');
            if ($upload) {
                $data['video_fundo'] = $upload;
            }
        }

        $errors = $this->validate($data, [
            'nome' => 'required|min:2',
        ]);

        if (!empty($errors)) {
            $this->flash('danger', 'Corrija os erros');
            $this->redirect('/admin/temas/criar');
        }

        $this->db->insert('temas', $data);

        $this->flash('success', 'Tema criado com sucesso!');
        $this->redirect('/admin/temas');
    }

    public function edit(string $id): void
    {
        $tema = $this->db->fetch(
            'SELECT * FROM temas WHERE id = ? AND igreja_id = ?',
            [$id, $_SESSION['user']['igreja_id'] ?? 1]
        );

        if (!$tema) {
            $this->flash('danger', 'Tema não encontrado');
            $this->redirect('/admin/temas');
        }

        $this->render('admin.temas.form', [
            'title' => 'Editar Tema',
            'tema' => $tema,
        ]);
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/temas');
        }

        $data = $this->sanitize($this->all());

        // Upload de imagem de fundo
        if (!empty($_FILES['imagem_fundo']['tmp_name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['imagem_fundo'], 'temas');
            if ($upload) {
                $data['imagem_fundo'] = $upload;
            }
        }

        // Upload de vídeo de fundo
        if (!empty($_FILES['video_fundo']['tmp_name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['video_fundo'], 'temas');
            if ($upload) {
                $data['video_fundo'] = $upload;
            }
        }

        $this->db->update('temas', $data, 'id = ? AND igreja_id = ?', [
            $id, $_SESSION['user']['igreja_id'] ?? 1
        ]);

        $this->flash('success', 'Tema atualizado com sucesso!');
        $this->redirect('/admin/temas');
    }

    public function destroy(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/temas');
        }

        $this->db->delete('temas', 'id = ? AND igreja_id = ?', [
            $id, $_SESSION['user']['igreja_id'] ?? 1
        ]);

        $this->flash('success', 'Tema excluído com sucesso!');
        $this->redirect('/admin/temas');
    }

    public function preview(string $id): void
    {
        $tema = $this->db->fetch(
            'SELECT * FROM temas WHERE id = ? AND igreja_id = ?',
            [$id, $_SESSION['user']['igreja_id'] ?? 1]
        );

        if (!$tema) {
            $this->renderJson(['success' => false], 404);
            return;
        }

        $this->renderJson(['success' => true, 'data' => $tema]);
    }
}
```

### 5.3 Serviço de Bíblia

#### `BibleService.php`

```php
<?php

declare(strict_types=1);

namespace App\Services;

class BibleService
{
    private \App\Core\Database $db;

    public function __construct()
    {
        $this->db = \App\Core\Database::getInstance();
    }

    public function getVersiculo(string $livro, int $capitulo, int $versiculo, string $versao = 'NVI'): ?array
    {
        return $this->db->fetch(
            'SELECT * FROM versiculos_biblia WHERE livro = ? AND capitulo = ? AND versiculo = ? AND versao = ?',
            [$livro, $capitulo, $versiculo, $versao]
        );
    }

    public function getRange(string $livro, int $capituloInicio, int $versiculoInicio, int $capituloFim, int $versiculoFim, string $versao = 'NVI'): array
    {
        return $this->db->fetchAll(
            'SELECT * FROM versiculos_biblia
             WHERE livro = ? AND versao = ?
             AND (
                 (capitulo = ? AND versiculo >= ?)
                 OR (capitulo > ? AND capitulo < ?)
                 OR (capitulo = ? AND versiculo <= ?)
             )
             ORDER BY capitulo, versiculo',
            [$livro, $versao, $capituloInicio, $versiculoInicio, $capituloInicio, $capituloFim, $capituloFim, $versiculoFim]
        );
    }

    public function getRandomVerse(string $versao = 'NVI'): ?array
    {
        return $this->db->fetch(
            'SELECT * FROM versiculos_biblia WHERE versao = ? ORDER BY RAND() LIMIT 1',
            [$versao]
        );
    }

    public function search(string $busca, string $versao = 'NVI'): array
    {
        return $this->db->fetchAll(
            'SELECT * FROM versiculos_biblia
             WHERE versao = ? AND (texto LIKE ? OR referencia LIKE ?)
             ORDER BY capitulo, versiculo
             LIMIT 50',
            [$versao, "%{$busca}%", "%{$busca}%"]
        );
    }

    public function getLivros(): array
    {
        return $this->db->fetchAll(
            'SELECT DISTINCT livro, livro_abrev FROM versiculos_biblia ORDER BY livro'
        );
    }

    public function getCapitulos(string $livro): array
    {
        return $this->db->fetchAll(
            'SELECT DISTINCT capitulo FROM versiculos_biblia WHERE livro = ? ORDER BY capitulo',
            [$livro]
        );
    }
}
```

### 5.4 Serviço de Apresentação

#### `PresentationService.php`

```php
<?php

declare(strict_types=1);

namespace App\Services;

class PresentationService
{
    private \App\Core\Database $db;

    public function __construct()
    {
        $this->db = \App\Core\Database::getInstance();
    }

    public function getAtiva(int $igrejaId): ?array
    {
        return $this->db->fetch(
            'SELECT * FROM apresentacoes WHERE igreja_id = ? AND status != "parado" ORDER BY updated_at DESC LIMIT 1',
            [$igrejaId]
        );
    }

    public function getItensPlaylist(int $playlistId): array
    {
        return $this->db->fetchAll(
            'SELECT pi.*, 
                    m.titulo as musica_titulo, m.letra_formatada, m.artista,
                    t.* as tema_dados
             FROM playlist_itens pi
             LEFT JOIN musicas m ON pi.tipo = "musica" AND pi.item_id = m.id
             LEFT JOIN temas t ON pi.tema_id = t.id
             WHERE pi.playlist_id = ?
             ORDER BY pi.ordem',
            [$playlistId]
        );
    }

    public function registrarHistorico(int $igrejaId, string $tipo, ?int $itemId, string $titulo, ?int $cultoId = null): void
    {
        $this->db->insert('historico_apresentacoes', [
            'igreja_id' => $igrejaId,
            'culto_id' => $cultoId,
            'item_tipo' => $tipo,
            'item_id' => $itemId,
            'item_titulo' => $titulo,
            'data_hora' => date('Y-m-d H:i:s'),
            'usuario_id' => $_SESSION['user_id'] ?? null,
        ]);
    }

    public function getMaisTocadas(int $igrejaId, int $limite = 10): array
    {
        return $this->db->fetchAll(
            'SELECT item_titulo, COUNT(*) as total
             FROM historico_apresentacoes
             WHERE igreja_id = ? AND item_tipo = "musica"
             GROUP BY item_titulo
             ORDER BY total DESC
             LIMIT ?',
            [$igrejaId, $limite]
        );
    }

    public function getHistorico(int $igrejaId, ?string $dataInicio = null, ?string $dataFim = null): array
    {
        $where = 'h.igreja_id = ?';
        $params = [$igrejaId];

        if ($dataInicio) {
            $where .= ' AND h.data_hora >= ?';
            $params[] = $dataInicio;
        }

        if ($dataFim) {
            $where .= ' AND h.data_hora <= ?';
            $params[] = $dataFim . ' 23:59:59';
        }

        return $this->db->fetchAll(
            "SELECT h.*, c.nome as culto_nome
             FROM historico_apresentacoes h
             LEFT JOIN cultos c ON h.culto_id = c.id
             WHERE {$where}
             ORDER BY h.data_hora DESC
             LIMIT 100",
            $params
        );
    }
}
```

### 5.5 Serviço de Busca de Letras

#### `LyricSearchService.php`

```php
<?php

declare(strict_types=1);

namespace App\Services;

class LyricSearchService
{
    /**
     * Busca letras de músicas na web
     * Use APIs públicas ou web scraping
     */
    public function search(string $query): array
    {
        $results = [];

        // Busca em API pública de letras (exemplo)
        $results = array_merge($results, $this->searchGenius($query));
        $results = array_merge($results, $this->searchLetras($query));

        return $results;
    }

    private function searchGenius(string $query): array
    {
        // Implementar integração com API do Genius
        // https://genius.com/api
        return [];
    }

    private function searchLetras(string $query): array
    {
        // Implementar busca em sites de letras
        // Nota: Respeitar robots.txt e termos de uso
        return [];
    }

    public function importFromUrl(string $url): ?array
    {
        // Importar letra de URL específica
        $content = file_get_contents($url);

        if ($content === false) {
            return null;
        }

        // Parsear conteúdo (implementar conforme fonte)
        return [
            'titulo' => '',
            'artista' => '',
            'letra' => '',
        ];
    }
}
```

---

## 6. API REST

### Novos Endpoints

#### 6.1 API de Músicas

```php
// routes/api.php - Adicionar

// Músicas (requer autenticação)
$router->get('/api/v1/musicas', [MusicaApiController::class, 'index'], [ApiMiddleware::class]);
$router->get('/api/v1/musicas/{id}', [MusicaApiController::class, 'show'], [ApiMiddleware::class]);
$router->post('/api/v1/musicas', [MusicaApiController::class, 'store'], [ApiMiddleware::class]);
$router->put('/api/v1/musicas/{id}', [MusicaApiController::class, 'update'], [ApiMiddleware::class]);
$router->delete('/api/v1/musicas/{id}', [MusicaApiController::class, 'destroy'], [ApiMiddleware::class]);
$router->get('/api/v1/musicas/buscar', [MusicaApiController::class, 'search'], [ApiMiddleware::class]);
$router->get('/api/v1/musicas/favoritas', [MusicaApiController::class, 'favorites'], [ApiMiddleware::class]);

// Playlists (requer autenticação)
$router->get('/api/v1/playlists', [PlaylistApiController::class, 'index'], [ApiMiddleware::class]);
$router->get('/api/v1/playlists/{id}/itens', [PlaylistApiController::class, 'items'], [ApiMiddleware::class]);

// Bíblia
$router->get('/api/v1/biblia/livros', [BibleApiController::class, 'books']);
$router->get('/api/v1/biblia/versiculo', [BibleApiController::class, 'verse']);
$router->get('/api/v1/biblia/aleatorio', [BibleApiController::class, 'random']);
$router->get('/api/v1/biblia/buscar', [BibleApiController::class, 'search']);

// Controle de Apresentação
$router->get('/api/v1/apresentacao/ativa', [PresentationApiController::class, 'active'], [ApiMiddleware::class]);
$router->post('/api/v1/apresentacao/play', [PresentationApiController::class, 'play'], [ApiMiddleware::class]);
$router->post('/api/v1/apresentacao/pause', [PresentationApiController::class, 'pause'], [ApiMiddleware::class]);
$router->post('/api/v1/apresentacao/next', [PresentationApiController::class, 'next'], [ApiMiddleware::class]);
$router->post('/api/v1/apresentacao/prev', [PresentationApiController::class, 'prev'], [ApiMiddleware::class]);
$router->post('/api/v1/apresentacao/item', [PresentationApiController::class, 'setItem'], [ApiMiddleware::class]);
$router->post('/api/v1/apresentacao/tema', [PresentationApiController::class, 'setTheme'], [ApiMiddleware::class]);

// Histórico
$router->get('/api/v1/historico', [HistoricoApiController::class, 'index'], [ApiMiddleware::class]);
$router->get('/api/v1/historico/mais-tocadas', [HistoricoApiController::class, 'topPlayed'], [ApiMiddleware::class]);

// Temas
$router->get('/api/v1/temas', [TemaApiController::class, 'index'], [ApiMiddleware::class]);
```

#### 6.2 WebSocket para Tempo Real

```php
// WebSocket API para atualizações em tempo real
$router->get('/ws', [WebSocketController::class, 'connect']);
```

### Exemplo de Resposta

```json
// GET /api/v1/apresentacao/ativa
{
    "success": true,
    "data": {
        "id": 1,
        "status": "reproduzindo",
        "item_atual": 3,
        "playlist": {
            "id": 5,
            "nome": "Culto Domingo",
            "itens": [
                {
                    "tipo": "musica",
                    "titulo": "Águas de Março",
                    "letra": "...",
                    "tema": {
                        "cor_fundo": "#1a1a2e",
                        "cor_texto": "#ffffff"
                    }
                }
            ]
        }
    }
}
```

---

## 7. Interface de Apresentação

### 7.1 Novo TV Player

#### `app/Views/tv/presentation.php`

```php
<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apresentação - Informa Igreja</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/presentation.css">
</head>
<body class="presentation-mode">
    <!-- Tela de Apresentação -->
    <div id="presentationScreen" class="screen">
        <!-- Fundo -->
        <div id="background" class="background">
            <div id="bgColor" class="bg-color"></div>
            <div id="bgImage" class="bg-image"></div>
            <video id="bgVideo" class="bg-video" loop muted></video>
        </div>

        <!-- Conteúdo -->
        <div id="content" class="content">
            <div id="titulo" class="titulo"></div>
            <div id="texto" class="texto"></div>
            <div id="subtitulo" class="subtitulo"></div>
        </div>

        <!-- Rodapé -->
        <div id="footer" class="footer">
            <span id="slideCounter" class="slide-counter"></span>
            <span id="musicTitle" class="music-title"></span>
        </div>
    </div>

    <!-- Controles (ocultos na apresentação) -->
    <div id="controls" class="controls hidden">
        <button id="btnPrev">◄ Anterior</button>
        <button id="btnPlay">▶ Play</button>
        <button id="btnPause">⏸ Pausar</button>
        <button id="btnNext">Próximo ►</button>
        <select id="selectPlaylist">
            <option value="">Selecione a playlist</option>
        </select>
        <select id="selectSlide">
            <option value="">Selecione o slide</option>
        </select>
    </div>

    <!-- Monitor de Retorno (opcional) -->
    <div id="stageView" class="stage-view hidden">
        <div id="nextItem" class="next-item">
            <h4>Próximo:</h4>
            <span id="nextItemTitle"></span>
        </div>
        <div id="timer" class="timer">
            <span id="timerDisplay">00:00</span>
        </div>
        <div id="notes" class="notes">
            <textarea id="noteInput" placeholder="Notas do operador..."></textarea>
        </div>
    </div>

    <script src="<?= $baseUrl ?>/assets/js/presentation.js"></script>
    <script>
        const CONFIG = {
            baseUrl: '<?= $baseUrl ?>',
            wsUrl: 'ws://localhost:8080',
            igrejaId: <?= $_SESSION['user']['igreja_id'] ?? 1 ?>,
            presentationId: <?= $apresentacao['id'] ?? 'null' ?>
        };
    </script>
</body>
</html>
```

### 7.2 CSS da Apresentação

#### `public/assets/css/presentation.css`

```css
/* ============================================
   APRESENTAÇÃO - Informa Igreja
   Estilo Holyrics
   ============================================ */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body.presentation-mode {
    background: #000;
    overflow: hidden;
    font-family: 'Arial', 'Helvetica', sans-serif;
}

/* Tela Principal */
.screen {
    width: 100vw;
    height: 100vh;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Fundo */
.background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}

.bg-color {
    width: 100%;
    height: 100%;
    background: var(--bg-color, #1a1a2e);
}

.bg-image {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    opacity: var(--bg-opacity, 1);
}

.bg-video {
    position: absolute;
    top: 50%;
    left: 50%;
    min-width: 100%;
    min-height: 100%;
    width: auto;
    height: auto;
    transform: translate(-50%, -50%);
    object-fit: cover;
    opacity: var(--bg-opacity, 1);
}

/* Conteúdo */
.content {
    position: relative;
    z-index: 10;
    text-align: var(--align-h, center);
    vertical-align: var(--align-v, center);
    padding: var(--padding, 50px);
    max-width: 90%;
    width: 100%;
}

/* Tipografia */
.titulo {
    font-size: var(--titulo-size, 48px);
    color: var(--cor-titulo, #ffffff);
    font-weight: bold;
    margin-bottom: 30px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.texto {
    font-size: var(--texto-size, 36px);
    color: var(--cor-texto, #ffffff);
    line-height: 1.6;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.subtitulo {
    font-size: var(--subtitulo-size, 24px);
    color: var(--cor-subtitulo, #cccccc);
    margin-top: 20px;
}

/* Estrofes */
.estrofe {
    margin-bottom: 30px;
    padding: 10px 0;
}

.estrofe:last-child {
    margin-bottom: 0;
}

/* Rodapé */
.footer {
    position: absolute;
    bottom: 20px;
    left: 0;
    right: 0;
    display: flex;
    justify-content: space-between;
    padding: 0 30px;
    z-index: 20;
}

.slide-counter {
    color: rgba(255,255,255,0.6);
    font-size: 14px;
}

.music-title {
    color: rgba(255,255,255,0.6);
    font-size: 14px;
}

/* Animações */
@keyframes fade {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideInRight {
    from { transform: translateX(100px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

@keyframes slideInLeft {
    from { transform: translateX(-100px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

@keyframes zoom {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

.animate-fade { animation: fade 0.5s ease-in-out; }
.animate-slide-right { animation: slideInRight 0.5s ease-in-out; }
.animate-slide-left { animation: slideInLeft 0.5s ease-in-out; }
.animate-zoom { animation: zoom 0.5s ease-in-out; }

/* Monitor de Retorno */
.stage-view {
    position: fixed;
    top: 10px;
    right: 10px;
    width: 300px;
    background: rgba(0,0,0,0.8);
    border-radius: 10px;
    padding: 15px;
    color: #fff;
    z-index: 100;
}

.stage-view h4 {
    color: #aaa;
    font-size: 12px;
    margin-bottom: 5px;
}

.next-item {
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #333;
}

.timer {
    font-size: 24px;
    text-align: center;
    margin-bottom: 15px;
}

.notes textarea {
    width: 100%;
    height: 80px;
    background: #222;
    border: 1px solid #444;
    border-radius: 5px;
    color: #fff;
    padding: 10px;
    resize: none;
}

/* Controles */
.controls {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0,0,0,0.9);
    border-radius: 10px;
    padding: 15px 25px;
    display: flex;
    gap: 10px;
    align-items: center;
    z-index: 1000;
}

.controls button {
    background: #333;
    border: none;
    color: #fff;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s;
}

.controls button:hover {
    background: #555;
}

.controls select {
    background: #333;
    border: 1px solid #555;
    color: #fff;
    padding: 8px 15px;
    border-radius: 5px;
}

.hidden {
    display: none !important;
}

/* Temas Padrão */
.theme-dark {
    --bg-color: #1a1a2e;
    --cor-texto: #ffffff;
    --cor-titulo: #ffffff;
    --cor-subtitulo: #cccccc;
}

.theme-light {
    --bg-color: #ffffff;
    --cor-texto: #333333;
    --cor-titulo: #1a1a2e;
    --cor-subtitulo: #666666;
}

.theme-worship {
    --bg-color: #0d0221;
    --cor-texto: #f0e6ff;
    --cor-titulo: #b388ff;
    --cor-subtitulo: #7c4dff;
}

/* Modo Responsivo */
@media (max-width: 768px) {
    .titulo { font-size: 32px; }
    .texto { font-size: 24px; }
    .subtitulo { font-size: 18px; }
    .controls { flex-direction: column; width: 90%; }
    .controls button { width: 100%; }
}
```

### 7.3 JavaScript da Apresentação

#### `public/assets/js/presentation.js`

```javascript
/**
 * Presentation Controller - Informa Igreja
 * Estilo Holyrics
 */

class PresentationController {
    constructor(config) {
        this.config = config;
        this.currentSlide = 0;
        this.slides = [];
        this.isPlaying = false;
        this.autoPlayInterval = null;
        this.ws = null;

        this.init();
    }

    init() {
        this.bindElements();
        this.bindEvents();
        this.loadPresentation();
        this.connectWebSocket();
    }

    bindElements() {
        this.screen = document.getElementById('presentationScreen');
        this.background = document.getElementById('background');
        this.bgColor = document.getElementById('bgColor');
        this.bgImage = document.getElementById('bgImage');
        this.bgVideo = document.getElementById('bgVideo');
        this.content = document.getElementById('content');
        this.titulo = document.getElementById('titulo');
        this.texto = document.getElementById('texto');
        this.subtitulo = document.getElementById('subtitulo');
        this.slideCounter = document.getElementById('slideCounter');
        this.musicTitle = document.getElementById('musicTitle');
        this.controls = document.getElementById('controls');
        this.stageView = document.getElementById('stageView');
    }

    bindEvents() {
        // Atalhos de teclado
        document.addEventListener('keydown', (e) => {
            switch(e.key) {
                case 'ArrowRight':
                case ' ':
                    e.preventDefault();
                    this.next();
                    break;
                case 'ArrowLeft':
                    e.preventDefault();
                    this.prev();
                    break;
                case 'F1':
                    e.preventDefault();
                    this.toggleControls();
                    break;
                case 'F2':
                    e.preventDefault();
                    this.toggleStageView();
                    break;
                case 'Escape':
                    e.preventDefault();
                    this.toggleFullscreen();
                    break;
            }
        });

        // Botões de controle
        document.getElementById('btnPrev')?.addEventListener('click', () => this.prev());
        document.getElementById('btnNext')?.addEventListener('click', () => this.next());
        document.getElementById('btnPlay')?.addEventListener('click', () => this.play());
        document.getElementById('btnPause')?.addEventListener('click', () => this.pause());
    }

    async loadPresentation() {
        try {
            const response = await fetch(`${this.config.baseUrl}/api/v1/apresentacao/ativa`);
            const data = await response.json();

            if (data.success && data.data) {
                this.presentation = data.data;
                this.slides = data.data.playlist.itens || [];
                this.renderSlide();
            }
        } catch (error) {
            console.error('Erro ao carregar apresentação:', error);
        }
    }

    renderSlide() {
        if (this.slides.length === 0) return;

        const slide = this.slides[this.currentSlide];
        if (!slide) return;

        // Aplicar tema
        this.applyTheme(slide.tema || slide.tema_dados);

        // Renderizar conteúdo
        switch(slide.tipo) {
            case 'musica':
                this.renderMusica(slide);
                break;
            case 'versiculo':
                this.renderVersiculo(slide);
                break;
            case 'midia':
                this.renderMidia(slide);
                break;
            case 'texto':
                this.renderTexto(slide);
                break;
        }

        // Atualizar rodapé
        this.updateFooter();

        // Aplicar animação
        this.animate();
    }

    applyTheme(theme) {
        if (!theme) return;

        const root = this.screen;
        root.style.setProperty('--bg-color', theme.cor_fundo || '#1a1a2e');
        root.style.setProperty('--cor-texto', theme.cor_texto || '#ffffff');
        root.style.setProperty('--cor-titulo', theme.cor_titulo || '#ffffff');
        root.style.setProperty('--cor-subtitulo', theme.cor_subtitulo || '#cccccc');
        root.style.setProperty('--titulo-size', (theme.tamanho_titulo || 48) + 'px');
        root.style.setProperty('--texto-size', (theme.tamanho_texto || 36) + 'px');
        root.style.setProperty('--subtitulo-size', (theme.tamanho_subtitulo || 24) + 'px');
        root.style.setProperty('--padding', (theme.padding || 50) + 'px');
        root.style.setProperty('--align-h', theme.alinhamento_h || 'center');
        root.style.setProperty('--align-v', theme.alinhamento_v || 'center');

        // Fundo
        this.bgColor.style.background = theme.cor_fundo || '#1a1a2e';

        if (theme.tipo_fundo === 'imagem' && theme.imagem_fundo) {
            this.bgImage.style.backgroundImage = `url(${theme.imagem_fundo})`;
            this.bgImage.style.opacity = theme.opacity_fundo || 1;
        } else {
            this.bgImage.style.backgroundImage = 'none';
        }

        if (theme.tipo_fundo === 'video' && theme.video_fundo) {
            this.bgVideo.src = theme.video_fundo;
            this.bgVideo.play();
        } else {
            this.bgVideo.pause();
            this.bgVideo.src = '';
        }
    }

    renderMusica(slide) {
        this.titulo.textContent = slide.musica_titulo || slide.titulo || '';
        this.texto.innerHTML = slide.letra_formatada || slide.letra || '';
        this.subtitulo.textContent = slide.artista || '';
        this.musicTitle.textContent = slide.musica_titulo || '';
    }

    renderVersiculo(slide) {
        this.titulo.textContent = slide.referencia || '';
        this.texto.innerHTML = slide.texto || '';
        this.subtitulo.textContent = slide.versao || '';
        this.musicTitle.textContent = 'Versículo Bíblico';
    }

    renderMidia(slide) {
        this.titulo.textContent = '';

        if (slide.tipo_midia === 'video') {
            this.texto.innerHTML = `
                <video src="${slide.arquivo}" autoplay muted 
                       style="max-width: 100%; max-height: 80vh;">
                </video>
            `;
        } else if (slide.tipo_midia === 'imagem') {
            this.texto.innerHTML = `
                <img src="${slide.arquivo}" 
                     style="max-width: 100%; max-height: 80vh; object-fit: contain;">
            `;
        }

        this.subtitulo.textContent = '';
        this.musicTitle.textContent = slide.nome || '';
    }

    renderTexto(slide) {
        this.titulo.textContent = slide.titulo || '';
        this.texto.innerHTML = slide.conteudo || '';
        this.subtitulo.textContent = '';
        this.musicTitle.textContent = slide.titulo || '';
    }

    updateFooter() {
        this.slideCounter.textContent = `${this.currentSlide + 1} / ${this.slides.length}`;
    }

    animate() {
        const animacao = this.slides[this.currentSlide]?.tema?.animacao_entrada || 'fade';
        this.content.className = `content animate-${animacao}`;
    }

    next() {
        if (this.currentSlide < this.slides.length - 1) {
            this.currentSlide++;
            this.renderSlide();
            this.sendCommand('next');
        }
    }

    prev() {
        if (this.currentSlide > 0) {
            this.currentSlide--;
            this.renderSlide();
            this.sendCommand('prev');
        }
    }

    goTo(index) {
        if (index >= 0 && index < this.slides.length) {
            this.currentSlide = index;
            this.renderSlide();
            this.sendCommand('goto', { index });
        }
    }

    play() {
        this.isPlaying = true;
        this.autoPlayInterval = setInterval(() => {
            if (this.currentSlide < this.slides.length - 1) {
                this.next();
            } else {
                this.pause();
            }
        }, (this.config.intervaloSlide || 5) * 1000);
    }

    pause() {
        this.isPlaying = false;
        if (this.autoPlayInterval) {
            clearInterval(this.autoPlayInterval);
            this.autoPlayInterval = null;
        }
    }

    toggleControls() {
        this.controls.classList.toggle('hidden');
    }

    toggleStageView() {
        this.stageView.classList.toggle('hidden');
    }

    toggleFullscreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen();
        } else {
            document.exitFullscreen();
        }
    }

    // WebSocket para controle remoto
    connectWebSocket() {
        try {
            this.ws = new WebSocket(this.config.wsUrl);

            this.ws.onmessage = (event) => {
                const data = JSON.parse(event.data);
                this.handleCommand(data);
            };

            this.ws.onclose = () => {
                setTimeout(() => this.connectWebSocket(), 5000);
            };
        } catch (error) {
            console.error('Erro ao conectar WebSocket:', error);
        }
    }

    handleCommand(data) {
        switch(data.command) {
            case 'next':
                this.next();
                break;
            case 'prev':
                this.prev();
                break;
            case 'goto':
                this.goTo(data.index);
                break;
            case 'play':
                this.play();
                break;
            case 'pause':
                this.pause();
                break;
            case 'theme':
                this.applyTheme(data.theme);
                break;
        }
    }

    sendCommand(command, data = {}) {
        if (this.ws && this.ws.readyState === WebSocket.OPEN) {
            this.ws.send(JSON.stringify({ command, ...data }));
        }
    }
}

// Inicializar
document.addEventListener('DOMContentLoaded', () => {
    window.presentation = new PresentationController(CONFIG);
});
```

---

## 8. Controle Remoto (PWA)

### 8.1 Manifest PWA

#### `public/manifest.json`

```json
{
    "name": "Informa Igreja - Controle",
    "short_name": "Controle",
    "description": "Controle remoto de apresentações",
    "start_url": "/admin/apresentacao/controle",
    "display": "standalone",
    "background_color": "#1a1a2e",
    "theme_color": "#0d6efd",
    "orientation": "portrait",
    "icons": [
        {
            "src": "/assets/img/icon-192.png",
            "sizes": "192x192",
            "type": "image/png"
        },
        {
            "src": "/assets/img/icon-512.png",
            "sizes": "512x512",
            "type": "image/png"
        }
    ]
}
```

### 8.2 Interface de Controle

#### `app/Views/admin/apresentacao/controle.php`

```php
<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="<?= $baseUrl ?>/manifest.json">
    <title>Controle - Informa Igreja</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #1a1a2e;
            color: #fff;
            min-height: 100vh;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 { font-size: 24px; margin-bottom: 5px; }
        .header .status {
            font-size: 14px;
            color: #4CAF50;
        }
        .header .status.offline { color: #f44336; }
        
        .current-item {
            background: #16213e;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .current-item .label {
            font-size: 12px;
            color: #888;
            margin-bottom: 5px;
        }
        .current-item .title {
            font-size: 20px;
            font-weight: bold;
        }
        .current-item .artist {
            font-size: 14px;
            color: #aaa;
        }
        
        .controls {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        .control-btn {
            background: #16213e;
            border: none;
            border-radius: 15px;
            padding: 20px;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            transition: transform 0.2s, background 0.2s;
        }
        .control-btn:active {
            transform: scale(0.95);
            background: #0f3460;
        }
        .control-btn.primary {
            background: #0d6efd;
            grid-column: span 3;
            font-size: 18px;
        }
        .control-btn.danger {
            background: #f44336;
        }
        
        .playlist {
            background: #16213e;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .playlist h3 {
            font-size: 16px;
            margin-bottom: 10px;
            color: #888;
        }
        .playlist-item {
            padding: 12px 15px;
            background: #1a1a2e;
            border-radius: 10px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .playlist-item:active {
            background: #0f3460;
        }
        .playlist-item.active {
            background: #0d6efd;
        }
        .playlist-item .item-title {
            font-size: 14px;
            font-weight: 500;
        }
        .playlist-item .item-type {
            font-size: 11px;
            color: #888;
        }
        
        .themes {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        .theme-btn {
            width: 100%;
            aspect-ratio: 1;
            border-radius: 10px;
            border: 3px solid transparent;
            cursor: pointer;
        }
        .theme-btn.active {
            border-color: #fff;
        }
        
        .bible-search {
            background: #16213e;
            border-radius: 15px;
            padding: 15px;
        }
        .bible-search input {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #1a1a2e;
            color: #fff;
            font-size: 16px;
            margin-bottom: 10px;
        }
        .bible-search button {
            width: 100%;
            padding: 12px;
            background: #0d6efd;
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
        }
        
        .verse-results {
            max-height: 200px;
            overflow-y: auto;
            margin-top: 10px;
        }
        .verse-item {
            padding: 10px;
            background: #1a1a2e;
            border-radius: 8px;
            margin-bottom: 8px;
            cursor: pointer;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Controle Remoto</h1>
        <div class="status" id="connectionStatus">Conectado</div>
    </div>
    
    <div class="current-item">
        <div class="label">Tocando Agora</div>
        <div class="title" id="currentTitle">Nenhuma música</div>
        <div class="artist" id="currentArtist"></div>
    </div>
    
    <div class="controls">
        <button class="control-btn" onclick="prev()">◀</button>
        <button class="control-btn primary" onclick="togglePlay()" id="btnPlay">▶ Play</button>
        <button class="control-btn" onclick="next()">▶</button>
        <button class="control-btn" onclick="goToStart()">Início</button>
        <button class="control-btn danger" onclick="stop()">⏹</button>
        <button class="control-btn" onclick="goToEnd()">Fim</button>
    </div>
    
    <div class="playlist">
        <h3>Playlist</h3>
        <div id="playlistItems"></div>
    </div>
    
    <div class="themes">
        <button class="theme-btn" style="background: #1a1a2e" onclick="setTheme(1)"></button>
        <button class="theme-btn" style="background: #ffffff" onclick="setTheme(2)"></button>
        <button class="theme-btn" style="background: #0d0221" onclick="setTheme(3)"></button>
        <button class="theme-btn" style="background: #2d1b69" onclick="setTheme(4)"></button>
    </div>
    
    <div class="bible-search">
        <h3 style="margin-bottom: 10px; color: #888;">Bíblia</h3>
        <input type="text" id="verseInput" placeholder="Ex: João 3:16">
        <button onclick="searchVerse()">Buscar e Exibir</button>
        <div class="verse-results" id="verseResults"></div>
    </div>

    <script>
        let ws;
        let isPlaying = false;
        let currentSlide = 0;
        let playlist = [];

        // Conectar WebSocket
        function connect() {
            ws = new WebSocket('ws://<?= $_SERVER['HTTP_HOST'] ?? 'localhost' ?>:8080');
            
            ws.onopen = () => {
                document.getElementById('connectionStatus').textContent = 'Conectado';
                document.getElementById('connectionStatus').className = 'status';
            };
            
            ws.onclose = () => {
                document.getElementById('connectionStatus').textContent = 'Desconectado';
                document.getElementById('connectionStatus').className = 'status offline';
                setTimeout(connect, 3000);
            };
            
            ws.onmessage = (event) => {
                const data = JSON.parse(event.data);
                handleMessage(data);
            };
        }

        function send(command, data = {}) {
            if (ws && ws.readyState === WebSocket.OPEN) {
                ws.send(JSON.stringify({ command, ...data }));
            }
        }

        function next() {
            send('next');
            if (currentSlide < playlist.length - 1) {
                currentSlide++;
                updateUI();
            }
        }

        function prev() {
            send('prev');
            if (currentSlide > 0) {
                currentSlide--;
                updateUI();
            }
        }

        function togglePlay() {
            isPlaying = !isPlaying;
            send(isPlaying ? 'play' : 'pause');
            document.getElementById('btnPlay').textContent = isPlaying ? '⏸ Pausar' : '▶ Play';
        }

        function stop() {
            isPlaying = false;
            send('pause');
            document.getElementById('btnPlay').textContent = '▶ Play';
        }

        function goToStart() {
            currentSlide = 0;
            send('goto', { index: 0 });
            updateUI();
        }

        function goToEnd() {
            currentSlide = playlist.length - 1;
            send('goto', { index: currentSlide });
            updateUI();
        }

        function goTo(index) {
            currentSlide = index;
            send('goto', { index });
            updateUI();
        }

        function setTheme(id) {
            send('theme', { themeId: id });
        }

        async function searchVerse() {
            const input = document.getElementById('verseInput').value;
            if (!input) return;

            try {
                const response = await fetch(`/api/v1/biblia/buscar?q=${encodeURIComponent(input)}`);
                const data = await response.json();
                
                const results = document.getElementById('verseResults');
                results.innerHTML = '';

                if (data.success && data.data) {
                    data.data.forEach(verse => {
                        const div = document.createElement('div');
                        div.className = 'verse-item';
                        div.textContent = `${verse.referencia}: ${verse.texto}`;
                        div.onclick = () => showVerse(verse);
                        results.appendChild(div);
                    });
                }
            } catch (error) {
                console.error('Erro ao buscar versículo:', error);
            }
        }

        function showVerse(verse) {
            send('showVerse', { verse });
        }

        async function loadPlaylist() {
            try {
                const response = await fetch('/api/v1/apresentacao/ativa');
                const data = await response.json();
                
                if (data.success && data.data) {
                    playlist = data.data.playlist.itens || [];
                    renderPlaylist();
                    updateUI();
                }
            } catch (error) {
                console.error('Erro ao carregar playlist:', error);
            }
        }

        function renderPlaylist() {
            const container = document.getElementById('playlistItems');
            container.innerHTML = '';

            playlist.forEach((item, index) => {
                const div = document.createElement('div');
                div.className = `playlist-item ${index === currentSlide ? 'active' : ''}`;
                div.innerHTML = `
                    <div class="item-title">${item.musica_titulo || item.titulo || 'Sem título'}</div>
                    <div class="item-type">${item.tipo}</div>
                `;
                div.onclick = () => goTo(index);
                container.appendChild(div);
            });
        }

        function updateUI() {
            const item = playlist[currentSlide];
            if (item) {
                document.getElementById('currentTitle').textContent = item.musica_titulo || item.titulo || '';
                document.getElementById('currentArtist').textContent = item.artista || '';
            }
            renderPlaylist();
        }

        function handleMessage(data) {
            console.log('Mensagem recebida:', data);
        }

        // Inicializar
        connect();
        loadPlaylist();
    </script>
</body>
</html>
```

---

## 9. Roadmap de Implementação

### Fase 1: Fundação (Semana 1)

| Tarefa | Prioridade | Estimativa | Status |
|--------|------------|------------|--------|
| Criar migration do banco | Alta | 4h | ⬜ |
| Criar tabelas novas | Alta | 2h | ⬜ |
| Popular versões bíblicas | Média | 4h | ⬜ |
| Criar seeds de exemplo | Média | 2h | ⬜ |
| **Total** | | **12h** | |

### Fase 2: Módulo de Músicas (Semana 1-2)

| Tarefa | Prioridade | Estimativa | Status |
|--------|------------|------------|--------|
| Controller MusicaController | Alta | 4h | ⬜ |
| View index (lista) | Alta | 3h | ⬜ |
| View form (criar/editar) | Alta | 4h | ⬜ |
| Processamento de letras | Alta | 3h | ⬜ |
| Busca de músicas | Alta | 2h | ⬜ |
| CRUD completo | Alta | 2h | ⬜ |
| **Total** | | **18h** | |

### Fase 3: Módulo de Temas (Semana 2)

| Tarefa | Prioridade | Estimativa | Status |
|--------|------------|------------|--------|
| Controller TemaController | Alta | 4h | ⬜ |
| View index (lista) | Alta | 2h | ⬜ |
| View form (criar/editar) | Alta | 4h | ⬜ |
| Upload de imagens/vídeos | Alta | 3h | ⬜ |
| Preview em tempo real | Média | 3h | ⬜ |
| **Total** | | **16h** | |

### Fase 4: API REST (Semana 2-3)

| Tarefa | Prioridade | Estimativa | Status |
|--------|------------|------------|--------|
| API de Músicas | Alta | 4h | ⬜ |
| API de Bíblia | Alta | 4h | ⬜ |
| API de Playlists | Alta | 3h | ⬜ |
| API de Apresentação | Alta | 4h | ⬜ |
| WebSocket Server | Média | 6h | ⬜ |
| **Total** | | **21h** | |

### Fase 5: Apresentação ao Vivo (Semana 3)

| Tarefa | Prioridade | Estimativa | Status |
|--------|------------|------------|--------|
| HTML da apresentação | Alta | 4h | ⬜ |
| CSS da apresentação | Alta | 4h | ⬜ |
| JavaScript controller | Alta | 6h | ⬜ |
| Animações de transição | Média | 4h | ⬜ |
| Monitor de retorno | Média | 3h | ⬜ |
| **Total** | | **21h** | |

### Fase 6: Controle Remoto (Semana 3-4)

| Tarefa | Prioridade | Estimativa | Status |
|--------|------------|------------|--------|
| Interface PWA | Alta | 6h | ⬜ |
| Manifest PWA | Alta | 2h | ⬜ |
| Service Worker | Média | 3h | ⬜ |
| Controles de player | Alta | 3h | ⬜ |
| Busca de Bíblia | Média | 2h | ⬜ |
| **Total** | | **16h** | |

### Fase 7: Extras (Semana 4)

| Tarefa | Prioridade | Estimativa | Status |
|--------|------------|------------|--------|
| Histórico de apresentações | Média | 3h | ⬜ |
| Relatórios | Baixa | 4h | ⬜ |
| Backup/Restore | Baixa | 3h | ⬜ |
| Busca de letras web | Baixa | 4h | ⬜ |
| **Total** | | **14h** | |

### Resumo Geral

| Fase | Horas | Prioridade |
|------|-------|------------|
| Fase 1 - Fundação | 12h | Alta |
| Fase 2 - Músicas | 18h | Alta |
| Fase 3 - Temas | 16h | Alta |
| Fase 4 - API | 21h | Alta |
| Fase 5 - Apresentação | 21h | Alta |
| Fase 6 - Controle Remoto | 16h | Alta |
| Fase 7 - Extras | 14h | Média |
| **Total** | **118h** | |

**Estimativa total: ~15 dias úteis (8h/dia)**

---

## 10. Guia de Migração

### 10.1 Backup dos Dados Atuais

```bash
# backup do banco atual
mysqldump -u root informa_igreja > backup_antes_migracao.sql

# backup dos arquivos
tar -czf backup_files_antes_migracao.tar.gz app/ public/ config/ routes/
```

### 10.2 Executar Migrations

```bash
# Criar tabelas novas
mysql -u root informa_igreja < database/migrations/add_holyrics_tables.sql

# Popular dados iniciais
mysql -u root informa_igreja < database/seeds/versiculos_biblia.sql
```

### 10.3 Atualizar Autoload

```bash
composer dump-autoload
```

### 10.4 Verificar Permissões

```bash
chmod -R 755 public/assets/uploads/temas/
chmod -R 755 public/assets/uploads/musicas/
```

### 10.5 Testar

1. Acessar `/admin/musicas` - verificar CRUD
2. Acessar `/admin/temas` - verificar criação
3. Acessar `/tv/presentation` - verificar apresentação
4. Acessar `/admin/apresentacao/controle` no celular - verificar controle remoto

---

## Checklist de Funcionalidades

### Prioridade Alta
- [ ] Cadastro de músicas com letras
- [ ] Editor de letras com estrofes
- [ ] Temas visuais personalizados
- [ ] Apresentação ao vivo com transições
- [ ] Controle remoto via celular
- [ ] Bíblia integrada com busca

### Prioridade Média
- [ ] Player de áudio/vídeo
- [ ] Visão do palco (return monitor)
- [ ] Histórico de apresentações
- [ ] Grupos de músicas
- [ ] Atalhos de teclado
- [ ] Animações de transição

### Prioridade Baixa
- [ ] Relatórios de uso
- [ ] Busca de letras na web
- [ ] Exportar apresentação em vídeo
- [ ] Backup/Restore
- [ ] Variáveis dinâmicas
- [ ] Gatilhos de automação

---

**Versão do Documento:** 1.0.0
**Última atualização:** 14/07/2026
**Autor:** Equipe de Desenvolvimento Informa Igreja
