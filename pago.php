```php
<?php
session_start();

$total = 0;

if(isset($_SESSION['carrito'])){

foreach($_SESSION['carrito'] as $item){

if(is_array($item)){

$subtotal = $item['precio'] * $item['cantidad'];

$total += $subtotal;

}

}

}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PayPal Checkout</title>

<!-- SDK REAL PAYPAL -->
<script src="https://www.paypal.com/sdk/js?client-id=test&currency=USD"></script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fa;
    font-family:Arial;
}

.contenedor{
    width:450px;
    margin:auto;
    margin-top:50px;
    background:white;
    padding:35px;
    border-radius:15px;
    box-shadow:0px 0px 20px rgba(0,0,0,0.1);
}

.logo{
    width:120px;
    display:block;
    margin:auto;
    margin-bottom:20px;
}

.total{
    text-align:center;
    background:#f5f5f5;
    padding:15px;
    border-radius:10px;
    margin-bottom:25px;
}

</style>

</head>
<body>

<div class="contenedor">

<img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg"
class="logo">

<div class="total">

<h4>Total a pagar</h4>

<h2>
$<?php echo number_format($total,2); ?>
</h2>

</div>

<!-- BOTÓN REAL PAYPAL -->
<div id="paypal-button-container"></div>

</div>

<script>

paypal.Buttons({

style: {
layout: 'vertical',
color: 'gold',
shape: 'pill',
label: 'paypal'
},

createOrder: function(data, actions) {

return actions.order.create({

purchase_units: [{
amount: {
value: '<?php echo number_format($total,2); ?>'
}
}]

});

},

onApprove: function(data, actions) {

return actions.order.capture().then(function(details) {

window.location.href = "vaciar_carrito.php";

});

}

}).render('#paypal-button-container');

</script>

</body>
</html>
```
