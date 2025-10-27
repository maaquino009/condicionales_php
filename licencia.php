<?php

    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];

    if ($edad < 16) {
        $mensaje = "No puede conducir.";
    } elseif ($edad >= 16 && $edad <= 17) {
        $mensaje = "Puede conducir con permiso especial.";
    } else {
        $mensaje = "Tiene derecho a licencia completa.";
    }

    echo "<h2>Resultado</h2>";
    echo "Nombre: $nombre<br>";
    echo "Edad: $edad<br>";
    echo "Tipo de permiso: $mensaje<br>";
    echo "<br><a href='licencia.html'>Regresar</a>";


?>
