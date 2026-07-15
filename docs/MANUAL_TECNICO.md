# Manual Técnico - Informa Igreja
## Documentação Técnica do Sistema

---

## Sumário

1. [Visão Geral da Arquitetura](#1-visão-geral-da-arquitetura)
2. [Estrutura de Diretórios](#2-estrutura-de-diretórios)
3. [Configuração do Ambiente](#3-configuração-do-ambiente)
4. [Banco de Dados](#4-banco-de-dados)
5. [Framework MVC](#5-framework-mvc)
6. [API REST](#6-api-rest)
7. [Serviços (Services)](#7-serviços-services)
8. [Segurança](#8-segurança)
9. [Deploy e Hospedagem](#9-deploy-e-hospedagem)
10. [Troubleshooting](#10-troubleshooting)

---

## 1. Visão Geral da Arquitetura

### Stack Tecnológica

| Camada | Tecnologia | Versão |
|--------|------------|--------|
| Backend | PHP | 8.2+ |
| Banco | MySQL | 5.7+ |
| Frontend | HTML5, CSS3, JS | ES6 |
| Framework CSS | Bootstrap | 5.3 |
| Ícones | FontAwesome | 6.4 |
| Autoload | Composer | 2.x |
| WebSocket | Ratchet/PHP | - |
| PWA | Service Worker | - |

### Arquitetura MVC

```
Requisição HTTP
     ↓
public/index.php (Front Controller)
     ↓
app/Core/App.php (Bootstrap)
     ↓
app/Core/Router.php (Rotas)
     ↓
app/Core/Controller.php (Controller)
     ↓
app/Services/ (Lógica de Negócio)
     ↓
app/Core/Database.php (Acesso a Dados)
     ↓
MySQL (Banco de Dados)
     ↓
app/Core/View.php (Templates)
     ↓
Resposta HTML/JSON
```

### Fluxo de Apresentação

```
Admin (Controle) → API/WebSocket → TV Player → Tela de Projeção
       ↓                                    ↓
  Controle Remoto (PWA)          Visão do Palco (Monitor)
```

---

## 2. Estrutura de Diretórios

```
informa-igreja/
│
├── app/
│   ├── Controllers/        # Controllers web
│   │   └── Api/            # Controllers da API REST
│   ├── Core/               # Framework MVC
│   │   ├── App.php         # Bootstrap
│   │   ├── Controller.php  # Controller base
│   │   ├── Database.php    # Conexão PDO
│   │   ├── Model.php       # Model base
│   │   ├── Router.php      # Sistema de rotas
│   │   └── View.php        # Engine de templates
│   ├── Helpers/            # Classes auxiliares
│   │   ├── I18n.php        # Internacionalização
│   │   ├── Security.php    # Segurança
│   │   ├── Str.php         # Manipulação de strings
│   │   └── Upload.php      # Upload de arquivos
│   ├── Lang/               # Arquivos de idioma
│   │   ├── pt_BR.php
│   │   ├── en_US.php
│   │   └── es_ES.php
│   ├── Middleware/          # Middlewares
│   │   └── AuthMiddleware.php
│   ├── Models/             # Models
│   ├── Services/           # Serviços de negócio
│   │   ├── AuditService.php
│   │   ├── BackupService.php
│   │   ├── BibleService.php        # NOVO
│   │   ├── LyricSearchService.php  # NOVO
│   │   ├── PresentationService.php # NOVO
│   │   ├── QRCodeService.php
│   │   ├── ScreenMonitor.php
│   │   ├── SlideScheduler.php
│   │   ├── WebSocketService.php    # NOVO
│   │   └── WeatherService.php
│   ├── Traits/             # Traits reutilizáveis
│   │   ├── HasTimestamps.php
│   │   ├── Loggable.php
│   │   └── SoftDelete.php
│   ├── Validators/         # Validadores
│   └── Views/              # Templates HTML
│       ├── admin/          # Views do painel
│       │   ├── musicas/    # NOVO - Módulo de músicas
│       │   ├── temas/      # NOVO - Temas visuais
│       │   ├── apresentacao/ # NOVO - Controle remoto
│       │   └── relatorios/ # NOVO - Relatórios
│       ├── auth/           # Login
│       ├── errors/         # Páginas de erro
│       ├── home/           # Landing page
│       ├── layouts/        # Layouts base
│       ├── pwa/            # NOVO - PWA controle remoto
│       └── tv/             # Player de TV
│           ├── index.php
│           ├── kiosk.php
│           ├── presentation.php  # NOVO
│           └── stage-view.php    # NOVO
│
├── config/                 # Configurações
│   ├── app.php
│   └── database.php
│
├── database/               # Banco de dados
│   ├── schema.sql          # Estrutura
│   ├── seeds/              # Dados iniciais
│   └── backups/            # Backups
│
├── docs/                   # Documentação
│   ├── TUTORIAL_USUARIO.md
│   ├── MANUAL_TECNICO.md
│   └── PLANO_MELHORIA_HOLYRICS.md
│
├── logs/                   # Logs do sistema
│
├── public/                 # Document Root
│   ├── assets/
│   │   ├── css/
│   │   │   ├── admin.css
│   │   │   ├── presentation.css  # NOVO
│   │   │   └── pwa.css          # NOVO
│   │   ├── js/
│   │   │   ├── admin.js
│   │   │   ├── presentation.js  # NOVO
│   │   │   ├── player.js       # NOVO
│   │   │   └── pwa.js          # NOVO
│   │   ├── img/
│   │   └── uploads/
│   ├── index.php           # Front Controller
│   ├── .htaccess
│   ├── manifest.json       # PWA
│   └── sw.js               # Service Worker
│
├── routes/                 # Definição de rotas
│   ├── web.php
│   └── api.php
│
├── storage/                # Armazenamento temporário
│
├── tests/                  # Testes
│   ├── Unit/
│   └── Feature/
│
├── vendor/                 # Dependências
│   └── autoload.php
│
├── .env.example            # NOVO - Template de ambiente
├── .gitignore              # NOVO - Proteção de arquivos
├── composer.json
├── install.bat             # Instalador Windows
├── install.ps1             # Instalador PowerShell
└── README.md
```

---

## 3. Configuração do Ambiente

### .env (Variáveis de Ambiente)

```env
# Aplicação
APP_NAME="Informa Igreja"
APP_URL="http://localhost/informa-igreja/public"
APP_ENV="development"
APP_DEBUG="true"
APP_TIMEZONE="America/Sao_Paulo"
APP_LANG="pt_BR"

# Banco de Dados
DB_HOST="127.0.0.1"
DB_PORT="3306"
DB_DATABASE="informa_igreja"
DB_USERNAME="root"
DB_PASSWORD=""
DB_CHARSET="utf8mb4"
DB_COLLATION="utf8mb4_unicode_ci"

# Upload
UPLOAD_MAX_SIZE="52428800"

# Chave de Segurança
APP_KEY=""
```

### config/app.php

```php
return [
    'name' => $_ENV['APP_NAME'] ?? 'Informa Igreja',
    'version' => '2.0.0',
    'url' => $_ENV['APP_URL'] ?? 'http://localhost/informa-igreja/public',
    'timezone' => $_ENV['APP_TIMEZONE'] ?? 'America/Sao_Paulo',
    'lang' => $_ENV['APP_LANG'] ?? 'pt_BR',
    'debug' => ($_ENV['APP_DEBUG'] ?? 'true') === 'true',
    'upload_max_size' => (int)($_ENV['UPLOAD_MAX_SIZE'] ?? 52428800),
    'allowed_extensions' => [
        'image' => ['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp'],
        'video' => ['mp4', 'webm'],
        'document' => ['pdf'],
    ],
    'pagination' => [
        'per_page' => 12,
    ],
];
```

### config/database.php

```php
return [
    'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
    'port' => $_ENV['DB_PORT'] ?? '3306',
    'database' => $_ENV['DB_DATABASE'] ?? 'informa_igreja',
    'username' => $_ENV['DB_USERNAME'] ?? 'root',
    'password' => $_ENV['DB_PASSWORD'] ?? '',
    'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
    'collation' => $_ENV['DB_COLLATION'] ?? 'utf8mb4_unicode_ci',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ],
];
```

---

## 4. Banco de Dados

### Schema Completo (30 Tabelas)

#### Tabelas Principais

| Tabela | Descrição | Registros |
|--------|-----------|-----------|
| `igrejas` | Multi-tenant | 1 (demo) |
| `usuarios` | Usuários do sistema | 1 (admin) |
| `grupos` | Grupos de permissão | 4 |
| `permissoes` | Permissões | 38 |

#### Tabelas de Conteúdo

| Tabela | Descrição |
|--------|-----------|
| `avisos` | Avisos gerais |
| `eventos` | Eventos da igreja |
| `cultos` | Cultos semanais |
| `versiculos` | Versículos bíblicos |
| `versiculos_biblia` | NOVO - Bíblia completa |
| `noticias` | Notícias |
| `anuncios` | Anúncios |

#### Tabelas de Músicas (NOVO)

| Tabela | Descrição |
|--------|-----------|
| `musicas` | Cadastro de músicas |
| `temas` | Temas visuais |
| `playlists` | Playlists de apresentação |
| `playlist_itens` | Itens da playlist |

#### Tabelas de Apresentação (NOVO)

| Tabela | Descrição |
|--------|-----------|
| `apresentacoes` | Apresentações ativas |
| `historico_apresentacoes` | Histórico de reprodução |
| `gatilhos` | Automação de eventos |

#### Tabelas de Gestão

| Tabela | Descrição |
|--------|-----------|
| `ministerios` | Ministérios |
| `escalas` | Escalas de ministérios |
| `escala_membros` | Membros da escala |
| `midias` | Biblioteca de mídias |
| `categorias` | Categorias |

#### Tabelas de Sistema

| Tabela | Descrição |
|--------|-----------|
| `configuracoes` | Config por igreja |
| `logs` | Logs de auditoria |
| `telas` | Monitoramento de TVs |
| `backup_logs` | Logs de backup |

### Diagrama ER

```
igrejas ─┬─< usuarios
         ├─< avisos
         ├─< eventos
         ├─< cultos
         ├─< versiculos
         ├─< musicas
         ├─< temas
         ├─< ministerios
         ├─< slides
         ├─< playlists
         ├─< noticias
         ├─< apresentacoes
         ├─< historico_apresentacoes
         ├─< gatilhos
         └─< configuracoes

usuarios ─< usuario_grupo >─ grupos
grupos ─< grupo_permissao >─ permissoes

musicas ─< playlist_itens
temas ──< playlist_itens
playlists ──< playlist_itens
apresentacoes ──< playlists

ministerios ─< escalas >─ cultos
escalas ─< escala_membros

categorias ─< avisos
categorias ─< eventos
categorias ─< noticias
```

---

## 5. Framework MVC

### Criando um Controller

```php
<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class MeuController extends Controller
{
    public function index(): void
    {
        $data = [
            'title' => 'Minha Página',
            'items' => $this->db->fetchAll('SELECT * FROM tabela'),
        ];

        $this->render('meu.index', $data);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/rota');
        }

        $data = $this->sanitize($this->all());

        $errors = $this->validate($data, [
            'nome' => 'required|min:3',
            'email' => 'required|email',
        ]);

        if (!empty($errors)) {
            $this->flash('danger', 'Corrija os erros');
            $this->redirect('/rota/criar');
        }

        $this->db->insert('tabela', $data);

        $this->flash('success', 'Criado com sucesso!');
        $this->redirect('/rota');
    }
}
```

### Criando uma Rota

```php
// routes/web.php
$router->get('/minha-rota', [MeuController::class, 'index']);
$router->post('/minha-rota/salvar', [MeuController::class, 'store']);

// Com parâmetros
$router->get('/item/{id}', [MeuController::class, 'show']);

// Com middleware
$router->get('/admin', [AdminController::class, 'index'], [AuthMiddleware::class]);
```

### Criando uma View

```php
<!-- app/Views/admin/meu/index.php -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Meu Módulo</h4>
    <a href="/admin/novo" class="btn btn-primary">Novo</a>
</div>

<div class="card">
    <div class="card-body">
        <?php foreach ($items as $item): ?>
            <div class="item">
                <?= htmlspecialchars($item['nome']) ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>
```

---

## 6. API REST

### Endpoints Disponíveis

#### Endpoints Públicos

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | `/api/avisos` | Lista avisos ativos |
| GET | `/api/avisos/{id}` | Detalhes do aviso |
| GET | `/api/eventos` | Lista eventos |
| GET | `/api/eventos/{id}` | Detalhes do evento |
| GET | `/api/slides` | Lista slides ativos |
| GET | `/api/slides/{id}` | Detalhes do slide |
| GET | `/api/versiculos` | Lista versículos |
| GET | `/api/versiculos/aleatorio` | Versículo aleatório |
| GET | `/api/configuracoes` | Configurações |
| GET | `/api/tv/heartbeat` | Heartbeat da TV |
| GET | `/api/tv/status` | Status da tela |

#### Endpoints de Apresentação (NOVO)

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | `/api/v1/musicas` | Lista músicas |
| GET | `/api/v1/musicas/{id}` | Detalhes da música |
| GET | `/api/v1/musicas/buscar` | Buscar músicas |
| GET | `/api/v1/biblia/livros` | Lista livros da Bíblia |
| GET | `/api/v1/biblia/versiculo` | Buscar versículo |
| GET | `/api/v1/biblia/aleatorio` | Versículo aleatório |
| GET | `/api/v1/playlists` | Lista playlists |
| GET | `/api/v1/playlists/{id}/itens` | Itens da playlist |
| GET | `/api/v1/apresentacao/ativa` | Apresentação ativa |
| POST | `/api/v1/apresentacao/play` | Iniciar apresentação |
| POST | `/api/v1/apresentacao/pause` | Pausar apresentação |
| POST | `/api/v1/apresentacao/next` | Próximo slide |
| POST | `/api/v1/apresentacao/prev` | Slide anterior |
| POST | `/api/v1/apresentacao/item` | Ir para item específico |
| POST | `/api/v1/apresentacao/tema` | Trocar tema |
| GET | `/api/v1/historico` | Histórico de apresentações |
| GET | `/api/v1/historico/mais-tocadas` | Músicas mais tocadas |
| GET | `/api/v1/temas` | Lista temas visuais |

### Exemplo de Resposta

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "titulo": "Aviso Importante",
            "descricao": "...",
            "status": "publicado"
        }
    ],
    "total": 1
}
```

### Consumindo a API (JavaScript)

```javascript
// Buscar músicas
const response = await fetch('/api/v1/musicas');
const data = await response.json();

if (data.success) {
    data.data.forEach(musica => {
        console.log(musica.titulo);
    });
}

// Buscar versículo aleatório
const verseResponse = await fetch('/api/v1/biblia/aleatorio');
const verseData = await verseResponse.json();
console.log(verseData.data.texto);

// Controlar apresentação
await fetch('/api/v1/apresentacao/next', { method: 'POST' });
```

---

## 7. Serviços (Services)

### BibleService (NOVO)

Serviço de Bíblia integrada:

```php
use App\Services\BibleService;

$bible = new BibleService();

// Buscar versículo
$verse = $bible->getVersiculo('João', 3, 16, 'NVI');

// Buscar range de versículos
$verses = $bible->getRange('Gênesis', 1, 1, 1, 5, 'NVI');

// Versículo aleatório
$random = $bible->getRandomVerse('NVI');

// Buscar texto
$results = $bible->search('amor', 'NVI');

// Listar livros
$books = $bible->getLivros();
```

### PresentationService (NOVO)

Serviço de apresentação:

```php
use App\Services\PresentationService;

$pres = new PresentationService();

// Buscar apresentação ativa
$active = $pres->getAtiva($igrejaId);

// Buscar itens da playlist
$items = $pres->getItensPlaylist($playlistId);

// Registrar histórico
$pres->registrarHistorico($igrejaId, 'musica', $musicaId, 'Jesus é o Amor');

// Músicas mais tocadas
$top = $pres->getMaisTocadas($igrejaId, 10);

// Histórico completo
$history = $pres->getHistorico($igrejaId, '2026-07-01', '2026-07-31');
```

### LyricSearchService (NOVO)

Busca de letras na web:

```php
use App\Services\LyricSearchService;

$search = new LyricSearchService();

// Buscar letras
$results = $search->search('Jesus é o amor');

// Importar de URL
$lyric = $search->importFromUrl('https://exemplo.com/letra');
```

### WebSocketService (NOVO)

Comunicação em tempo real:

```php
use App\Services\WebSocketService;

$ws = new WebSocketService();

// Enviar comando para TV
$ws->sendCommand('next');
$ws->sendCommand('theme', ['themeId' => 1]);
$ws->sendCommand('showVerse', ['verse' => $verse]);
```

### SlideScheduler

Gerencia agendamento de slides:

```php
use App\Services\SlideScheduler;

$scheduler = new SlideScheduler();

// Slides ativos para agora
$slides = $scheduler->getActiveSlides($igrejaId);

// Versículo aleatório
$versiculo = $scheduler->getRandomVerse($igrejaId);

// Avisos para TV
$avisos = $scheduler->getActiveNotices($igrejaId);

// Modo emergência
if ($scheduler->isEmergencyMode($igrejaId)) {
    $msg = $scheduler->getEmergencyMessage($igrejaId);
}
```

### WeatherService

Integração com OpenWeatherMap:

```php
use App\Services\WeatherService;

$weather = new WeatherService();

// Clima atual
$current = $weather->getCurrentWeather();
echo $current['temperatura'] . '°C';
echo $current['descricao'];

// Previsão
$forecast = $weather->getForecast(5);
```

### BackupService

Sistema de backup:

```php
use App\Services\BackupService;

$backup = new BackupService();

// Criar backup completo
$result = $backup->createFullBackup('Backup diário');

// Listar backups
$backups = $backup->listBackups();

// Restaurar
$backup->restore('backup_2026-07-14_10-00-00.sql');

// Limpar antigos (manter 10)
$backup->cleanOldBackups(10);
```

### AuditService

Logs de auditoria:

```php
use App\Services\AuditService;

$audit = new AuditService();

// Registrar ação
$audit->log('login_sucesso', 'usuarios', $userId);
$audit->logCreate('musicas', $musicaId, $data);
$audit->logUpdate('musicas', $musicaId, $oldData, $newData);

// Buscar logs
$logs = $audit->getLogs('criar', 'musicas', null, '2026-07-01');

// Estatísticas
$stats = $audit->getStats();
```

### ScreenMonitor

Monitoramento de TVs:

```php
use App\Services\ScreenMonitor;

$monitor = new ScreenMonitor();

// Registrar acesso
$monitor->registerAccess('tv-sala-01', '192.168.1.100');

// Status das telas
$status = $monitor->getScreenStatus($igrejaId);
echo $status['online']; // 3
echo $status['offline']; // 1

// Marcar offline (cron)
$monitor->markOffline(5); // 5 minutos sem heartbeat
```

---

## 8. Segurança

### Variáveis de Ambiente

```php
// Nunca commite credenciais!
// Use .env para configurações sensíveis

// config/database.php
return [
    'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
    'password' => $_ENV['DB_PASSWORD'] ?? '',
];
```

### Senhas

```php
use App\Helpers\Security;

// Hash da senha
$hash = Security::hashPassword('minha_senha');

// Verificar senha
if (Security::verifyPassword('minha_senha', $hash)) {
    // Senha correta
}
```

### CSRF Token

```php
// No formulário
echo Security::csrfField();
// <input type="hidden" name="_token" value="...">

// No controller
if (!$this->verifyCsrfToken($this->input('_token'))) {
    // Token inválido
}
```

### Sanitização

```php
// Sanitizar string
$sanitized = Security::sanitize('<script>alert("xss")</script>');
// &lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;

// Sanitizar array
$data = Security::sanitizeArray($_POST);
```

### Prepared Statements

```php
// Sempre usar prepared statements
$this->db->query(
    'SELECT * FROM usuarios WHERE email = ?',
    [$email]
);
```

### Upload Seguro

```php
use App\Helpers\Upload;

// Verificar tipo
$allowed = ['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp'];
$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($extension, $allowed)) {
    throw new \Exception('Tipo não permitido');
}

// Upload
$path = Upload::upload($file, 'categoria');
```

### .gitignore

```gitignore
# Proteger credenciais
.env
.env.local
.env.production
config/database.php

# Proteger uploads
/public/assets/uploads/*
!/public/assets/uploads/.gitkeep

# Logs
/logs/*.log
logs/

# Dependências
/vendor/
```

---

## 9. Deploy e Hospedagem

### Requisitos do Servidor

| Requisito | Mínimo | Recomendado |
|-----------|--------|-------------|
| PHP | 7.4+ | 8.2+ |
| MySQL | 5.7+ | 8.0+ |
| Apache | 2.4+ | 2.4+ |
| Mod_Rewrite | Sim | Sim |
| Memory Limit | 128M | 256M |
| Upload Max | 50M | 50M |

### Passos para Deploy

1. **Copie** todos os arquivos para o servidor

2. **Configure** o ambiente:
```bash
cp .env.example .env
# Edite .env com credenciais de produção
```

3. **Crie** o banco de dados

4. **Importe** `schema.sql` e `seed.sql`

5. **Configure** as permissões:
```bash
chmod -R 755 storage/
chmod -R 755 logs/
chmod -R 755 public/assets/uploads/
```

6. **Configure** o Apache:
```apache
<VirtualHost *:80>
    ServerName informa-igreja.com
    DocumentRoot /var/www/informa-igreja/public
    
    <Directory /var/www/informa-igreja/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### .htaccess

```apache
RewriteEngine On

# Redirecionar tudo para public/
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ public/$1 [L]
```

---

## 10. Troubleshooting

### Erro 500 - Internal Server Error

**Causas:**
- PHP não instalado ou versão incorreta
- Extensões PHP faltando
- Permissões incorretas
- Arquivo .env não configurado

**Solução:**
1. Verifique o log de erros do PHP
2. Ative o modo debug em `config/app.php`
3. Verifique se `.env` existe e está configurado

### Erro de Conexão com Banco

**Causas:**
- MySQL não rodando
- Credenciais incorretas
- Banco não existe

**Solução:**
1. Verifique se o MySQL está rodando
2. Confirme as credenciais em `.env`
3. Crie o banco se não existir

### Página 404

**Causas:**
- mod_rewrite desabilitado
- .htaccess não está funcionando
- Rota não definida

**Solução:**
1. Habilite mod_rewrite no Apache
2. Verifique o .htaccess
3. Confirme a rota em `routes/web.php`

### Upload não funciona

**Causas:**
- upload_max_filesize muito pequeno
- Permissões de escrita
- Limite de memória

**Solução:**
1. Aumente upload_max_filesize no php.ini
2. Verifique permissões da pasta uploads
3. Aumente memory_limit no php.ini

### Apresentação não carrega

**Causas:**
- JavaScript com erro
- API indisponível
- WebSocket não conecta

**Solução:**
1. Abra o console do navegador (F12)
2. Verifique os erros de rede
3. Teste a API diretamente

### Controle remoto não conecta

**Causas:**
- Dispositivos em redes diferentes
- Firewall bloqueando WebSocket
- Servidor WebSocket não rodando

**Solução:**
1. Verifique se estão na mesma rede
2. Verifique as portas do firewall
3. Inicie o servidor WebSocket

---

## Comandos Úteis

```bash
# Criar backup via linha de comando
php artisan backup:create

# Limpar logs antigos
php artisan logs:clean

# Atualizar autoload
composer dump-autoload

# Rodar testes
./vendor/bin/phpunit

# Iniciar servidor WebSocket
php artisan ws:start

# Limpar cache
php artisan cache:clear
```

---

## WebSocket Server

Para usar o controle remoto em tempo real, inicie o servidor WebSocket:

```bash
# Iniciar na porta 8080
php artisan ws:start --port=8080

# Ou usar PHP nativo
php -S localhost:8080 -t public/
```

### Configuração do WebSocket

```php
// config/websocket.php
return [
    'host' => '0.0.0.0',
    'port' => 8080,
    'allowed_origins' => ['*'],
];
```

---

**Versão do Manual:** 2.0.0  
**Última atualização:** 14/07/2026
