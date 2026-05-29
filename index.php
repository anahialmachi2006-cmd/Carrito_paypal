<?php
session_start();
require 'config/conexion.php';

// VALIDAR CONEXIÓN
if (!isset($pdo)) {
    die("Error: conexión PDO no encontrada");
}

// Lógica para añadir al carrito
if (isset($_GET['agregar'])) {

    $id = intval($_GET['agregar']);

    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$id]);

    $producto = $stmt->fetch(PDO::FETCH_ASSOC);

    // VALIDAR SI EXISTE EL PRODUCTO
    if ($producto) {

        // VALIDAR STOCK
        if ($producto['stock'] > 0) {

            if (!isset($_SESSION['carrito'])) {
                $_SESSION['carrito'] = [];
            }

            $cantidad_actual = isset($_SESSION['carrito'][$id])
                ? $_SESSION['carrito'][$id]['cantidad']
                : 0;

            // VALIDAR NO SUPERAR STOCK
            if ($cantidad_actual < $producto['stock']) {

                if (isset($_SESSION['carrito'][$id])) {

                    $_SESSION['carrito'][$id]['cantidad']++;

                } else {

                    $_SESSION['carrito'][$id] = [
                        'id' => $producto['id'],
                        'nombre' => $producto['nombre'],
                        'precio' => $producto['precio'],
                        'cantidad' => 1
                    ];

                }

            }

        }

    } else {

        die("Producto no encontrado");

    }

    header('Location: index.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM productos");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>