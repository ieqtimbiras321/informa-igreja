# Informa Igreja

## Sistema de Comunicação Digital para Igrejas

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

---

## Funcionalidades

### Comunicação
- **Avisos** - Publique avisos para a congregação
- **Eventos** - Promova eventos da igreja
- **Notícias** - Publique notícias da igreja
- **Anúncios** - Exiba anúncios na TV

### Apresentação (Estilo Holyrics)
- **Músicas** - Cadastro de letras com temas personalizados
- **Bíblia** - Versículos em múltiplas versões
- **Slides** - Apresentações com transições animadas
- **Temas Visuais** - Cores, fontes, fundos (imagem/vídeo)
- **Player de Áudio/Vídeo** - Reprodução integrada
- **Apresentação ao Vivo** - Controle em tempo real
- **Controle Remoto** - Controle via celular (PWA)
- **Visão do Palco** - Monitor de retorno

### Gestão
- **Escalas** - Organize escalas de ministérios
- **Mídias** - Biblioteca de arquivos
- **Playlists** - Organize apresentações
- **Histórico** - Registro de apresentações
- **Relatórios** - Estatísticas de uso

### Sistema
- **TV Player** - Exiba conteúdo em tempo real
- **Modo Kiosk** - Para TVs e monitores
- **API REST** - Integrações externas
- **Multi-tenant** - Várias igrejas no mesmo sistema
- **Backup/Restore** - Proteção de dados

---

## Pré-requisitos

- XAMPP 8.2+ (ou PHP 8.2+ e MySQL 5.7+)
- Navegador web atualizado (Chrome, Edge, Firefox)

---

## Instalação Rápida

### Windows

1. Copie a pasta `informa-igreja` para `C:\xampp\htdocs\`
2. Execute `install.bat` como administrador
3. Acesse: `http://localhost/informa-igreja/public/admin`

### Linux/Mac

```bash
# Clonar repositório
git clone https://github.com/ieqtimbiras321/informa-igreja.git
cd informa-igreja

# Configurar ambiente
cp .env.example .env
# Edite .env com suas configurações

# Criar banco de dados
mysql -u root -e "CREATE DATABASE informa_igreja;"

# Importar schema
mysql -u root informa_igreja < database/schema.sql
mysql -u root informa_igreja < database/seeds/seed.sql

# Configurar permissões
chmod -R 755 storage/ logs/ public/assets/uploads/

# Acessar
# http://localhost/informa-igreja/public/admin
```

---

## Configuração de Ambiente

Copie `.env.example` para `.env` e configure:

```env
# Aplicação
APP_NAME="Informa Igreja"
APP_URL="http://localhost/informa-igreja/public"
APP_ENV="development"
APP_DEBUG="true"

# Banco de Dados
DB_HOST="127.0.0.1"
DB_PORT="3306"
DB_DATABASE="informa_igreja"
DB_USERNAME="root"
DB_PASSWORD=""
```

---

## Credenciais Padrão

| Campo | Valor |
|-------|-------|
| E-mail | admin@informa-igreja.com |
| Senha | admin123 |

**Importante:** Altere a senha após o primeiro login!

---

## URLs Importantes

| Página | URL |
|--------|-----|
| Painel Admin | `/public/admin` |
| TV Player | `/public/tv` |
| TV Kiosk | `/public/tv/kiosk` |
| Apresentação | `/public/tv/presentation` |
| Controle Remoto | `/public/admin/apresentacao/controle` |
| API | `/api/` |
| phpMyAdmin | `/phpmyadmin` |

---

## Estrutura do Projeto

```
informa-igreja/
├── app/
│   ├── Controllers/        # Controllers web
│   │   └── Api/            # Controllers da API REST
│   ├── Core/               # Framework MVC
│   ├── Helpers/            # Classes auxiliares
│   ├── Services/           # Serviços de negócio
│   ├── Views/              # Templates HTML
│   │   ├── admin/          # Views do painel
│   │   ├── tv/             # Player de TV
│   │   └── layouts/        # Layouts base
│   └── Routes/             # Definição de rotas
├── config/                 # Configurações
├── database/               # Banco de dados
├── docs/                   # Documentação
├── public/                 # Document Root
│   └── assets/
│       ├── css/            # Estilos
│       ├── js/             # JavaScript
│       └── uploads/        # Uploads de usuários
├── storage/                # Armazenamento temporário
└── tests/                  # Testes
```

---

## Documentação

- [Tutorial do Usuário](docs/TUTORIAL_USUARIO.md)
- [Manual Técnico](docs/MANUAL_TECNICO.md)
- [Plano de Melhoria Holyrics](docs/PLANO_MELHORIA_HOLYRICS.md)

---

## Tecnologias

- **Backend:** PHP 8.2+
- **Banco:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, JavaScript ES6
- **Framework CSS:** Bootstrap 5.3
- **Ícones:** FontAwesome 6.4
- **Autoload:** Composer (PSR-4)
- **PWA:** Progressive Web App (controle remoto)

---

## Segurança

### Proteção de Credenciais

- Arquivo `.env` não é versionado (está no `.gitignore`)
- `config/database.php` é protegido pelo `.gitignore`
- Credenciais nunca são commitadas no repositório

### Boas Práticas

- Senhas com hash (bcrypt)
- Proteção CSRF em formulários
- Sanitização de entradas
- Prepared statements SQL
- Upload de arquivos verificado

---

## Licença

MIT License - Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

---

## Suporte

Em caso de problemas, consulte:

1. [Tutorial do Usuário](docs/TUTORIAL_USUARIO.md)
2. [Manual Técnico](docs/MANUAL_TECNICO.md)
3. [Plano de Melhoria Holyrics](docs/PLANO_MELHORIA_HOLYRICS.md)

---

**Versão:** 2.0.0  
**Última atualização:** 14/07/2026  
**Desenvolvido com ❤️ para igrejas**
