# 🔌 Todas as APIs do CUMULUS com Fetch

---

## 📋 Índice
1. **api_clima.php** — Buscar dados de clima
2. **api_chatbot.php** — Assistente IA
3. **search_proxy.php** — Buscar localização por nome
4. **adicionar_favorito.php** — Adicionar favorito
5. **editar_favorito.php** — Editar favorito
6. **remover_favorito.php** — Remover favorito

---

## 1️⃣ api_clima.php

### 🎯 O que faz
Retorna dados climáticos (temperatura, umidade, sensação, descrição do tempo) de uma localização específica.

### 📤 Como é chamado (fetch)
```javascript
fetch(`api_clima.php?lat=${lat}&lon=${lon}`)
    .then(response => response.json())
    .then(data => {
        if (data.ok) {
            const temp = data.data.current.main.temp;
            const humidity = data.data.current.main.humidity;
            console.log(`Temperatura: ${temp}°`);
        }
    })
```

### 📥 Parâmetros recebidos
- `lat` (float): Latitude da localização
- `lon` (float): Longitude da localização

### 📤 Retorna (JSON)
**Sucesso:**
```json
{
  "ok": true,
  "data": {
    "current": {
      "main": {
        "temp": 22.5,
        "feels_like": 21.8,
        "humidity": 75
      },
      "weather": [
        {
          "description": "Céu limpo"
        }
      ]
    },
    "unit": "C"
  }
}
```

**Erro:**
```json
{
  "ok": false,
  "error": "WEATHER_DOWN"
}
```

### 🔐 Segurança
- Nenhuma (pode ser chamado por qualquer um)
- Dados vêm de API pública (OpenWeatherMap)

---

## 2️⃣ api_chatbot.php

### 🎯 O que faz
Integra um assistente IA (Ollama ou OpenAI) que responde perguntas sobre clima.

### 📤 Como é chamado (fetch)
```javascript
fetch('api_chatbot.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        message: "Como está o clima em São Paulo?",
        model: "llama2"
    })
})
.then(r => r.json())
.then(data => {
    if (data.ok) {
        console.log("Resposta:", data.response);
        console.log("Tempo de resposta:", data.duration_ms, "ms");
    }
})
```

### 📥 Parâmetros recebidos (POST, JSON)
- `message` (string): Pergunta do usuário
- `model` (string): Modelo a usar (padrão: "llama2")

### 📤 Retorna (JSON)
**Sucesso (via Ollama):**
```json
{
  "ok": true,
  "response": "O clima em São Paulo hoje é parcialmente nublado com temperatura de 22°C...",
  "duration_ms": 1234,
  "source": "ollama"
}
```

**Sucesso (via OpenAI, fallback):**
```json
{
  "ok": true,
  "response": "O clima em São Paulo...",
  "duration_ms": 2500,
  "source": "openai"
}
```

**Erro:**
```json
{
  "ok": false,
  "error": "Missing message"
}
```

### 🔐 Segurança
- ✅ Requer login (`require_login()`)
- ✅ Apenas usuários autenticados podem usar o chatbot

### 🤖 Funcionamento
1. Tenta conectar ao **Ollama** (localhost:11434)
2. Se falhar, tenta **OpenAI** (fallback)
3. Retorna resposta com tempo de processamento

---

## 3️⃣ search_proxy.php

### 🎯 O que faz
Busca localidades por nome (ex: "São Paulo", "Paris") usando a API Nominatim (OpenStreetMap).

### 📤 Como é chamado (fetch)
```javascript
fetch(`search_proxy.php?query=${encodeURIComponent("São Paulo")}`)
    .then(r => r.json())
    .then(data => {
        // data é um array de resultados
        data.forEach(local => {
            console.log(`${local.name}: ${local.lat}, ${local.lon}`);
        });
    })
```

### 📥 Parâmetros recebidos
- `query` (string) ou `q` (string): Nome do local a buscar

### 📤 Retorna (JSON, array)
**Sucesso:**
```json
[
  {
    "place_id": 3092131,
    "lat": "-23.5505",
    "lon": "-46.6333",
    "display_name": "São Paulo, São Paulo, Brasil",
    "type": "administrative"
  },
  {
    "place_id": 3092456,
    "lat": "-23.6245",
    "lon": "-46.5550",
    "display_name": "São Paulo do Rio de Janeiro...",
    "type": "administrative"
  }
]
```

**Erro:**
```json
{
  "ok": false,
  "error": "MISSING_QUERY"
}
```

### 🔐 Segurança
- Nenhuma (qualquer um pode buscar)
- Dados vêm de API pública (Nominatim/OpenStreetMap)

---

## 4️⃣ adicionar_favorito.php

### 🎯 O que faz
Adiciona uma localização aos favoritos do usuário logado.

### 📤 Como é chamado (fetch)
```javascript
fetch('adicionar_favorito.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams({
        nome_local: "Minha Praia",
        lat: -23.55,
        lon: -46.63,
        apelido: "Favorito"
    })
})
.then(r => r.json())
.then(data => {
    if (data.ok) {
        alert("Favorito adicionado!");
        location.reload();
    } else {
        alert("Erro: " + data.error);
    }
})
```

### 📥 Parâmetros recebidos (POST)
- `nome_local` (string): Nome do local
- `lat` (float): Latitude
- `lon` (float): Longitude
- `apelido` (string, opcional): Apelido personalizado

### 📤 Retorna (JSON)
**Sucesso:**
```json
{
  "ok": true
}
```

**Erro (local já existe):**
```json
{
  "ok": false,
  "error": "ALREADY_EXISTS"
}
```

**Erro (dados incompletos):**
```json
{
  "ok": false,
  "error": "MISSING_PARAMS"
}
```

### 🔐 Segurança
- ✅ Requer login
- ✅ Verifica duplicação (mesmo local não pode ser adicionado 2x)
- ✅ Dados salvos no banco de dados

### 💾 Banco de dados
Insere na tabela `favoritos`:
```sql
INSERT INTO favoritos (usuario_id, nome_local, latitude, longitude, apelido)
VALUES (123, "Minha Praia", -23.55, -46.63, "Favorito")
```

---

## 5️⃣ editar_favorito.php

### 🎯 O que faz
Edita o apelido e a ordem de um favorito existente.

### 📤 Como é chamado (formulário POST, não fetch direto)
```html
<form method="POST" action="editar_favorito.php?id=5">
    <input type="text" name="apelido" value="Praia Legal">
    <input type="number" name="ordem" value="1">
    <button type="submit">Salvar</button>
</form>
```

### 📥 Parâmetros recebidos
- `id` (URL GET): ID do favorito a editar
- `apelido` (POST): Novo apelido (máx 60 caracteres)
- `ordem` (POST): Ordem de exibição (0-999999)

### 📤 Retorna
- Redireciona para `favoritos.php` com mensagem de sucesso/erro

### 🔐 Segurança
- ✅ Requer login
- ✅ Verifica propriedade (usuário só edita seus próprios favoritos)
- ✅ Valida tamanho do apelido e valor da ordem

### 💾 Banco de dados
Atualiza na tabela `favoritos`:
```sql
UPDATE favoritos SET apelido = "Praia Legal", ordem = 1 WHERE id = 5 AND usuario_id = 123
```

---

## 6️⃣ remover_favorito.php

### 🎯 O que faz
Remove um favorito do usuário logado.

### 📤 Como é chamado (link direto)
```html
<a href="remover_favorito.php?id=5">Remover</a>
```

### 📥 Parâmetros recebidos
- `id` (URL GET): ID do favorito a remover

### 📤 Retorna
- Redireciona para `home.php` (com ou sem sucesso)

### 🔐 Segurança
- ✅ Requer login
- ✅ Verifica propriedade (usuário só remove seus próprios favoritos)
- ✅ ID inválido redireciona sem deletar

### 💾 Banco de dados
Deleta na tabela `favoritos`:
```sql
DELETE FROM favoritos WHERE id = 5 AND usuario_id = 123
```

---

## 📊 Resumo Visual

| API | Método | Autenticação | Retorna | Uso |
|-----|--------|--------------|---------|-----|
| **api_clima.php** | GET | ❌ Não | JSON clima | Buscar temperatura, umidade |
| **api_chatbot.php** | POST | ✅ Sim | JSON resposta IA | Chat com assistente |
| **search_proxy.php** | GET | ❌ Não | JSON array | Buscar localidades |
| **adicionar_favorito.php** | POST | ✅ Sim | JSON ok/erro | Adicionar favorito |
| **editar_favorito.php** | POST | ✅ Sim | Redirect | Editar favorito |
| **remover_favorito.php** | GET | ✅ Sim | Redirect | Remover favorito |

---

## 🔄 Fluxo Completo (Exemplo Prático)

1. **Usuário acessa home.php** → Vê mapa
2. **Clica no mapa** → Chama `api_clima.php` (fetch GET)
3. **Mostra clima** → Pergunta "Salvar como favorito?"
4. **Usuário clica em salvar** → Chama `adicionar_favorito.php` (fetch POST)
5. **Favorito salvo** → Página recarrega
6. **Favorito aparece na sidebar**
7. **Usuário clica em editar** → Vai para `editar_favorito.php`
8. **Edita apelido e ordem** → Salva via POST
9. **Retorna para favoritos.php** → Lista atualizada
10. **Usuário clica em remover** → Vai para `remover_favorito.php`
11. **Favorito deletado** → Redireciona para home

---

## 🛡️ Resumo de Segurança

- ✅ Senhas com hash seguro
- ✅ Sessão verificada em APIs sensíveis
- ✅ Validação de dados (tipos, tamanho, range)
- ✅ Prevenção de SQL Injection (prepared statements)
- ✅ Propriedade verificada (usuário não mexe dados de outro)
- ✅ Codes HTTP apropriados (400, 405, 500, 502, etc.)

---

## 🚀 Próximos Passos

- Adicionar rate limiting (evitar spam)
- Adicionar logs de auditoria
- Implementar cache para clima (evitar chamadas repetidas)
- Adicionar validação de email
- Implementar 2FA (autenticação de dois fatores)

