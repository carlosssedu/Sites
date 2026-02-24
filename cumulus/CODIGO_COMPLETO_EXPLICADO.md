# 📚 Documentação Completa do CUMULUS - Código, Fluxos e Explicações

---

## 📋 Índice

1. [Configuração e Conexão](#1-configuração-e-conexão)
2. [Autenticação e Sessão](#2-autenticação-e-sessão)
3. [Internacionalização (Tradução)](#3-internacionalização-tradução)
4. [Funções de Segurança](#4-funções-de-segurança-importantes)
5. [Fluxo de Login](#5-fluxo-de-login)
6. [Fluxo de Cadastro](#6-fluxo-de-cadastro)
7. [Fluxo de Favoritos](#7-fluxo-de-favoritos)
8. [Banco de Dados](#8-banco-de-dados)

---

# 1. Configuração e Conexão

## config.php

```php
<?php
// Configurações do Banco de Dados
$dbHost = '127.0.0.1:3306';        // Endereço do servidor MySQL
$dbUsername = 'root';              // Usuário do banco
$dbPassword = 'ce250706';          // Senha do banco
$dbName = 'cumulus';               // Nome do banco de dados

// Conexão com o Banco de Dados
$mysqli = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

// Verifica a conexão
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Define o charset para UTF-8 (aceita acentos, ç, etc)
$mysqli->set_charset("utf8mb4");
?>
```

### 🔍 O que cada linha faz:

| Atributo | Explicação |
|----------|-----------|
| `$dbHost` | Endereço IP e porta do servidor MySQL (localhost é 127.0.0.1) |
| `$dbUsername` | Usuário para acessar o banco (geralmente "root" em desenvolvimento) |
| `$dbPassword` | Senha do usuário |
| `$dbName` | Nome do banco onde os dados são armazenados |
| `new mysqli()` | Cria uma conexão com o banco usando a biblioteca MySQLi |
| `$mysqli->connect_error` | Verifica se houve erro na conexão |
| `set_charset("utf8mb4")` | Garante que textos com acentos e emojis funcionem corretamente |

### 📊 Fluxo:
```
App inicia
    ↓
config.php carregado
    ↓
Conecta ao MySQL
    ↓
Se conectado → continua
Se não conectado → mostra erro
```

---

# 2. Autenticação e Sessão

## check_login.php

```php
<?php
// check_login.php

// Se ainda não existe sessão, ela é iniciada
if (session_status() === PHP_SESSION_NONE) session_start();

/**
 * Garante que o usuário esteja autenticado.
 * Se não está logado, redireciona para login.php
 */
function require_login(): void {
  if (empty($_SESSION['usuario_id'])) {
    // Captura a URL atual
    $back = urlencode($_SERVER['REQUEST_URI'] ?? 'home.php');
    // Redireciona para login com parâmetro ?next= (volta depois do login)
    header("Location: login.php?next={$back}");
    exit;
  }
}

/**
 * Exige que o usuário seja admin
 */
function require_admin(): void {
  require_login();
  $role = $_SESSION['role'] ?? 'user';
  if ($role !== 'admin') {
    http_response_code(403); // Status HTTP 403 = Forbidden
    echo 'Acesso restrito.';
    exit;
  }
}

function get_user_id() {
    return $_SESSION['usuario_id'] ?? null;
}

function get_user_name() {
    return $_SESSION['usuario_nome'] ?? 'Usuário';
}

function get_user_role() {
    return $_SESSION['role'] ?? 'user';
}

function is_logged_in() {
    return !empty($_SESSION['usuario_id']);
}
?>
```

### 🔍 O que cada função faz:

| Função | O que faz | Retorna |
|--------|----------|---------|
| `require_login()` | Verifica se usuário está logado, se não redireciona para login | Nada (exit se não logado) |
| `require_admin()` | Verifica se usuário é admin | Nada (403 se não for admin) |
| `get_user_id()` | Retorna ID do usuário logado | INT ou NULL |
| `get_user_name()` | Retorna nome do usuário logado | STRING |
| `get_user_role()` | Retorna tipo de conta (admin/user) | STRING |
| `is_logged_in()` | Verifica se tem sessão ativa | BOOLEAN (true/false) |

### 🔐 Segurança - $_SESSION

```php
// $_SESSION é um array global que armazena dados da sessão do usuário
$_SESSION['usuario_id'] = 123;    // ID único do usuário
$_SESSION['usuario_nome'] = "João"; // Nome do usuário
$_SESSION['email'] = "joao@email.com"; // Email
$_SESSION['role'] = 'admin';      // Tipo de conta

// ⚠️ Dados da sessão são específicos de cada usuário
// Cada sessão é armazenada no servidor (arquivo ou banco)
```

### 📊 Fluxo de Proteção:
```
Página tenta carregar
    ↓
require_login() é chamada
    ↓
├─ $_SESSION['usuario_id'] existe?
│   ├─ SIM → Continua página
│   └─ NÃO → Redireciona para login.php
```

---

# 3. Internacionalização (Tradução)

## lib/i18n.php

```php
<?php
// lib/i18n.php
// Sistema de tradução (pt, en, es)

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

// Função para carregar arquivo de idioma
function load_lang_into_global() {
    global $lang;
    if (isset($lang) && is_array($lang)) return;

    // Obtém idioma da sessão (padrão: português)
    $idioma = 'pt';
    if (isset($_SESSION['idioma'])) {
        $idioma = $_SESSION['idioma'];
    }

    // Carrega arquivo do idioma
    $langFile = __DIR__ . '/../lang/' . $idioma . '.php';
    if (file_exists($langFile)) {
        $lang = require $langFile;
    } else {
        $lang = require __DIR__ . '/../lang/pt.php';
    }
}

// Função para traduzir texto
function t($key, $default = '') {
    global $lang;
    if (!isset($lang) || !is_array($lang)) {
        load_lang_into_global();
    }
    // Retorna tradução se existe, senão retorna valor padrão
    if (isset($lang[$key])) return $lang[$key];
    if ($default !== '') return $default;
    return $key;
}
?>
```

### 📖 Exemplo de uso:

```php
// Em qualquer página
echo t('profile_title', 'Meu Perfil');
// Se idioma = português, retorna "Meu Perfil"
// Se idioma = inglês, retorna "Profile"
// Se idioma = espanhol, retorna "Mi Perfil"
```

### Estrutura dos arquivos de idioma (lang/pt.php):

```php
<?php
return [
    "profile_title" => "Meu Perfil",
    "home_title" => "CUMULUS - Home",
    "favoritos" => "Favoritos",
    "alertas" => "Alertas",
    // ... mais chaves
];
?>
```

### 📊 Fluxo de Tradução:
```
echo t('favoritos', 'Favoritos')
    ↓
Verifica se arquivo de idioma está carregado
    ↓
Se não está, carrega arquivo baseado em $_SESSION['idioma']
    ↓
Se $_SESSION['idioma'] = 'pt' → carrega lang/pt.php
Se $_SESSION['idioma'] = 'en' → carrega lang/en.php
Se $_SESSION['idioma'] = 'es' → carrega lang/es.php
    ↓
Retorna a tradução ou o valor padrão
```

---

# 4. Funções de Segurança Importantes

## htmlspecialchars() - Prevenção de XSS (Cross-Site Scripting)

```php
// ❌ PERIGOSO - Código malicioso pode ser executado
$usuario_nome = "<script>alert('Hacked!')</script>";
echo "Olá " . $usuario_nome; // Script é executado!

// ✅ SEGURO - htmlspecialchars converte caracteres especiais
echo "Olá " . htmlspecialchars($usuario_nome);
// Resultado: Olá &lt;script&gt;alert('Hacked!')&lt;/script&gt;
// (aparece como texto, não é executado)
```

### 🔍 O que htmlspecialchars faz:

| Caractere | Convertido para | Propósito |
|-----------|-----------------|----------|
| `<` | `&lt;` | Impede execução de tags HTML |
| `>` | `&gt;` | Impede execução de tags HTML |
| `&` | `&amp;` | Impede manipulação de entidades |
| `"` | `&quot;` | Impede quebra de atributos |
| `'` | `&#039;` | Impede quebra de strings |

### Exemplo no código do CUMULUS:

```php
// Em perfil.php
echo htmlspecialchars($usuario['nome']);
// Se nome = "João Silva" → exibe "João Silva" (seguro)
// Se nome = "<img src=x onerror=alert('xss')>" → exibe como texto (seguro)
```

---

## Prepared Statements - Prevenção de SQL Injection

```php
// ❌ PERIGOSO - SQL Injection possível
$email = $_POST['email'];
$query = "SELECT * FROM usuarios WHERE email = '$email'";
// Se email = "' OR '1'='1" → seleciona TODOS os usuários!

// ✅ SEGURO - Prepared Statement
$stmt = $mysqli->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email); // "s" = string
$stmt->execute();
$result = $stmt->get_result();
```

### 🔍 Como funciona Prepared Statement:

```
1. Prepara a query com placeholders (?)
2. Faz bind dos valores com tipo especificado
3. Executa com segurança

Bind types:
- "s" = string
- "i" = integer
- "d" = double
- "b" = blob
```

### Exemplo completo:

```php
// Adicionar usuário com segurança
$nome = "João Silva";
$email = "joao@email.com";
$senha = password_hash("minha_senha", PASSWORD_DEFAULT);

$stmt = $mysqli->prepare(
    "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)"
);
$stmt->bind_param("sss", $nome, $email, $senha);
// "sss" = 3 strings
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "Usuário criado com sucesso!";
}
```

---

# 5. Fluxo de Login

## Diagrama Completo

```
┌─────────────────────────────────────────┐
│ 1. Usuário acessa login.php             │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│ 2. Formulário HTML com campos:          │
│    - Email                              │
│    - Senha                              │
└────────────┬────────────────────────────┘
             │ (Usuário digita e clica em "Entrar")
             │
             ▼
┌─────────────────────────────────────────┐
│ 3. POST para login.php                  │
│    $_POST['email'] = user@email.com    │
│    $_POST['senha'] = senha123          │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│ 4. Validação de dados                   │
│    - Email vazio?                       │
│    - Senha vazia?                       │
└────────────┬────────────────────────────┘
             │
      ┌──────┴──────┐
      │             │
      ▼             ▼
   ❌ ERRO      ✅ OK
   Mostra erro  Continua
      │             │
      └──────┬──────┘
             │
             ▼
┌─────────────────────────────────────────┐
│ 5. Busca usuário no banco de dados      │
│    SELECT * FROM usuarios               │
│    WHERE email = 'user@email.com'      │
└────────────┬────────────────────────────┘
             │
      ┌──────┴──────┐
      │             │
      ▼             ▼
   ❌ NÃO      ✅ SIM
   ENCONTRADO ENCONTRADO
   Erro        Continua
      │             │
      └──────┬──────┘
             │
             ▼
┌─────────────────────────────────────────┐
│ 6. Verifica senha com password_verify() │
│    password_verify(                     │
│      'senha123',                        │
│      '$2y$10$...(hash no BD)...'       │
│    )                                    │
└────────────┬────────────────────────────┘
             │
      ┌──────┴──────┐
      │             │
      ▼             ▼
   ❌ ERRADA    ✅ CORRETA
   Erro        Cria sessão
      │             │
      └──────┬──────┘
             │
             ▼
┌─────────────────────────────────────────┐
│ 7. Cria $_SESSION                       │
│    $_SESSION['usuario_id'] = 123        │
│    $_SESSION['usuario_nome'] = "João"   │
│    $_SESSION['email'] = "..."           │
│    $_SESSION['role'] = "user"           │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│ 8. Redireciona para home.php            │
│    header('Location: home.php');        │
└─────────────────────────────────────────┘
```

## Código de login.php

```php
<?php
require 'config.php';
require 'check_login.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    // Validação
    if (empty($email) || empty($senha)) {
        $erro = "Email e senha são obrigatórios.";
    } else {
        // Busca usuário no banco
        $stmt = $mysqli->prepare('SELECT id, nome, email, senha FROM usuarios WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Verifica se usuário existe E se senha está correta
        if ($user && password_verify($senha, $user['senha'])) {
            // Cria sessão
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'] ?? 'user';
            
            // Redireciona
            header('Location: home.php');
            exit;
        } else {
            $erro = "Email ou senha incorretos.";
        }
    }
}
?>
```

### 🔍 Funções importantes:

| Função | O que faz |
|--------|----------|
| `password_verify()` | Compara senha digitada com hash armazenado no BD |
| `password_hash()` | Converte senha em hash para armazenar seguramente |
| `$mysqli->prepare()` | Prepara query com segurança contra SQL Injection |
| `bind_param()` | Liga valores aos placeholders (?) |
| `execute()` | Executa a query no banco |

---

# 6. Fluxo de Cadastro

```
┌──────────────────────────┐
│ Usuário acessa cadastro  │
└────────────┬─────────────┘
             │
             ▼
┌──────────────────────────┐
│ Preenche formulário:     │
│ - Nome                   │
│ - Email                  │
│ - Senha                  │
│ - Repetir Senha          │
└────────────┬─────────────┘
             │
             ▼
┌──────────────────────────────────────────┐
│ Validações:                              │
│ - Senha e confirmação são iguais?       │
│ - Email válido?                          │
│ - Senha tem 6+ caracteres?               │
│ - Email já existe no BD?                 │
└────────────┬─────────────────────────────┘
             │
      ┌──────┴──────┐
      ▼             ▼
   ❌ ERRO      ✅ OK
      │             │
      └──────┬──────┘
             │
             ▼
┌──────────────────────────┐
│ Hash a senha             │
│ password_hash()          │
└────────────┬─────────────┘
             │
             ▼
┌──────────────────────────┐
│ Insere no BD:            │
│ INSERT INTO usuarios     │
│ (nome, email, senha)     │
│ VALUES (?, ?, ?)         │
└────────────┬─────────────┘
             │
             ▼
┌──────────────────────────┐
│ Sucesso! Redireciona     │
│ para login.php           │
└──────────────────────────┘
```

---

# 7. Fluxo de Favoritos

## Adicionar Favorito

```
┌─────────────────────────────┐
│ 1. Usuário clica no mapa    │
└────────────┬────────────────┘
             │
             ▼
┌─────────────────────────────┐
│ 2. JavaScript detecta click │
│    map.on('click', ...)     │
│    Captura lat/lon          │
└────────────┬────────────────┘
             │
             ▼
┌─────────────────────────────┐
│ 3. Chamada Fetch GET para   │
│    api_clima.php            │
│    ?lat=X&lon=Y             │
└────────────┬────────────────┘
             │
             ▼
┌─────────────────────────────┐
│ 4. Clima é exibido          │
│    Popup aparece no mapa    │
│    Botão "Salvar como       │
│    favorito"                │
└────────────┬────────────────┘
             │
             ▼
┌─────────────────────────────┐
│ 5. Usuário clica em Salvar  │
│    Prompt pede nome do local│
└────────────┬────────────────┘
             │
             ▼
┌─────────────────────────────────────┐
│ 6. Fetch POST para                  │
│    adicionar_favorito.php           │
│    Body:                            │
│    - nome_local: "Meu Local"        │
│    - lat: -23.55                    │
│    - lon: -46.63                    │
└────────────┬────────────────────────┘
             │
             ▼
┌──────────────────────────────┐
│ 7. Validação no servidor:    │
│    - Usuário logado?         │
│    - Dados completos?        │
│    - Já existe?              │
└────────────┬─────────────────┘
             │
      ┌──────┴──────┐
      ▼             ▼
   ❌ ERRO      ✅ OK
   JSON erro   Insere BD
      │             │
      └──────┬──────┘
             │
             ▼
┌──────────────────────────────┐
│ 8. INSERT INTO favoritos:    │
│    (usuario_id, nome_local,  │
│    latitude, longitude)      │
└────────────┬─────────────────┘
             │
             ▼
┌──────────────────────────────┐
│ 9. Retorna JSON              │
│    {"ok": true}              │
└────────────┬─────────────────┘
             │
             ▼
┌──────────────────────────────┐
│ 10. JavaScript recarrega     │
│     página                   │
│     Favorito aparece na      │
│     sidebar                  │
└──────────────────────────────┘
```

## Código JavaScript (home.php)

```javascript
// Quando o usuário clica no mapa
map.on('click', function(e) {
    const { lat, lng } = e.latlng;
    
    // 1. Busca clima
    fetch(`api_clima.php?lat=${lat}&lon=${lng}`)
        .then(r => r.json())
        .then(data => {
            if (data.ok) {
                // 2. Exibe clima
                showWeather(lat, lng);
                
                // 3. Cria marcador com popup
                let marker = L.marker([lat, lng]).addTo(map);
                marker.bindPopup(`
                    <button onclick="saveFavorite(${lat}, ${lng})">
                        Salvar como Favorito
                    </button>
                `).openPopup();
            }
        });
});

// Salva favorito
function saveFavorite(lat, lon) {
    const nome = prompt("Nome do local:");
    if (!nome) return;
    
    // 4. Fetch POST para adicionar_favorito.php
    fetch('adicionar_favorito.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            nome_local: nome,
            lat: lat,
            lon: lon
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.ok) {
            alert("Favorito adicionado!");
            location.reload(); // 5. Recarrega página
        } else {
            alert("Erro: " + data.error);
        }
    });
}
```

---

# 8. Banco de Dados

## Tabelas principais

### usuarios

```sql
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,           -- Armazena HASH, não senha
    role VARCHAR(20) DEFAULT 'user',       -- 'user' ou 'admin'
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### favoritos

```sql
CREATE TABLE favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nome_local VARCHAR(100) NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    apelido VARCHAR(60),
    ordem INT,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    UNIQUE KEY unique_location (usuario_id, latitude, longitude)
);
```

### alertas

```sql
CREATE TABLE alertas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    tipo_alerta VARCHAR(50),           -- temperatura, chuva, vento, umidade
    operador VARCHAR(2),               -- >=, <=, >, <, ==
    valor FLOAT,
    unidade VARCHAR(10),
    mensagem TEXT,
    ativo BOOLEAN DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
```

### historico_pesquisas

```sql
CREATE TABLE historico_pesquisas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    sucesso BOOLEAN,                   -- 1 = sucesso, 0 = erro
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
```

---

## Relacionamentos (Foreign Keys)

```
usuarios (1) ─── many (favoritos)
    ↑
    │ user_id FK
    │
    └─ Cada usuário pode ter múltiplos favoritos

usuarios (1) ─── many (alertas)
    ↑
    │ user_id FK
    │
    └─ Cada usuário pode ter múltiplos alertas

usuarios (1) ─── many (historico_pesquisas)
    ↑
    │ user_id FK
    │
    └─ Cada usuário tem histórico de pesquisas
```

### ON DELETE CASCADE

```php
FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE

// O que significa:
// Se um usuário é deletado, TODOS seus favoritos, alertas e histórico
// também são deletados automaticamente
```

---

## Queries Importantes

### Buscar usuário por email

```php
$stmt = $mysqli->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
```

### Inserir favorito

```php
$stmt = $mysqli->prepare(
    "INSERT INTO favoritos (usuario_id, nome_local, latitude, longitude)
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("isdd", $usuario_id, $nome, $lat, $lon);
$stmt->execute();
```

### Atualizar configuração de usuário

```php
$stmt = $mysqli->prepare(
    "UPDATE config_usuario SET idioma = ?, tema = ? WHERE usuario_id = ?"
);
$stmt->bind_param("ssi", $idioma, $tema, $usuario_id);
$stmt->execute();
```

### Deletar favorito

```php
$stmt = $mysqli->prepare(
    "DELETE FROM favoritos WHERE id = ? AND usuario_id = ?"
);
$stmt->bind_param("ii", $fav_id, $usuario_id);
$stmt->execute();
```

---

## Resumo de Atributos e Funções Importantes

| Item | Tipo | O que faz |
|------|------|----------|
| `htmlspecialchars()` | Função PHP | Converte caracteres especiais para evitar XSS |
| `password_hash()` | Função PHP | Cria hash seguro de senha |
| `password_verify()` | Função PHP | Compara senha com hash |
| `$_SESSION` | Array PHP | Armazena dados da sessão do usuário |
| `bind_param()` | Método MySQLi | Liga valores aos placeholders (?) |
| `prepared statement` | SQL | Query com placeholders, previne SQL Injection |
| `FOREIGN KEY` | SQL | Relaciona tabelas, garante integridade |
| `ON DELETE CASCADE` | SQL | Deleta registros relacionados automaticamente |
| `utf8mb4` | Charset | Aceita acentos, emojis, caracteres especiais |
| `AUTO_INCREMENT` | SQL | ID único que aumenta automaticamente |
| `UNIQUE KEY` | SQL | Garante que valores não se repitam |

---

## 🎓 Conclusão

O sistema CUMULUS funciona em camadas:

1. **Frontend** → HTML, CSS, JavaScript (home.php, perfil.php, etc)
2. **Backend** → PHP com lógica de negócios
3. **APIs** → Endpoints para requisições fetch
4. **Banco de Dados** → Armazena todos os dados
5. **Segurança** → Sessão, hash, prepared statements, htmlspecialchars

Todos trabalham juntos para criar um app completo e seguro!

