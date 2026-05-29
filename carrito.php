<?php
session_start();
require 'config/conexion.php';

$total = 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Carrito</title>

<link rel="stylesheet" href="estilos.css">

<style>

table{
    width:90%;
    margin:auto;
    border-collapse:collapse;
}

th,td{
    padding:15px;
    border:1px solid #ddd;
    text-align:center;
}

img{
    width:80px;
}

.total{
    width:90%;
    margin:auto;
    margin-top:20px;
    text-align:right;
}

.btn-paypal{
    background:#ffc439;
    padding:15px;
    border-radius:30px;
    text-decoration:none;
    color:black;
    font-weight:bold;
}

</style>

</head>
<body>

<h1 style="text-align:center;">
Carrito de Compras
</h1>

<table>

<tr>
<th>Imagen</th>
<th>Producto</th>
<th>Precio</th>
<th>Cantidad</th>
<th>Subtotal</th>
</tr>

<?php

if(isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])){

foreach($_SESSION['carrito'] as $item){

// VALIDAR QUE SEA ARRAY
if(is_array($item)){

$subtotal = $item['precio'] * $item['cantidad'];

$total += $subtotal;

?>

<tr>

<td>
<img src="<?php echo $item['imagen'] ?? 'https://via.placeholder.com/80'; ?>">
</td>

<td>
<?php echo $item['nombre']; ?>
</td>

<td>
$<?php echo number_format($item['precio'],2); ?>
</td>

<td>
<?php echo $item['cantidad']; ?>
</td>

<td>
$<?php echo number_format($subtotal,2); ?>
</td>

</tr>

<?php

}

}

}else{

?>

<tr>

<td colspan="5">
El carrito está vacío
</td>

</tr>

<?php
}
?>

</table>

<div class="total">

<h2>
Total: $<?php echo number_format($total,2); ?>
</h2>

<br>

<a href="pago.php" class="btn-paypal">
Pagar con PayPal
</a>

</div>

</body>
</html>