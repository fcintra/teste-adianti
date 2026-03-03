<?php
/**
 * Script de migração para criar a tabela products
 * 
 * Execute este script uma vez para criar a estrutura do banco de dados
 * php app/database/migrations/001_create_products_table.php
 */

// Define o caminho da aplicação
define('APPLICATION_NAME', 'app');
define('PATH', dirname(__FILE__) . '/../../..');
define('APPLICATION_PATH', PATH . '/' . APPLICATION_NAME);

// Inclui o autoload do Adianti
require_once PATH . '/init.php';

try {
    // Abre transação
    TTransaction::open('database');
    
    // Obtém a conexão
    $oConnection = TTransaction::get();
    
    // SQL para criar a tabela
    $sSql = "
        CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            description VARCHAR(255) NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            stock INTEGER NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL
        )
    ";
    
    // Executa o SQL
    $oConnection->exec($sSql);
    
    TTransaction::close();
    
    echo "Tabela 'products' criada com sucesso!\n";
    echo "Banco de dados: " . PATH . "/app/database/database.db\n";
} catch (Exception $oException) {
    TTransaction::rollback();
    echo "Erro ao criar tabela: " . $oException->getMessage() . "\n";
}
