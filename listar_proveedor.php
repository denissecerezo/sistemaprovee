<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Proveedores</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h2 { color: #333; text-align: center; }
        table { width: 80%; border-collapse: collapse; margin: 25px auto; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; color: #555; }
        .btn-eliminar { color: red; text-decoration: none; font-weight: bold; }
        .btn-eliminar:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <h2>📋 Listado y Gestión de Proveedores</h2>
    
    <?php
    // Incluir el archivo de conexión
    include 'conexion.php';

    // --- 1. Consulta SQL para seleccionar todos los proveedores ---
    $sql = "SELECT ruc, nombre_proveedor, direccion, telefono FROM proveedor";
    $resultado = $conn->query($sql);

    // --- 2. Verificar si se encontraron resultados ---
    if ($resultado->num_rows > 0) {
        
        // Iniciar la tabla HTML
        echo "<table>";
        echo "<thead>";
        echo "<tr><th>RUC</th><th>Nombre</th><th>Dirección</th><th>Teléfono</th><th>Acciones</th></tr>";
        echo "</thead>";
        echo "<tbody>";

        // --- 3. Recorrer los resultados y generar filas de la tabla ---
        while($fila = $resultado->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($fila["ruc"]) . "</td>";
            echo "<td>" . htmlspecialchars($fila["nombre_proveedor"]) . "</td>";
            echo "<td>" . htmlspecialchars($fila["direccion"]) . "</td>";
            echo "<td>" . htmlspecialchars($fila["telefono"]) . "</td>";
            
            // --- Enlace de Eliminación ---
            // IMPORTANTE: Se usa JavaScript para pedir confirmación antes de eliminar.
            // Esto llama a 'eliminar_proveedor.php?ruc=...'
            echo '<td><a href="eliminar_proveedor.php?ruc=' . urlencode($fila["ruc"]) . '" 
                     class="btn-eliminar" 
                     onclick="return confirm(\'¿Estás seguro de que deseas eliminar al proveedor ' . addslashes($fila["nombre_proveedor"]) . '?\');">
                      Eliminar
                  </a></td>';
            echo "</tr>";
        }

        echo "</tbody>";
        echo "</table>";
        
    } else {
        echo "<p style='text-align: center; color: orange;'>⚠️ No hay proveedores registrados en la base de datos.</p>";
    }

    // --- 4. Cerrar la conexión ---
    $conn->close();
    ?>

</body>
</html>