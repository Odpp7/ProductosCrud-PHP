<?php
session_start();
require_once 'conexion.php';

// Crear producto
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO productos (Nombre, Descripcion, Precio_Unitario, Stock, Proveedor, Categoria, Estado) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['nombre'],
        $_POST['descripcion'],
        $_POST['precio'],
        $_POST['stock'],
        $_POST['proveedor'],
        $_POST['categoria'],
        $_POST['estado']
    ]);
}

// Eliminar producto
if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $codigo = $_GET['codigo'];
    
    $stmt = $pdo->prepare("DELETE FROM productos WHERE Codigo = ?");
    $result = $stmt->execute([$codigo]);
}

// Actualizar producto
if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    parse_str(file_get_contents("php://input"), $_PUT);
    $id = $_GET['id']; // Obtener el ID del producto a editar
    $stmt = $pdo->prepare("UPDATE productos SET Nombre = ?, Descripcion = ?, Precio_Unitario = ?, Stock = ?, Proveedor = ?, Categoria = ?, Estado = ?  WHERE Codigo = ?");
    $stmt->execute([
        $_PUT['nombre'],
        $_PUT['descripcion'],
        $_PUT['precio'],
        $_PUT['stock'],
        $_PUT['proveedor'],
        $_PUT['categoria'],
        $_PUT['estado'],
        $id  // ← USAR EL ID PARA IDENTIFICAR QUÉ PRODUCTO EDITAR
    ]);
}
?>