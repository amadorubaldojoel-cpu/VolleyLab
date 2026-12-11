<?php
declare(strict_types=1);
require __DIR__ . '/conexion.php';

/*
 * VolleyLab - Procesamiento de formularios
 *  - Inscripción: método POST, se guarda en la tabla "inscripciones".
 *  - Buscador de productos: método GET, consulta la tabla "productos".
 */

function escapar($valor): string {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

function mostrarPagina(string $titulo, array $datos): void {
    echo '<!doctype html><html lang="es"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>' . escapar($titulo) . ' | VolleyLab</title>';
    echo '<style>
        body{font-family:Calibri,Arial,sans-serif;background:#f3f5f8;color:#293241;
        margin:0;padding:30px;line-height:1.6}
        main{max-width:700px;margin:30px auto;background:#fff;padding:28px;
        border-radius:15px;box-shadow:0 5px 18px #203b6618}
        h1{color:#203b66} li{margin:10px 0}
        a{display:inline-block;margin-top:18px;padding:10px 16px;background:#f3d346;
        color:#303030;text-decoration:none;border-radius:8px;font-weight:bold}
    </style></head><body><main>';
    echo '<h1>' . escapar($titulo) . '</h1><ul>';
    foreach ($datos as $etiqueta => $valor) {
        echo '<li><strong>' . escapar($etiqueta) . ':</strong> ' . escapar($valor) . '</li>';
    }
    echo '</ul><a href="VolleyLab.html">Volver a VolleyLab</a>';
    echo '</main></body></html>';
}

$metodo = $_SERVER['REQUEST_METHOD'] ?? '';

/* ---------- Inscripción (POST) ---------- */
if ($metodo === 'POST' && ($_POST['tipo'] ?? '') === 'inscripcion') {
    $nombre      = trim($_POST['nombre'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $equipo      = trim($_POST['equipo'] ?? '');
    $posicion    = $_POST['posicion'] ?? '';
    $categoria   = $_POST['categoria'] ?? '';
    $comentarios = trim($_POST['comentarios'] ?? '');

    $posiciones = ['colocador', 'rematador', 'central', 'opuesto', 'libero'];
    $categorias = ['varonil', 'femenil', 'mixto'];

    if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || !in_array($posicion, $posiciones, true) || !in_array($categoria, $categorias, true)) {
        http_response_code(400);
        mostrarPagina('Datos de inscripción no válidos', [
            'Aviso' => 'Escribe tu nombre, un correo válido y selecciona posición y categoría.'
        ]);
        exit;
    }

    try {
        $pdo = conectar();
        $stmt = $pdo->prepare(
            'INSERT INTO inscripciones (nombre, email, equipo, posicion, categoria, comentarios)
             VALUES (:nombre, :email, :equipo, :posicion, :categoria, :comentarios)'
        );
        $stmt->execute([
            ':nombre' => $nombre, ':email' => $email,
            ':equipo' => $equipo !== '' ? $equipo : null,
            ':posicion' => $posicion, ':categoria' => $categoria,
            ':comentarios' => $comentarios !== '' ? $comentarios : null,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        mostrarPagina('Error del servidor', ['Aviso' => 'No se pudo guardar tu inscripción. Intenta más tarde.']);
        exit;
    }

    mostrarPagina('Inscripción recibida en VolleyLab', [
        'Nombre' => $nombre,
        'Correo electrónico' => $email,
        'Equipo o club' => $equipo !== '' ? $equipo : 'Sin equipo',
        'Posición' => $posicion,
        'Categoría' => $categoria,
        'Cursos de interés' => $comentarios,
        'Guardado en base de datos' => 'Sí',
        'Método utilizado' => 'POST'
    ]);
    exit;
}

/* ---------- Buscador de productos (GET) ---------- */
if ($metodo === 'GET' && ($_GET['tipo'] ?? '') === 'buscar') {
    $q = trim($_GET['q'] ?? '');

    if ($q === '') {
        http_response_code(400);
        mostrarPagina('Búsqueda vacía', ['Aviso' => 'Escribe el nombre de un producto, categoría o palabra clave.']);
        exit;
    }

    try {
        $pdo = conectar();
        $stmt = $pdo->prepare(
            'SELECT nombre, descripcion, categoria, subcategoria, precio, precio_oferta
             FROM productos
             WHERE nombre LIKE :q OR descripcion LIKE :q OR categoria LIKE :q OR subcategoria LIKE :q
             ORDER BY nombre'
        );
        $stmt->execute([':q' => '%' . $q . '%']);
        $filas = $stmt->fetchAll();
    } catch (PDOException $e) {
        http_response_code(500);
        mostrarPagina('Error del servidor', ['Aviso' => 'No se pudo realizar la búsqueda.']);
        exit;
    }

    $datos = [];
    foreach ($filas as $f) {
        $precio = $f['precio_oferta'] !== null
            ? '$' . $f['precio_oferta'] . ' MXN (antes $' . $f['precio'] . ')'
            : '$' . $f['precio'] . ' MXN';
        $datos[$f['nombre']] = $precio . ' · ' . $f['categoria'] . ' > ' . $f['subcategoria'] . ' — ' . $f['descripcion'];
    }
    if (!$datos) {
        $datos = ['Resultado' => 'No se encontraron productos para "' . $q . '".'];
    }
    $datos['Método utilizado'] = 'GET';

    mostrarPagina('Resultados para "' . $q . '" (' . count($filas) . ')', $datos);
    exit;
}

http_response_code(400);
mostrarPagina('No se recibió un formulario válido', [
    'Aviso' => 'Abre VolleyLab.html y envía uno de sus formularios.'
]);
