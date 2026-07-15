# Tutorial do Usuário - Informa Igreja
## Sistema de Comunicação Digital para Igrejas

---

## Sumário

1. [Introdução](#1-introdução)
2. [Pré-requisitos](#2-pré-requisitos)
3. [Instalação](#3-instalação)
4. [Configuração](#4-configuração)
5. [Primeiro Acesso](#5-primeiro-acesso)
6. [Painel Administrativo](#6-painel-administrativo)
7. [Gerenciando Avisos](#7-gerenciando-avisos)
8. [Gerenciando Eventos](#8-gerenciando-eventos)
9. [Sistema de Slides](#9-sistema-de-slides)
10. [Gerenciando Mídias](#10-gerenciando-mídias)
11. [Versículos Bíblicos](#11-versículos-bíblicos)
12. [Módulo de Músicas](#12-módulo-de-músicas)
13. [Temas Visuais](#13-temas-visuais)
14. [Apresentação ao Vivo](#14-apresentação-ao-vivo)
15. [Controle Remoto](#15-controle-remoto)
16. [Visão do Palco](#16-visão-do-palco)
17. [Escalas e Ministérios](#17-escalas-e-ministérios)
18. [Configurações da TV](#18-configurações-da-tv)
19. [Exibir na TV](#19-exibir-na-tv)
20. [Dúvidas Frequentes](#20-dúvidas-frequentes)

---

## 1. Introdução

O **Informa Igreja** é um sistema de comunicação digital projetado para igrejas. Ele permite exibir avisos, eventos, versículos, músicas e muito mais em TVs, telões e monitores.

### Funcionalidades Principais

- **Avisos** - Comunique importantes à congregação
- **Eventos** - Promova eventos da igreja
- **Músicas** - Cadastre letras com temas personalizados
- **Bíblia** - Versículos em múltiplas versões
- **Slides** - Apresentações com transições animadas
- **Temas Visuais** - Cores, fontes, fundos personalizados
- **Controle Remoto** - Controle via celular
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

3. **Aguarde** a instalação finalizar

4. **Acesse** no navegador: `http://localhost/informa-igreja/public/admin`

### Opção 2: Instalação Manual

#### Passo 1: Copiar arquivos
```
Copie a pasta "informa-igreja" para:
C:\xampp\htdocs\informa-igreja
```

#### Passo 2: Configurar ambiente
```bash
# Copiar arquivo de configuração
cp .env.example .env

# Editar .env com suas configurações
```

#### Passo 3: Criar banco de dados
1. Abra o phpMyAdmin: `http://localhost/phpmyadmin`
2. Clique em "Nova"
3. Digite o nome: `informa_igreja`
4. Clique em "Criar"

#### Passo 4: Importar schema
1. Selecione o banco `informa_igreja`
2. Clique na aba "SQL"
3. Cole o conteúdo do arquivo `database/schema.sql`
4. Clique em "Executar"

#### Passo 5: Importar dados iniciais
1. Repita o passo 4 com o arquivo `database/seeds/seed.sql`

---

## 4. Configuração

### Arquivo de Ambiente (.env)

Copie `.env.example` para `.env` e configure:

```env
# Aplicação
APP_NAME="Sua Igreja"
APP_URL="http://localhost/informa-igreja/public"
APP_ENV="development"
APP_DEBUG="true"

# Banco de Dados
DB_HOST="127.0.0.1"
DB_PORT="3306"
DB_DATABASE="informa_igreja"
DB_USERNAME="root"
DB_PASSWORD="sua_senha"
```

### Configurações Importantes

| Configuração | Descrição | Padrão |
|--------------|-----------|--------|
| APP_URL | URL base do sistema | http://localhost/informa-igreja/public |
| APP_DEBUG | Modo de depuração | true |
| DB_HOST | Host do banco | 127.0.0.1 |
| DB_DATABASE | Nome do banco | informa_igreja |

---

## 5. Primeiro Acesso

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

## 6. Painel Administrativo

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
| 🎵 | Músicas | Cadastro de músicas |
| 🎨 | Temas | Temas visuais |
| 📁 | Mídias | Biblioteca de arquivos |
| 📖 | Versículos | Versículos bíblicos |
| 🎬 | Apresentação | Controle ao vivo |
| 📝 | Escalas | Escalas de ministérios |
| 👥 | Ministérios | Gerenciar ministérios |
| 📰 | Notícias | Publicar notícias |
| 📜 | Histórico | Histórico de apresentações |
| 📊 | Relatórios | Estatísticas |
| ⚙️ | Configurações | Configurar sistema |
| 👤 | Usuários | Gerenciar usuários |

---

## 7. Gerenciando Avisos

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

## 8. Gerenciando Eventos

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

## 9. Sistema de Slides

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

## 10. Gerenciando Mídias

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

## 11. Versículos Bíblicos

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

## 12. Módulo de Músicas

### Cadastro de Músicas

1. Clique em **Músicas** no menu
2. Clique em **"Nova Música"**
3. Preencha:
   - **Título** (obrigatório)
   - **Artista**
   - **Álbum**
   - **Tonalidade** (ex: C, G, Am)
   - **BPM** (batidas por minuto)
   - **Grupo** (louvor, adoração, etc.)
   - **Letra** (obrigatório)
   - **Cifra** (opcional)
   - **Tema visual** (opcional)
4. Clique em **"Salvar"**

### Formato da Letra

Use o formato padrão com estrofes separadas por linha em branco:

```
[Refrão]
Jesus é o amor
Que nunca vai acabar

[Estrofe 1]
No início era o Verbo
E o Verbo estava com Deus
```

### Busca de Músicas

1. Use a barra de busca para encontrar músicas
2. Filtre por grupo ou artista
3. Clique em uma música para editar ou apresentar

### Favoritos

1. Clique na estrela ao lado da música
2. Acesse rapidamente suas músicas favoritas

---

## 13. Temas Visuais

### Criar um Tema

1. Clique em **Temas** no menu
2. Clique em **"Novo Tema"**
3. Configure:
   - **Nome** do tema
   - **Cor de fundo** (hexadecimal ou nome)
   - **Cor do texto**
   - **Cor do título**
   - **Fonte** (Arial, Verdana, etc.)
   - **Tamanho do título** (px)
   - **Tamanho do texto** (px)
   - **Imagem de fundo** (opcional)
   - **Vídeo de fundo** (opcional)
   - **Animação de entrada** (fade, slide, zoom)
   - **Alinhamento** (horizontal e vertical)
4. Clique em **"Salvar"**

### Aplicar Tema

1. Ao criar/editar uma música, selecione o tema
2. O tema será aplicado automaticamente na apresentação

### Pré-visualização

1. Na lista de temas, clique em **"Preview"**
2. Veja como o tema ficará na tela

---

## 14. Apresentação ao Vivo

### Acessar a Apresentação

1. Acesse: `http://localhost/informa-igreja/public/tv/presentation`
2. Ou clique em **"Apresentação"** no menu

### Controles de Teclado

| Tecla | Ação |
|-------|------|
| → ou Espaço | Próximo slide |
| ← | Slide anterior |
| F1 | Mostrar/ocultar controles |
| F2 | Mostrar/ocultar visão do palco |
| Escape | Tela cheia |

### Iniciar Apresentação

1. Selecione uma playlist
2. Clique em **"Play"** ou pressione Espaço
3. Navegue com as setas do teclado

### Trocar Tema em Tempo Real

1. Pressione F1 para mostrar controles
2. Selecione um novo tema
3. A mudança é instantânea

---

## 15. Controle Remoto

### Acessar o Controle

1. Acesse: `http://localhost/informa-igreja/public/admin/apresentacao/controle`
2. Use o navegador do celular

### Funcionalidades

- **Play/Pause** - Iniciar ou pausar apresentação
- **Próximo/Anterior** - Navegar entre slides
- **Selecionar Playlist** - Trocar de playlist
- **Buscar Versículo** - Exibir versículo na tela
- **Trocar Tema** - Alterar tema visual

### Conexão

O controle remoto se conecta via WebSocket para atualizações em tempo real.

---

## 16. Visão do Palco

### O que é

A Visão do Palco é um monitor de retorno para o palco, mostrando:

- Próxima música ou versículo
- Cronômetro
- Notas do operador

### Acessar

1. Na apresentação, pressione F2
2. Ou acesse: `http://localhost/informa-igreja/public/tv/stage-view`

### Configurar

1. Use um segundo monitor ou tablet
2. Posicione a janela no palco
3. Configure as informações exibidas

---

## 17. Escalas e Ministérios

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

## 18. Configurações da TV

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

## 19. Exibir na TV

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

### Apresentação Completa

Acesse: `http://localhost/informa-igreja/public/tv/presentation`

Esta é a tela de apresentação completa com:
- Transições animadas
- Fundos personalizados
- Controle remoto
- Visão do palco

---

## 20. Dúvidas Frequentes

### O sistema não abre no navegador

**Verifique:**
1. O XAMPP está rodando? (Apache e MySQL verde no painel)
2. A URL está correta?
3. O banco de dados foi criado?
4. O arquivo `.env` está configurado?

### Os slides não aparecem na TV

**Verifique:**
1. Os slides estão com status "Ativo"?
2. As datas de agendamento estão corretas?
3. A playlist está configurada?

### Erro de "Banco não encontrado"

**Solução:**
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

### Como cadastrar músicas

1. Vá em **Músicas**
2. Clique em **"Nova Música"**
3. Preencha título, artista e letra
4. Salve

### Como usar o controle remoto

1. Acesse `/admin/apresentacao/controle` no celular
2. Certifique-se de estar na mesma rede
3. Use os controles para navegar

### Como criar um tema visual

1. Vá em **Temas**
2. Clique em **"Novo Tema"**
3. Configure cores, fonte e fundo
4. Salve e aplique em uma música

---

## Suporte

Em caso de problemas:

1. Verifique se todos os pré-requisitos estão instalados
2. Consulte a seção de Dúvidas Frequentes
3. Verifique os logs em `C:\xampp\htdocs\informa-igreja\logs\`

---

**Versão do Tutorial:** 2.0.0  
**Última atualização:** 14/07/2026
