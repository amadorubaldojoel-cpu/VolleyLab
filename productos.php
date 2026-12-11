<?php
declare(strict_types=1);
require __DIR__ . '/conexion.php';

/* Devuelve los productos de la base de datos en JSON para VolleyLab.html */
header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = conectar();
    $productos = $pdo->query('SELECT * FROM productos ORDER BY categoria, subcategoria, nombre')->fetchAll();
    echo json_encode($productos, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'No se pudo conectar a la base de datos.']);
}
