# Informa Igreja

## Sistema de Comunicação Digital para Igrejas

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

---

## Funcionalidades

- **Avisos** - Publique avisos para a congregação
- **Eventos** - Promova eventos da igreja
- **Slides** - Crie apresentações automáticas para TVs
- **Versículos** - Exiba versículos bíblicos diariamente
- **Escalas** - Organize escalas de ministérios
- **Notícias** - Publique notícias da igreja
- **TV Player** - Exiba conteúdo em tempo real
- **Modo Kiosk** - Para TVs e monitores
- **API REST** - Integrações externas
- **Multi-tenant** - Várias igrejas no mesmo sistema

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
git clone https://github.com/sua-org/informa-igreja.git
cd informa-igreja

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
| API | `/api/` |
| phpMyAdmin | `/phpmyadmin` |

---

## Estrutura do Projeto

```
informa-igreja/
├── app/
│   ├── Controllers/    # Controllers
│   ├── Core/           # Framework MVC
│   ├── Helpers/        # Utilitários
│   ├── Services/       # Serviços
│   └── Views/          # Templates
├── config/             # Configurações
├── database/           # Banco de dados
├── docs/               # Documentação
├── public/             # Arquivos públicos
├── routes/             # Rotas
└── tests/              # Testes
```

---

## Documentação

- [Tutorial do Usuário](docs/TUTORIAL_USUARIO.md)
- [Manual Técnico](docs/MANUAL_TECNICO.md)

---

## Tecnologias

- **Backend:** PHP 8.2+
- **Banco:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, JavaScript ES6
- **Framework CSS:** Bootstrap 5.3
- **Ícones:** FontAwesome 6.4
- **Autoload:** Composer (PSR-4)

---

## Licença

MIT License - Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

---

## Suporte

Em caso de problemas, consulte:
1. [Tutorial do Usuário](docs/TUTORIAL_USUARIO.md)
2. [Manual Técnico](docs/MANUAL_TECNICO.md)
3. Seção de Dúvidas Frequentes no Tutorial

---

**Versão:** 1.0.0  
**Desenvolvido com ❤️ para igrejas**
