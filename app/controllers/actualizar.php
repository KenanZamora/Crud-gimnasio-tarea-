<?php
require_once __DIR__ . '/../../bd/conexion.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $membresia = $_POST['membresia'];
    $fecha_ingreso = $_POST['fecha_ingreso'];
    $foto = $_POST['foto']; 

    try {
        $sql = "UPDATE contactos SET 
                    nombres = :nombres, 
                    apellidos = :apellidos, 
                    telefono = :telefono, 
                    correo = :correo, 
                    membresia = :membresia, 
                    fecha_ingreso = :fecha_ingreso, 
                    foto = :foto 
                WHERE id = :id";
                
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':nombres'       => $nombre,
            ':apellidos'     => $apellido,
            ':telefono'      => $telefono,
            ':correo'        => $correo,
            ':membresia'     => $membresia,
            ':fecha_ingreso' => $fecha_ingreso,
            ':foto'          => $foto,
            ':id'            => $id
        ]);

        $_SESSION['mensaje'] = "Miembro actualizado correctamente.";
        $_SESSION['tipo'] = "success";
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = "Error al actualizar el miembro: " . $e->getMessage();
        $_SESSION['tipo'] = "error";
    }
}

header("Location: ../../public/index.php");
exit();