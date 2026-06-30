# 📰 Portal de Notícias Estudantil
## Guia Completo de Instalação e Uso — XAMPP Windows

---

## 🗂 Estrutura de Arquivos

```
portal_estudantil/
│
├── index.php                  ← Página inicial (login + listagem de notícias)
│
├── config/
│   └── database.php           ← Classe Database (conexão PDO)
│
├── classes/
│   ├── Usuario.php            ← Classe Usuario (CRUD + autenticação)
│   └── Noticia.php            ← Classe Noticia (CRUD + likes + comentários)
│
├── pages/
│   ├── registrar.php          ← Cadastro de novo usuário
│   ├── portal.php             ← Área logada (gerenciar notícias e usuários)
│   ├── noticia.php            ← Leitura de notícia + likes + comentários
│   ├── editar.php             ← Editar notícia
│   ├── editar_perfil.php      ← Editar próprio perfil (REQUISITO NOVO)
│   ├── deletar.php            ← Excluir notícia
│   ├── deletar_usuario.php    ← Excluir usuário
│   ├── logout.php             ← Encerrar sessão
│   └── includes/
│       ├── header.php         ← Cabeçalho compartilhado
│       └── footer.php         ← Rodapé compartilhado
│
├── assets/
│   ├── css/style.css          ← Estilos do sistema
│   ├── js/main.js             ← Scripts (tabs, upload preview)
│   └── img/                   ← Imagens das notícias e avatares
│
└── banco_de_dados.sql         ← Script completo do banco
```

---

## 🗃 PASSO A PASSO — Banco de Dados

### Passo 1 — Iniciar o XAMPP
1. Abra o **XAMPP Control Panel**
2. Clique em **Start** no Apache
3. Clique em **Start** no MySQL

### Passo 2 — Abrir o phpMyAdmin
1. Abra o navegador
2. Acesse: **http://localhost/phpmyadmin**

### Passo 3 — Importar o banco de dados
**Opção A — Importar o arquivo SQL (mais fácil):**
1. Na coluna esquerda, clique em **"Novo"** (ou "New")
2. No menu superior clique em **"Importar"**
3. Clique em **"Escolher arquivo"** e selecione `banco_de_dados.sql`
4. Clique em **"Executar"** no final da página

**Opção B — Copiar e colar:**
1. Clique em **"SQL"** no menu superior
2. Abra o arquivo `banco_de_dados.sql` no Bloco de Notas
3. Copie todo o conteúdo (Ctrl+A, Ctrl+C)
4. Cole na caixa de texto do phpMyAdmin
5. Clique em **"Executar"**

### Passo 4 — Verificar as tabelas criadas
No painel esquerdo, clique em **bdcrud** e confirme que existem as tabelas:
- ✅ `usuarios`
- ✅ `noticias`
- ✅ `comentarios`
- ✅ `likes_noticia`

---

## ⚙️ PASSO A PASSO — Instalação do Projeto

### Passo 5 — Copiar o projeto
1. Copie a pasta `portal_estudantil` inteira
2. Cole dentro de: `C:\xampp\htdocs\`
3. O caminho final deve ser: `C:\xampp\htdocs\portal_estudantil\`

### Passo 6 — Acessar no navegador
Abra o navegador e acesse:
```
http://localhost/portal_estudantil/
```

---

## 🔑 Usuários de Teste

| Usuário       | E-mail               | Senha      |
|---------------|----------------------|------------|
| Administrador | admin@portal.com     | Admin@123  |
| Ana Souza     | ana@aluno.com        | Aluno@123  |

---

## 📋 Funcionalidades Implementadas

### ✅ CRUD Básico (Apostila CRUD)
- [x] Banco de dados `bdcrud` com tabela `usuarios`
- [x] Classe `Database` com conexão PDO
- [x] Classe `Usuario` com métodos CRUD completos
- [x] `index.php` — Login
- [x] `registrar.php` — Cadastro
- [x] `portal.php` — Listagem de usuários e notícias
- [x] `editar.php` — Edição de notícias
- [x] `deletar.php` — Exclusão
- [x] `logout.php` — Encerrar sessão

### ✅ Notícias (Portal Estudantil)
- [x] Tabela `noticias` com categorias
- [x] Listagem na página inicial com filtro por categoria
- [x] Página individual de leitura
- [x] Upload de imagem de capa
- [x] Contagem de views

### ✅ Comentários e Likes (REQUISITO OBRIGATÓRIO 1)
- [x] Tabela `comentarios` com FK para usuários e notícias
- [x] Tabela `likes_noticia` com restrição UNIQUE (um like por usuário)
- [x] **JOIN + COUNT** para exibir totais na listagem
- [x] Like via Fetch API (sem recarregar a página)
- [x] Toggle curtir/descurtir
- [x] Publicar e excluir próprios comentários

### ✅ Edição de Perfil (REQUISITO OBRIGATÓRIO 2)
- [x] Página `editar_perfil.php`
- [x] Alterar nome e bio
- [x] Upload de foto de perfil
- [x] Alterar senha (com verificação da senha atual)
- [x] **Segurança: usuário só altera o próprio perfil** (id da sessão)
- [x] Sessão atualizada automaticamente após edição

---

## 🔒 Segurança Implementada

- Senhas armazenadas com `password_hash()` (bcrypt)
- `password_verify()` para autenticação
- Prepared Statements PDO em todas as queries (proteção SQL Injection)
- `htmlspecialchars()` em todas as saídas (proteção XSS)
- `filter_input()` para sanitização de entradas
- Proteção de rotas: páginas internas redirecionam se não logado
- Usuário só pode editar/deletar o próprio perfil

---

## ❓ Problemas Comuns

**"Erro de conexão com o banco"**
→ Verifique se o MySQL está rodando no XAMPP
→ Verifique se o banco `bdcrud` foi criado
→ Em `config/database.php`, confirme usuário/senha (padrão: root / sem senha)

**Página em branco**
→ Verifique se o Apache está rodando
→ Acesse `http://localhost/phpmyadmin` — se abrir, o Apache está OK

