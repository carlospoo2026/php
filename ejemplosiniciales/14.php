<?php


$numero = mt_rand(-2, 12);
$salida = "es mayor que cero";
if ($numero > 0) {
    $salida = 'es mayor que cero';
} else {
    $salida = "es menor que cero";
}
?>

<?= $salida ?>
<hr>