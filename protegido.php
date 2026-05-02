<?php 
require_once 'verificar_jwt.php'; 
header('Content-Type: application/json'); 
// Verificar el token ANTES de mostrar cualquier dato 
// Si el token es inválido, la función termina el script automáticamente 
$datosUsuario = verificarToken(); 
// Si llegamos hasta aquí, el usuario está autenticado! 
echo json_encode([ 
    'mensaje'  => 'Bienvenido al area protegida!', 
    'usuario'  => $datosUsuario['email'], 
    'rol'      => $datosUsuario['rol'], 
    'accedido' => date('Y-m-d H:i:s'), 
    'datos_secretos' => [ 
        'info1' => 'Este es el contenido secreto solo para usuarios 
autenticados', 
        'info2' => 'Solo puedes ver esto porque tienes un JWT valido!', 
    ] 
]); 
?>