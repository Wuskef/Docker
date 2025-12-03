<?php
    echo "<h1>¡Hola desde el Contenedor Docker!</h1>";
    $host = 'db'; 
    $db   = getenv('MYSQL_DATABASE');
    $user = getenv('MYSQL_USER');
    $pass = getenv('MYSQL_PASSWORD');
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
        echo "<p>✅ Conexión a la base de datos exitosa.</p>";
    } catch (PDOException $e) {
        echo "<p>❌ Error de conexión a la base de datos: " . $e->getMessage() . "</p>";
    }
?>