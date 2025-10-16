<?php

$conexion = new mysqli("localhost", "root", "200816mon", "productos");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['Nombre_P'] ?? '';
    $marca = $_POST['Marca'] ?? '';
    $precio = $_POST['Precio'] ?? '';

    if ($nombre === '' || $marca === '' || $precio === '') {
        die("Error: Faltan datos obligatorios.");
    }

    $nombre = $conexion->real_escape_string($nombre);
    $marca = $conexion->real_escape_string($marca);
    $precio = floatval($precio);

    $sql = "INSERT INTO productos (Nombre_P, Marca, Precio)
            VALUES ('$nombre', '$marca', $precio)";

    if ($conexion->query($sql) === TRUE) {
        echo "<script>alert(' Producto agregado correctamente');</script>";
        echo "<a href='formulario.php'>Ver productos</a>";
    } else {
        echo "<script>alert('Error al insertar: " . $conexion->error . "');</script>";
    }

} else {
    echo "Por favor, accede desde el formulario.";
}

$conexion->close();
?>
