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
│   ├── Models/             # Models (vazio - usa Database direto)
│   ├── Services/           # Serviços de negócio
│   │   ├── AuditService.php
│   │   ├── BackupService.php
│   │   ├── QRCodeService.php
│   │   ├── ScreenMonitor.php
│   │   ├── SlideScheduler.php
│   │   └── WeatherService.php
│   ├── Traits/             # Traits reutilizáveis
│   │   ├── HasTimestamps.php
│   │   ├── Loggable.php
│   │   └── SoftDelete.php
│   ├── Validators/         # Validadores (futuro)
│   └── Views/              # Templates HTML
│       ├── admin/          # Views do painel
│       ├── auth/           # Login
│       ├── errors/         # Páginas de erro
│       ├── home/           # Landing page
│       ├── layouts/        # Layouts base
│       ├── tv/             # Player de TV
│       └── tv/
│           └── kiosk.php   # Modo kiosk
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
│   └── MANUAL_TECNICO.md
│
├── logs/                   # Logs do sistema
│
├── public/                 # Document Root
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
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
├── .gitignore
├── composer.json
├── install.bat             # Instalador Windows
├── install.ps1             # Instalador PowerShell
└── README.md
```

---

## 3. Configuração do Ambiente

### config/app.php

```php
return [
    'name' => 'Informa Igreja',
    'version' => '1.0.0',
    'url' => 'http://localhost/informa-igreja/public',
    'timezone' => 'America/Sao_Paulo',
    'lang' => 'pt_BR',
    'debug' => true,
    'upload_max_size' => 52428800, // 50MB
];
```

### config/database.php

```php
return [
    'host' => '127.0.0.1',
    'port' => '3306',
    'database' => 'informa_igreja',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
];
```

### Variáveis de Ambiente (Recomendado)

Para produção, use variáveis de ambiente:

```php
// config/database.php
return [
    'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
    'database' => $_ENV['DB_NAME'] ?? 'informa_igreja',
    'username' => $_ENV['DB_USER'] ?? 'root',
    'password' => $_ENV['DB_PASS'] ?? '',
];
```

---

## 4. Banco de Dados

### Schema Completo (22 Tabelas)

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
| `noticias` | Notícias |
| `anuncios` | Anúncios |

#### Tabelas de Apresentação

| Tabela | Descrição |
|--------|-----------|
| `slides` | Slides para TV |
| `playlists` | Playlists de slides |
| `playlist_midias` | Relação playlist-mídia |
| `templates` | Templates de slide |
| `temas` | Temas visuais |
| `wallpapers` | Planos de fundo |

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
         ├─< ministerios
         ├─< slides
         ├─< playlists
         ├─< noticias
         └─< configuracoes

usuarios ─< usuario_grupo >─ grupos
grupos ─< grupo_permissao >─ permissoes

ministerios ─< escalas >─ cultos
escalas ─< escala_membros

playlists ─< playlist_midias >─ slides
playlists ─< playlist_midias >─ midias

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
// Buscar avisos
const response = await fetch('/api/avisos');
const data = await response.json();

if (data.success) {
    data.data.forEach(aviso => {
        console.log(aviso.titulo);
    });
}

// Buscar versículo aleatório
const verseResponse = await fetch('/api/versiculos/aleatorio');
const verseData = await verseResponse.json();
console.log(verseData.data.texto);
```

---

## 7. Serviços (Services)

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
$backup->restore('backup_2026-06-30_10-00-00.sql');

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
$audit->logCreate('avisos', $avisoId, $data);
$audit->logUpdate('avisos', $avisoId, $oldData, $newData);

// Buscar logs
$logs = $audit->getLogs('criar', 'avisos', null, '2026-06-01');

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

2. **Crie** o banco de dados

3. **Importe** `schema.sql` e `seed.sql`

4. **Configure** `config/database.php`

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

**Solução:**
1. Verifique o log de erros do PHP
2. Ative o modo debug em `config/app.php`

### Erro de Conexão com Banco

**Causas:**
- MySQL não rodando
- Credenciais incorretas
- Banco não existe

**Solução:**
1. Verifique se o MySQL está rodando
2. Confirme as credenciais em `config/database.php`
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

**Solução:**
1. Aumente upload_max_filesize no php.ini
2. Verifique permissões da pasta uploads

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
```

---

**Versão do Manual:** 1.0.0  
**Última atualização:** 30/06/2026
