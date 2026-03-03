# Estrutura do Projeto - API REST Anycar

## 📁 Organização do Código

Este projeto segue a arquitetura padrão do Framework Adianti, garantindo clareza e organização:

### Estrutura de Diretórios

```
.
├── app/
│   ├── config/                    # Configurações da aplicação
│   │   ├── application.php       # Configurações gerais
│   │   └── database.php          # Configuração do banco SQLite
│   │
│   ├── database/                  # Banco de dados SQLite
│   │   ├── database.db           # Arquivo do banco (INCLUÍDO na entrega)
│   │   └── migrations/            # Scripts de migração
│   │       └── 001_create_products_table.php
│   │
│   ├── model/                     # Models (Active Records)
│   │   └── Product.php           # Model do produto
│   │
│   └── service/                   # Serviços da aplicação
│       └── rest/                   # Serviços REST
│           ├── ProductRestService.php  # CRUD de produtos
│           └── LoginRestService.php    # Autenticação
│
├── lib/
│   └── adianti/                   # Framework Adianti
│
├── index.php                      # Entry point da aplicação
├── init.php                       # Bootstrap do Adianti
└── README.md                      # Documentação principal
```

## 🏗️ Arquitetura

### 1. Models (`app/model/`)
- **Product.php**: Model que representa a tabela `products`
- Herda de `TRecord` (Active Record do Adianti)
- Implementa validações no método `beforeStore()`
- Tratamento de erros com try-catch

### 2. Services (`app/service/rest/`)
- **ProductRestService**: Extende `AdiantiRecordService`
  - Herda automaticamente métodos CRUD (create, read, update, delete)
  - Configurado para usar o banco `database` e model `Product`
  
- **LoginRestService**: Implementa `AdiantiRestService`
  - Gera tokens JWT ou tokens simples
  - Valida credenciais (simplificado para teste)

### 3. Config (`app/config/`)
- **database.php**: Configuração do banco SQLite
  - Tipo: `sqlite`
  - Caminho: `app/database/database.db`
  
- **application.php**: Configurações gerais do Adianti

### 4. Entry Point (`index.php`)
- Detecta requisições REST
- Roteia para os serviços apropriados
- **Tratamento de erros robusto** em todos os endpoints
- Retorna respostas JSON padronizadas

## 🛡️ Tratamento de Erros

Todos os métodos da API possuem tratamento de erros com try-catch:

1. **index.php**: Try-catch em cada endpoint REST
2. **LoginRestService**: Try-catch no método `getToken()`
3. **Product Model**: Try-catch no método `beforeStore()`
4. **Códigos HTTP apropriados**: 200, 201, 400, 401, 404, 500

### Exemplo de Resposta de Erro:
```json
{
  "status": "error",
  "message": "Descrição do erro",
  "data": null
}
```

## 📦 Banco de Dados

- **Arquivo**: `app/database/database.db`
- **Status**: ✅ **INCLUÍDO na entrega** (não está no .gitignore)
- **Tabela**: `products` criada automaticamente via migration
- **Migration**: Executada automaticamente no primeiro start

## ✅ Checklist de Entrega

- [x] Código organizado nas pastas corretas do Adianti
- [x] Tratamento de erros com try-catch em todos os métodos
- [x] Arquivo .db incluído na entrega
- [x] Documentação completa
- [x] API testada e funcionando
