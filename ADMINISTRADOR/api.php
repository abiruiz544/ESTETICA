<?php

$host = "gateway01.us-west-2.prod.aws.tidbcloud.com "; 
$port = 4000; 
$dbname = "salon_belleza_db"; 
$username = "2vnigdUhE2wpafE.root"; 
$password = "tVFChDdPEZWD8sGE"; 

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success'=>false, 'error'=>'No fue posible conectar con TiDB. Revisa tus credenciales.'], JSON_UNESCAPED_UNICODE);
    exit;
}
?>