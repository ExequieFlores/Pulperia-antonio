<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guardar Ventas</title>
</head>
<header>
    <img src="logo.jpg" width="250px" alt="Logo Pulpería Antonio">
    <h3>Lo que Necesites Aquí Está</h3>
</header>

 <nav class="menu">
    <a href="pulperia.html">Inicio</a>
    <a href="compra.html">Ofertas</a>
    <a href="mis-pedidos.html">Mis pedidos</a>
    <a href="sobre-nosotros.html">Sobre Nosotros</a>
    <a href="formulario.php">Compra aqui</a>
  </nav>
  <br>
<body><br><br>

    <link rel="stylesheet" href="style.css">
    
<form action="agregarproducto.php" method="post" accept-charset="UTF-8">
    <legend> Guardar Productos </legend> <br>

  <form action="agregarproducto.php" method="POST">
  <label>Nombre del producto:</label><br>
  <input type="text" name="Nombre_P" required><br><br>

  <label>Marca:</label><br>
  <input type="text" name="Marca" required><br><br>

  <label>Precio:</label><br>
  <input type="number" step="0.01" name="Precio" required><br><br>

  <button type="submit">Agregar producto</button>
</form>

<?php

$conec = new mysqli("localhost", "root", "200816mon", "productos");

if ($conec->connect_error) {
    die("Fallo al conectar a la base de datos: (" . $conec->connect_errno . ") " . $conec->connect_error);
}

$sql = "SELECT * FROM productos";
$result = $conec->query($sql);

if ($result && $result->num_rows > 0) {
    echo '<table border="1" width="60%">';
    echo '<tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Marca</th>
            <th>Precio</th>
          </tr>';

    while ($mostrar = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($mostrar['ID_codigo']) . '</td>';
        echo '<td>' . htmlspecialchars($mostrar['Nombre_P']) . '</td>';
        echo '<td>' . htmlspecialchars($mostrar['Marca']) . '</td>';
        echo '<td>' . htmlspecialchars($mostrar['Precio']) . '</td>';
        echo '</tr>';
    }

    echo '</table>';
} else {
    echo "No hay productos en la base de datos.";
}

$conec->close();
?>

