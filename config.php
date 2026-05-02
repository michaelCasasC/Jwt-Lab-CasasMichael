<?php 
// Clave secreta para firmar los JWT — Cámbiala por una muy larga y compleja 
define('JWT_SECRET', 'mi_super_clave_secreta_123_abc_xyz_2025!'); 
// Tiempo de vida del token (en segundos). 3600 = 1 hora 
define('JWT_EXPIRATION', 3600); 
// Algoritmo de cifrado 
define('JWT_ALGORITHM', 'HS256'); 
?> 
