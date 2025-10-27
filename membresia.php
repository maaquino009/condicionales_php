<?php

$nombre = $_POST['nombre'];
$documento = $_POST['documento'];
$membresia = $_POST['membresia'];
$monto = $_POST['monto'];


$descuento =0;


if($membresia == 'oro'){

    $descuento = 0.20;
}elseif($membresia == 'plata'){
    $descuento = 0.10;

}else{
    $descuento =0.00;
}

$total = $monto - ($monto * $descuento);


echo "<h2> Resultado del calculo </h2>";
echo "Cliente: $nombre <br>";
echo "DPI: $documento <br>";
echo "Membresia $membresia <br>";
echo "Monto origional: $monto <br>";
echo "Descuento : " . ($descuento * 100) . "<br>";
echo "<strong> total a Pagar $total</strong>";




?>