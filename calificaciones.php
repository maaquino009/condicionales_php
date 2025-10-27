<?php

    $nombre = $_POST['nombre'];
    $grado = $_POST['grado'];
    $materia = $_POST['materia'];
    $nota = $_POST['nota'];

    if ($nota >= 90) {
        $letra = "A";
    } elseif ($nota >= 80) {
        $letra = "B";
    } elseif ($nota >= 70) {
        $letra = "C";
    } elseif ($nota >= 60) {
        $letra = "D";
    } else {
        $letra = "F";
    }

    echo "<h2>Resultado</h2>";
    echo "Nombre: $nombre<br>";
    echo "Grado: $grado<br>";
    echo "Materia: $materia<br>";
    echo "Nota: $nota<br>";
    echo "Calificación: $letra<br>";
    echo "<br><a href='calificaciones.html'>Regresar</a>";


?>
