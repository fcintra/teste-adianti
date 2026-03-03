# API REST Anycar - Teste Técnico

API REST desenvolvida com Framework Adianti, utilizando SQLite como banco de dados e autenticação via token.

## 🚀 Início Rápido

### Pré-requisitos

1. **PHP 8.2 ou superior** instalado
2. **Composer** instalado (opcional, mas recomendado)
3. **Framework Adianti** instalado

### 1. Instalar Framework Adianti (Uma vez apenas)

**IMPORTANTE:** O Adianti não está disponível publicamente, então você precisa baixá-lo manualmente **UMA VEZ**:

1. Baixe o template do Adianti de: https://www.adianti.com.br/ (pode precisar de login)
2. Extraia o arquivo `adianti-template-*.zip`
3. Copie o conteúdo de `template/lib/adianti/` para `lib/adianti/` deste projeto
4. Verifique se `lib/adianti/init.php` existe

### 2. Instalar Dependências (se necessário)

```bash
composer install
```

### 3. Executar a API

```bash
chmod +x start.sh
./start.sh
```

O script irá:
- ✅ Verificar se o PHP está instalado
- ✅ Verificar se o Adianti está instalado
- ✅ Criar o banco de dados SQLite
- ✅ Executar as migrations
- ✅ Instalar dependências do Composer
- ✅ Iniciar o servidor PHP na porta 8000

A API estará disponível em: **http://localhost:8000**

**Para parar o servidor:** Pressione `Ctrl+C`

## 📋 Endpoints da API

### 1. Login (Obter Token)

```http
POST /login
Content-Type: application/json

{
  "username": "usuario",
  "password": "senha"
}
```

**Resposta:**
```json
{
  "status": "success",
  "message": "Login realizado com sucesso",
  "data": {
    "token": "abc123...",
    "token_type": "Bearer"
  }
}
```

### 2. Listar Produtos

```http
GET /registros
Authorization: Bearer {token}
```

**Resposta:**
```json
{
  "status": "success",
  "message": "Produtos listados com sucesso",
  "data": [
    {
      "id": 1,
      "description": "Produto 1",
      "price": 99.90,
      "stock": 10,
      "created_at": "2024-01-01 10:00:00"
    }
  ]
}
```

### 3. Criar Produto

```http
POST /registros
Authorization: Bearer {token}
Content-Type: application/json

{
  "description": "Novo Produto",
  "price": 149.90,
  "stock": 5
}
```

**Resposta:**
```json
{
  "status": "success",
  "message": "Produto criado com sucesso",
  "data": {
    "id": 2,
    "description": "Novo Produto",
    "price": 149.90,
    "stock": 5,
    "created_at": "2024-01-01 10:00:00"
  }
}
```

### 4. Atualizar Produto

```http
PUT /registros/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "description": "Produto Atualizado",
  "price": 199.90,
  "stock": 15
}
```

**Resposta:**
```json
{
  "status": "success",
  "message": "Produto atualizado com sucesso",
  "data": {
    "id": 1,
    "description": "Produto Atualizado",
    "price": 199.90,
    "stock": 15,
    "created_at": "2024-01-01 10:00:00"
  }
}
```

### 5. Deletar Produto

```http
DELETE /registros/{id}
Authorization: Bearer {token}
```

**Resposta:**
```json
{
  "status": "success",
  "message": "Produto removido com sucesso",
  "data": null
}
```

## 🧪 Testando a API

### Usando Postman

1. Importe o arquivo `Anycar_API.postman_collection.json` no Postman
2. Execute o endpoint `POST /login` para obter o token
3. Copie o token retornado
4. Configure o token no header `Authorization: Bearer {token}` nas outras requisições
5. Teste os endpoints de CRUD

### Usando cURL

```bash
# 1. Login
TOKEN=$(curl -s -X POST http://localhost:8000/login \
  -H "Content-Type: application/json" \
  -d '{"username":"usuario","password":"senha"}' \
  | jq -r '.data.token')

# 2. Listar produtos
curl -X GET http://localhost:8000/registros \
  -H "Authorization: Bearer $TOKEN"

# 3. Criar produto
curl -X POST http://localhost:8000/registros \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"description":"Produto Teste","price":99.90,"stock":10}'

# 4. Atualizar produto (ID=1)
curl -X PUT http://localhost:8000/registros/1 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"description":"Produto Atualizado","price":149.90,"stock":20}'

# 5. Deletar produto (ID=1)
curl -X DELETE http://localhost:8000/registros/1 \
  -H "Authorization: Bearer $TOKEN"
```

## 📁 Estrutura do Projeto

```
.
├── app/
│   ├── config/
│   │   └── database.php          # Configuração do banco SQLite
│   ├── database/
│   │   ├── database.db           # Banco de dados SQLite
│   │   └── migrations/
│   │       └── 001_create_products_table.php
│   ├── model/
│   │   └── Product.php           # Model do produto
│   └── service/
│       └── rest/
│           ├── ProductRestService.php  # Serviço REST de produtos
│           └── LoginRestService.php     # Serviço de autenticação
├── lib/
│   └── adianti/                   # Framework Adianti (instalar manualmente)
├── index.php                       # Entry point da aplicação
├── init.php                        # Bootstrap do Adianti
├── start.sh                        # Script de inicialização
└── README.md                       # Documentação
```

## 🛠️ Tecnologias Utilizadas

- **PHP 8.2+**
- **Framework Adianti 8.4**
- **SQLite**
- **Composer** (gerenciador de dependências)
- **Servidor PHP Built-in** (php -S)

## 📝 Notas

- O banco de dados SQLite é criado automaticamente em `app/database/database.db`
- A migration é executada automaticamente na primeira inicialização
- Tokens de autenticação são gerados via JWT (se disponível) ou token simples
- Todas as respostas seguem o padrão JSON: `{status, message, data}`

## 🛠️ Comandos Úteis

```bash
# Iniciar API
./start.sh

# Verificar se o PHP está instalado
php -v

# Verificar se o Composer está instalado
composer --version

# Instalar dependências manualmente
composer install

# Executar migration manualmente
php app/database/migrations/001_create_products_table.php
```

## 📄 Licença

Este projeto foi desenvolvido como teste técnico para Anycar.
