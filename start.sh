#!/bin/bash

echo "=========================================="
echo "Iniciando API Anycar"
echo "=========================================="
echo ""

# Verifica se o PHP está instalado
if ! command -v php &> /dev/null; then
    echo "❌ PHP não está instalado!"
    echo "Instale o PHP 8.2 ou superior: https://www.php.net/downloads"
    exit 1
fi

# Verifica a versão do PHP
PHP_VERSION=$(php -r "echo PHP_VERSION;" | cut -d. -f1,2)
REQUIRED_VERSION="8.2"

if [ "$(printf '%s\n' "$REQUIRED_VERSION" "$PHP_VERSION" | sort -V | head -n1)" != "$REQUIRED_VERSION" ]; then
    echo "❌ PHP 8.2 ou superior é necessário!"
    echo "Versão atual: $PHP_VERSION"
    exit 1
fi

echo "✅ PHP encontrado: $(php -v | head -n1)"
echo ""

# Verifica se o Adianti está instalado
if [ ! -f "lib/adianti/init.php" ]; then
    echo "❌ Framework Adianti não encontrado!"
    echo ""
    echo "Por favor, instale o Adianti:"
    echo "1. Baixe de: https://www.adianti.com.br/"
    echo "2. Extraia e copie template/lib/adianti/ para lib/adianti/"
    echo "3. Execute este script novamente"
    exit 1
fi

echo "✅ Framework Adianti encontrado"
echo ""

# Cria diretório do banco se não existir
mkdir -p app/database

# Define o caminho do banco
DB_PATH="app/database/database.db"

# Verifica se o banco existe
if [ ! -f "$DB_PATH" ]; then
    echo "Criando banco de dados..."
    touch "$DB_PATH"
    chmod 666 "$DB_PATH"
    echo "✅ Banco criado: $DB_PATH"
fi

# Verifica se a tabela products existe
TABLE_EXISTS=$(php -r "
try {
    require 'init.php';
    TTransaction::open('database');
    \$conn = TTransaction::get();
    \$result = \$conn->query(\"SELECT name FROM sqlite_master WHERE type='table' AND name='products'\");
    echo \$result->fetch() ? '1' : '';
    TTransaction::close();
} catch (Exception \$e) {
    echo '';
}
" 2>/dev/null)

if [ -z "$TABLE_EXISTS" ]; then
    echo "Executando migration..."
    if php app/database/migrations/001_create_products_table.php 2>/dev/null; then
        echo "✅ Migration executada com sucesso!"
    else
        echo "⚠️ Erro na migration, tentando criar tabela diretamente..."
        sqlite3 "$DB_PATH" "CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            description VARCHAR(255) NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            stock INTEGER NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL
        );" && echo "✅ Tabela criada!"
    fi
else
    echo "✅ Tabela 'products' já existe"
fi

echo ""
echo "=========================================="
echo "Instalando dependências do Composer..."
echo "=========================================="

if [ -f "composer.json" ]; then
    if command -v composer &> /dev/null; then
        composer install --no-dev --optimize-autoloader 2>&1 | tail -5
    else
        echo "⚠️ Composer não encontrado. Instale: https://getcomposer.org/"
        echo "Ou execute: php -r \"copy('https://getcomposer.org/installer', 'composer-setup.php');\" && php composer-setup.php"
    fi
fi

echo ""
echo "=========================================="
echo "✅ API pronta para uso!"
echo "=========================================="
echo ""
echo "Iniciando servidor PHP na porta 8000..."
echo "API disponível em: http://localhost:8000"
echo ""
echo "Para parar o servidor, pressione Ctrl+C"
echo ""

# Inicia o servidor PHP
php -S localhost:8000
