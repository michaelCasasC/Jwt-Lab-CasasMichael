<?php 
require_once 'vendor/autoload.php'; 
require_once 'config.php'; 
use Firebase\JWT\JWT; 
// Decirle al navegador que vamos a responder con JSON 
header('Content-Type: application/json');   
// Solo aceptar método POST 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { 
    http_response_code(405); 
    echo json_encode(['error' => 'Metodo no permitido. Usa POST.']); 
    exit(); 
} 
 
// Leer datos enviados en JSON 
$data = json_decode(file_get_contents('php://input'), true); 
 
// Verificar email y password 
if (!isset($data['email']) || !isset($data['password'])) { 
    http_response_code(400); 
    echo json_encode(['error' => 'Faltan email o password.']); 
    exit(); 
} 
 
// Usuarios de prueba 
$usuarios = [ 
    ['id' => 1, 'email' => 'admin@taller.com', 'password' => '1234', 'rol' => 
'admin'], 
    ['id' => 2, 'email' => 'usuario@taller.com', 'password' => 'abcd', 'rol' 
=> 'user'], 
    ['id' => 3, 'email' => 'editor@taller.com', 'password' => '4567', 'rol' => 
'editor']
]; 
 
// Buscar usuario 
$usuarioEncontrado = null; 
 
foreach ($usuarios as $user) { 
    if ( 
        $user['email'] === $data['email'] && 
        $user['password'] === $data['password'] 
    ) { 
        $usuarioEncontrado = $user; 
        break; 
    } 
} 
 
// Si no coincide 
if (!$usuarioEncontrado) { 
    http_response_code(401); 
    echo json_encode(['error' => 'Credenciales incorrectas.']); 
    exit(); 
} 
 
// Crear payload del token 
$payload = [ 
    'iss' => 'taller_jwt', 
    'iat' => time(), 
    'exp' => time() + JWT_EXPIRATION, 
    'user_id' => $usuarioEncontrado['id'], 
    'email' => $usuarioEncontrado['email'], 
    'rol' => $usuarioEncontrado['rol'], 
]; 
 
// Generar JWT 
$token = JWT::encode($payload, JWT_SECRET, JWT_ALGORITHM); 
 
// Respuesta 
echo json_encode([ 
    'mensaje' => 'Login exitoso!', 
    'token' => $token, 
    'expira' => date('Y-m-d H:i:s', $payload['exp']), 
]); 
?>