<?php
// Incluimos la conexión a la base de datos
require_once __DIR__ . '/../../bd/conexion.php';
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $sql = "DELETE FROM contactos WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':id' => $id]);

        $_SESSION['mensaje'] = "Miembro eliminado correctamente.";
        $_SESSION['tipo'] = "success";
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = "Error al eliminar el miembro: " . $e->getMessage();
        $_SESSION['tipo'] = "error";
    }
}

header("Location: ../../public/index.php");
exit();
?>