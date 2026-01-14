<?php
// Incluir el archivo de conexión a la base de datos
include 'conexion.php';

// --- 1. Verificar si se recibió el RUC a eliminar ---
if (isset($_GET['ruc']) && !empty($_GET['ruc'])) {
    
    // Obtener y sanitizar el RUC que viene por la URL (método GET)
    // Es crucial sanear los datos para evitar inyecciones SQL
    $ruc_a_eliminar = $conn->real_escape_string($_GET['ruc']);

    // --- 2. Construir la consulta SQL para eliminar ---
    $sql = "DELETE FROM proveedor WHERE ruc = '$ruc_a_eliminar'";

    // --- 3. Ejecutar la consulta ---
    if ($conn->query($sql) === TRUE) {
        
        // Verificar si se afectó alguna fila (si realmente se eliminó algo)
        if ($conn->affected_rows > 0) {
            echo "✅ Proveedor con RUC **$ruc_a_eliminar** eliminado exitosamente.";
        } else {
            echo "⚠️ No se encontró ningún proveedor con el RUC **$ruc_a_eliminar** para eliminar.";
        }
        
    } else {
        echo "❌ Error al intentar eliminar el proveedor: " . $conn->error;
    }

} else {
    echo "⚠️ Error: No se ha especificado el RUC del proveedor a eliminar.";
}

// --- 4. Cerrar la conexión ---
$conn->close();
?>