# Tutorial do Usuário - Informa Igreja
## Sistema de Comunicação Digital para Igrejas

---

## Sumário

1. [Introdução](#1-introdução)
2. [Pré-requisitos](#2-pré-requisitos)
3. [Instalação](#3-instalação)
4. [Primeiro Acesso](#4-primeiro-acesso)
5. [Painel Administrativo](#5-painel-administrativo)
6. [Gerenciando Avisos](#6-gerenciando-avisos)
7. [Gerenciando Eventos](#7-gerenciando-eventos)
8. [Sistema de Slides](#8-sistema-de-slides)
9. [Gerenciando Mídias](#9-gerenciando-mídias)
10. [Versículos Bíblicos](#10-versículos-bíblicos)
11. [Escalas e Ministérios](#11-escalas-e-ministérios)
12. [Configurações da TV](#12-configurações-da-tv)
13. [Dúvidas Frequentes](#13-dúvidas-frequentes)

---

## 1. Introdução

O **Informa Igreja** é um sistema de comunicação digital projetado para igrejas. Ele permite exibir avisos, eventos, versículos, slides e muito mais em TVs, telões e monitores.

### Funcionalidades Principais

- **Avisos** - Comunique importantes à congregação
- **Eventos** - Promova eventos da igreja
- **Slides** - Crie apresentações automáticas para TVs
- **Versículos** - Exiba versículos bíblicos diariamente
- **Escalas** - Organize escalas de ministérios
- **Notícias** - Publique notícias da igreja
- **TV Player** - Exiba conteúdo em tempo real

---

## 2. Pré-requisitos

Antes de instalar, certifique-se de ter:

| Requisito | Versão Mínima | Como Verificar |
|-----------|---------------|----------------|
| XAMPP | 8.2+ | xampp-control.exe |
| PHP | 8.2+ | php -v |
| MySQL | 5.7+ | mysql --version |
| Navegador | Chrome/Edge | Atualizado |

### Download do XAMPP

1. Acesse: https://www.apachefriends.org/
2. Baixe a versão com PHP 8.2
3. Instale no padrão (C:\xampp)

---

## 3. Instalação

### Opção 1: Instalação Automática (Recomendado)

1. **Copie** a pasta `informa-igreja` para `C:\xampp\htdocs\`

2. **Execute** o arquivo `install.bat` como administrador

3. **Agude** a instalação finalizar

4. **Acesse** no navegador: `http://localhost/informa-igreja/public/admin`

### Opção 2: Instalação Manual

#### Passo 1: Copiar arquivos
```
Copie a pasta "informa-igreja" para:
C:\xampp\htdocs\informa-igreja
```

#### Passo 2: Criar banco de dados
1. Abra o phpMyAdmin: `http://localhost/phpmyadmin`
2. Clique em "Nova"
3. Digite o nome: `informa_igreja`
4. Clique em "Criar"

#### Passo 3: Importar schema
1. Selecione o banco `informa_igreja`
2. Clique na aba "SQL"
3. Cole o conteúdo do arquivo `database/schema.sql`
4. Clique em "Executar"

#### Passo 4: Importar dados iniciais
1. Repita o passo 3 com o arquivo `database/seeds/seed.sql`

---

## 4. Primeiro Acesso

### Login do Administrador

1. Acesse: `http://localhost/informa-igreja/public/admin`

2. Use as credenciais:
   - **E-mail:** admin@informa-igreja.com
   - **Senha:** admin123

3. Clique em "Entrar"

### Alterar Senha (Recomendado)

1. Clique no seu nome no canto superior direito
2. Selecione "Meu Perfil"
3. Altere a senha
4. Salve

---

## 5. Painel Administrativo

### Dashboard

Ao fazer login, você verá o Dashboard com:

- **Cards de Estatísticas** - Total de avisos, eventos, slides, etc.
- **Avisos Recentes** - Últimos avisos publicados
- **Próximos Eventos** - Eventos agendados

### Menu de Navegação

| Ícone | Módulo | Descrição |
|-------|--------|-----------|
| 📊 | Dashboard | Painel principal |
| 📢 | Avisos | Gerenciar avisos |
| 📅 | Eventos | Gerenciar eventos |
| ⛪ | Cultos | Gerenciar cultos |
| 🖥️ | Slides | Criar slides |
| 📋 | Playlists | Organizar playlists |
| 📁 | Mídias | Biblioteca de arquivos |
| 📖 | Versículos | Versículos bíblicos |
| 📝 | Escalas | Escalas de ministérios |
| 👥 | Ministérios | Gerenciar ministérios |
| 📰 | Notícias | Publicar notícias |
| ⚙️ | Configurações | Configurar sistema |
| 👤 | Usuários | Gerenciar usuários |

---

## 6. Gerenciando Avisos

### Criar um Aviso

1. Clique em **Avisos** no menu
2. Clique em **"Novo Aviso"**
3. Preencha:
   - **Título** (obrigatório)
   - **Descrição** (obrigatório)
   - **Categoria** (opcional)
   - **Prioridade** (baixa, normal, alta, urgente)
   - **Data início/fim** (para agendamento)
   - **Status** (rascunho ou publicado)
4. Clique em **"Salvar"**

### Editar um Aviso

1. Na lista de avisos, clique no ícone ✏️
2. Altere os dados
3. Clique em **"Salvar"**

### Excluir um Aviso

1. Na lista, clique no ícone 🗑️
2. Confirme a exclusão

---

## 7. Gerenciando Eventos

### Criar um Evento

1. Clique em **Eventos** no menu
2. Clique em **"Novo Evento"**
3. Preencha:
   - **Nome** (obrigatório)
   - **Data** (obrigatório)
   - **Hora**
   - **Local**
   - **Responsável**
   - **Descrição**
   - **Imagem** (capa do evento)
4. Clique em **"Salvar"**

### Funcionalidades Especiais

- **Inscrição:** Ative para eventos com inscrição
- **QR Code:** Gerado automaticamente para inscrições
- **Destaque:** Marque eventos importantes

---

## 8. Sistema de Slides

### Criar um Slide

1. Clique em **Slides** no menu
2. Clique em **"Novo Slide"**
3. Configure:
   - **Tipo:** Texto, Imagem, Vídeo, Versículo ou Misto
   - **Título** do slide
   - **Conteúdo** (texto ou HTML)
   - **Imagem de fundo** (opcional)
   - **Cores** de fundo e texto
   - **Animação** de entrada
   - **Tempo de exibição** (em segundos)
   - **Ordem** de exibição

### Agendar Slides

No formulário do slide, configure:

- **Data início:** Quando o slide começa a aparecer
- **Data fim:** Quando o slide para de aparecer
- **Hora início/fim:** Horário de exibição
- **Dias da semana:** Dias específicos

### Criar uma Playlist

1. Clique em **Playlists**
2. Clique em **"Nova Playlist"**
3. Adicione slides à playlist
4. Configure o tempo padrão

---

## 9. Gerenciando Mídias

### Enviar Arquivos

1. Clique em **Mídias** no menu
2. Clique em **"Enviar"**
3. Selecione o arquivo
4. Aguarde o upload

### Formatos Aceitos

| Tipo | Formatos |
|------|----------|
| Imagem | PNG, JPG, GIF, SVG, WEBP |
| Vídeo | MP4, WEBM |
| Documento | PDF |

### Tamanho Máximo

- **50 MB** por arquivo

---

## 10. Versículos Bíblicos

### Adicionar Versículo

1. Clique em **Versículos**
2. Clique em **"Novo Versículo"**
3. Preencha:
   - **Livro** (ex: João)
   - **Capítulo**
   - **Versículo**
   - **Texto**
   - **Referência** (ex: João 3:16)
   - **Categoria** (amor, fé, força, etc.)
4. Clique em **"Salvar"**

### Versículo do Dia

O sistema seleciona automaticamente um versículo aleatório para exibir na TV.

---

## 11. Escalas e Ministérios

### Criar Ministério

1. Clique em **Ministérios**
2. Clique em **"Novo Ministério"**
3. Defina:
   - **Nome**
   - **Ícone** (FontAwesome)
   - **Cor**
   - **Líder**
4. Clique em **"Salvar"**

### Criar Escala

1. Clique em **Escalas**
2. Clique em **"Nova Escala"**
3. Selecione:
   - **Ministério**
   - **Culto**
   - **Data**
   - **Membros**
4. Clique em **"Salvar"**

---

## 12. Configurações da TV

### Acessar Configurações

1. Clique em **Configurações** no menu
2. Configure cada seção:

### Dados da Igreja
- Nome, endereço, telefone
- Redes sociais

### Configurações da TV
- **Mostrar relógio** - Exibe hora na TV
- **Mostrar clima** - Exibe temperatura
- **Mostrar versículo** - Exibe versículo do dia
- **Mostrar agenda** - Exibe próximos cultos
- **Tempo do slide** - Padrão de rotação

### Modo Emergência
- **Ativar** - Exibe apenas mensagem de emergência em todas as telas
- **Mensagem** - Texto que será exibido

---

## 13. Exibir na TV

### Player Normal

Acesse: `http://localhost/informa-igreja/public/tv`

### Player Kiosk (Recomendado para TVs)

Acesse: `http://localhost/informa-igreja/public/tv/kiosk`

**Para usar em modo kiosk no Chrome:**
```
chrome --kiosk http://localhost/informa-igreja/public/tv/kiosk
```

### Configurar Chrome para Iniciar com o Sistema

1. Crie um atalho do Chrome
2. Clique com botão direito → Propriedades
3. No "Destino", adicione após chrome.exe:
```
--kiosk --app=http://localhost/informa-igreja/public/tv/kiosk
```

---

## 13. Dúvidas Frequentes

### O sistema não abre no navegador

**Verifique:**
1. O XAMPP está rodando? (Apache e MySQL verde no painel)
2. A URL está correta?
3. O banco de dados foi criado?

### Os slides não aparecem na TV

**Verifique:**
1. Os slides estão com status "Ativo"?
2. As datas de agendamento estão corretas?
3. A playlist está configurada?

### Erro de "Banco não encontrado"

**Solucão:**
1. Abra o phpMyAdmin
2. Crie o banco `informa_igreja`
3. Execute o schema.sql

### Como mudar a senha do admin

1. Faça login
2. Clique no seu nome
3. Selecione "Meu Perfil"
4. Altere a senha

### Como adicionar novo usuário

1. Faça login como admin
2. Vá em **Usuários**
3. Clique em **"Novo Usuário"**
4. Preencha os dados
5. Selecione o grupo de permissão
6. Salve

---

## Suporte

Em caso de problemas:

1. Verifique se todos os pré-requisitos estão instalados
2. Consulte a seção de Dúvidas Frequentes
3. Verifique os logs em `C:\xampp\htdocs\informa-igreja\logs\`

---

**Versão do Tutorial:** 1.0.0  
**Última atualização:** 30/06/2026
