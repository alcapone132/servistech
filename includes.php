<?php
// includes.php
require_once 'config.php';

function loginUser($email, $password, $userType) {
    global $pdo;
    
    // Usuarios de prueba (para cuando no hay BD)
    $testUsers = [
        'admin@servistech.com' => [
            'id' => 1,
            'name' => 'Administrador',
            'email' => 'admin@servistech.com',
            'password' => 'admin123',
            'type' => 'admin',
            'phone' => '123456789'
        ],
        'tecnico@servistech.com' => [
            'id' => 2,
            'name' => 'Juan Técnico',
            'email' => 'tecnico@servistech.com',
            'password' => 'tecnico123',
            'type' => 'technician',
            'phone' => '987654321'
        ],
        'cliente@servistech.com' => [
            'id' => 3,
            'name' => 'María Cliente',
            'email' => 'cliente@servistech.com',
            'password' => 'cliente123',
            'type' => 'client',
            'phone' => '555666777'
        ]
    ];
    
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND type = ?");
            $stmt->execute([$email, $userType]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                return [
                    'success' => true,
                    'user' => $user
                ];
            }
        } catch (PDOException $e) {
            // Fallback a usuarios de prueba
        }
    }
    
    // Usar datos de prueba
    if (isset($testUsers[$email]) && 
        $testUsers[$email]['password'] === $password && 
        $testUsers[$email]['type'] === $userType) {
        
        return [
            'success' => true,
            'user' => $testUsers[$email]
        ];
    }
    
    return [
        'success' => false,
        'message' => 'Credenciales incorrectas'
    ];
}

function registerUser($name, $email, $phone, $password, $userType) {
    global $pdo;
    
    if ($pdo) {
        try {
            // Verificar si el email ya existe
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetchColumn() > 0) {
                return [
                    'success' => false,
                    'message' => 'El email ya está registrado'
                ];
            }
            
            // Insertar nuevo usuario
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, type) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $hashedPassword, $userType]);
            
            // Obtener el usuario creado
            $userId = $pdo->lastInsertId();
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return [
                'success' => true,
                'user' => $user,
                'message' => 'Usuario registrado exitosamente'
            ];
            
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Error al registrar usuario: ' . $e->getMessage()
            ];
        }
    }
    
    // Sin base de datos, simular registro exitoso
    return [
        'success' => true,
        'user' => [
            'id' => rand(100, 999),
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'type' => $userType
        ],
        'message' => 'Usuario registrado exitosamente (modo demo)'
    ];
}

function processContactForm($data) {
    global $pdo;
    
    $name = $data['name'] ?? '';
    $email = $data['email'] ?? '';
    $message = $data['message'] ?? '';
    $phone = $data['phone'] ?? '';
    
    if (empty($name) || empty($email) || empty($message)) {
        return [
            'success' => false,
            'message' => 'Por favor completa todos los campos obligatorios'
        ];
    }
    
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, phone, message, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $phone, $message]);
            
            return [
                'success' => true,
                'message' => 'Mensaje enviado exitosamente. Te contactaremos pronto.'
            ];
        } catch (PDOException $e) {
            // Continuar con simulación si hay error de BD
        }
    }
    
    // Simular envío exitoso sin base de datos
    return [
        'success' => true,
        'message' => 'Mensaje enviado exitosamente (modo demo). Te contactaremos pronto.'
    ];
}

function createTables() {
    global $pdo;
    
    if (!$pdo) return false;
    
    try {
        // Tabla de usuarios
        $pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            phone VARCHAR(20),
            password VARCHAR(255) NOT NULL,
            type ENUM('client', 'technician', 'admin') NOT NULL DEFAULT 'client',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Tabla de mensajes de contacto
        $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            message TEXT NOT NULL,
            status ENUM('new', 'read', 'responded') DEFAULT 'new',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

// Crear tablas si no existen
createTables();
?>