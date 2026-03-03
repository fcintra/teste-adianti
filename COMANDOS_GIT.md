# 🚀 Comandos para Enviar ao GitHub

## Opção 1: Usar o Script Automático (Recomendado)

```bash
./deploy-github.sh
```

O script fará tudo automaticamente!

## Opção 2: Comandos Manuais

Execute os seguintes comandos no terminal:

```bash
# 1. Inicializar repositório Git (se ainda não foi feito)
git init

# 2. Adicionar o remote do GitHub
git remote add origin https://github.com/fcintra/teste-adianti.git

# 3. Adicionar todos os arquivos
git add .

# 4. Criar o commit inicial
git commit -m "Initial commit: API REST Anycar com Framework Adianti

- API REST completa com CRUD de produtos
- Autenticação via token JWT
- Banco de dados SQLite
- Tratamento de erros robusto
- Documentação completa
- Coleção Postman incluída"

# 5. Renomear branch para main
git branch -M main

# 6. Enviar para o GitHub
git push -u origin main
```

## ⚠️ Autenticação no GitHub

Se você receber um erro de autenticação, você pode:

### Opção A: Usar Personal Access Token
1. Vá em: https://github.com/settings/tokens
2. Crie um novo token com permissão `repo`
3. Use o token como senha quando solicitado

### Opção B: Usar SSH (Recomendado)
1. Gere uma chave SSH: `ssh-keygen -t ed25519 -C "seu-email@example.com"`
2. Adicione a chave ao GitHub: https://github.com/settings/keys
3. Altere o remote para SSH:
   ```bash
   git remote set-url origin git@github.com:fcintra/teste-adianti.git
   ```

## 📝 Verificar Status

```bash
# Ver status do repositório
git status

# Ver remotes configurados
git remote -v

# Ver histórico de commits
git log --oneline
```

## 🔄 Atualizar o Repositório

Após fazer alterações:

```bash
git add .
git commit -m "Descrição das alterações"
git push
```

## 📚 Links Úteis

- Repositório: https://github.com/fcintra/teste-adianti
- Documentação Git: https://git-scm.com/doc
- GitHub Docs: https://docs.github.com
