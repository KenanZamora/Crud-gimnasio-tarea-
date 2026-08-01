<?php
require_once '../../bd/conexion.php';
session_start();

$nombres   = $_POST['nombre'];    
$apellidos = $_POST['apellido'];  
$telefono  = $_POST['telefono'];
$correo    = $_POST['email'];     
$membresia = $_POST['membresia'];     

// Variables para el tratamiento de archivos
$ruta_imagen_db = null;

if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $nombre_original = $_FILES['imagen']['name'];
    $extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
    
    // Generar un nombre único para evitar que imágenes duplicadas se sobrescriban
    $nuevo_nombre = uniqid("gym_", true) . "." . $extension;
    
    // Ruta física del servidor para mover el archivo temporal
    $directorio_destino = '../../public/uploads/';
    
    // Si la carpeta uploads no existe, la crea automáticamente
    if (!is_dir($directorio_destino)) {
        mkdir($directorio_destino, 0777, true);
    }
    
    $ruta_completa = $directorio_destino . $nuevo_nombre;
    
    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_completa)) {
        // Ruta relativa guardada en la base de datos para acceder desde el index.php
        $ruta_imagen_db = "uploads/" . $nuevo_nombre;
    }
}

try {
    // Se inserta la ruta de la imagen en lugar de las variables manuales anteriores
    $sql = "INSERT INTO contactos (nombres, apellidos, telefono, correo, direccion, imagen) 
            VALUES (?, ?, ?, ?, ?, ?)";
            
    $stmt = $conexion->prepare($sql);
    
    $stmt->execute([
        $nombres, 
        $apellidos, 
        $telefono, 
        $correo, 
        $membresia, // Se inserta bajo el mapeo que usa tu columna de dirección/membresía
        $ruta_imagen_db
    ]);
    
    $_SESSION['mensaje'] = "Miembro Guardado Correctamente";
    $_SESSION['tipo'] = "success";
} catch (PDOException $e) {
    $_SESSION['mensaje'] = "Error al Guardar el miembro: " . $e->getMessage();
    $_SESSION['tipo'] = "error";
}

header("Location: ../../public/index.php");
exit;
?>