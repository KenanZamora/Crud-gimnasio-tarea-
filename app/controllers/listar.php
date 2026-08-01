<?php
require_once __DIR__ . '/../../bd/conexion.php';
try{
    $sql="SELECT * FROM contactos ORDER BY fecha_registro DESC";
    
    $stmt=$conexion->prepare($sql);


    $stmt->execute();
    $contactos=$stmt->fetchAll(PDO::FETCH_ASSOC);
}
catch(PDOException $e){
    die('Error al listar los miembros del gimnasio: '. $e->getMessage());
}
?>