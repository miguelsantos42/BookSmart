<?php
require_once __DIR__ . '/connect.php';

$conn = getConnection();
if (!$conn) {
    die("Erro: Não foi possível conectar à base de dados.\n");
}

echo "=== Migração: Adicionar campos de perfil ===\n\n";

try {
    // Check if columns already exist
    $stmt = $conn->query("SHOW COLUMNS FROM users LIKE 'phone'");
    $phone_exists = $stmt->fetch();
    
    $stmt = $conn->query("SHOW COLUMNS FROM users LIKE 'address'");
    $address_exists = $stmt->fetch();
    
    $stmt = $conn->query("SHOW COLUMNS FROM users LIKE 'notes'");
    $notes_exists = $stmt->fetch();
    
    // Add phone column
    if (!$phone_exists) {
        $conn->exec("ALTER TABLE users ADD COLUMN phone VARCHAR(20) AFTER name");
        echo "✓ Campo 'phone' adicionado.\n";
    } else {
        echo "- Campo 'phone' já existe.\n";
    }
    
    // Add address column
    if (!$address_exists) {
        $conn->exec("ALTER TABLE users ADD COLUMN address TEXT AFTER phone");
        echo "✓ Campo 'address' adicionado.\n";
    } else {
        echo "- Campo 'address' já existe.\n";
    }
    
    // Add notes column
    if (!$notes_exists) {
        $conn->exec("ALTER TABLE users ADD COLUMN notes TEXT AFTER address");
        echo "✓ Campo 'notes' adicionado.\n";
    } else {
        echo "- Campo 'notes' já existe.\n";
    }
    
    echo "\n=== Migração concluída com sucesso! ===\n";
    
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage() . "\n";
    exit(1);
}
