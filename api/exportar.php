<?php
// TODO: consultar productos con su categoría y devolver JSON.
// Usa header('Content-Type: application/json; charset=utf-8') y json_encode().
declare(strict_types=1);

require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/inventario.php';

// La respuesta es JSON, no HTML
header('Content-Type: application/json; charset=utf-8');

// El presionar el boton de descargar para exportar el registro. Se pone un nombre por defecto con inventario_ y la fecha
if (isset($_GET['descargar'])) {
    header('Content-Disposition: attachment; filename="inventario_' . date('Y-m-d') . '.json"');
}

try {
    $pdo = db();
    $productos = consultarProductos($pdo);  

    //Dejar solo los campos solicitados en el README y con su tipo correcto
    $inventario = array_map(fn(array $p) => [
        'codigo' => $p['codigo'],
        'nombre' => $p['nombre'],
        'categoria' => $p['categoria'],
        'stock' => (int) $p['stock'],
        'stock_minimo' => (int) $p['stock_minimo'],
        'precio' => (float) $p['precio'],
        'stock_bajo' => (int) $p['stock'] <= (int) $p['stock_minimo'],
    ], $productos);

    echo json_encode($inventario, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
?>