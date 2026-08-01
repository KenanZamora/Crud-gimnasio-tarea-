<?php
require_once __DIR__ . '/../bd/conexion.php';

$id = $_GET['id'];

$stmt = $conexion->prepare("SELECT * FROM contactos WHERE id = :id");
$stmt->execute([':id' => $id]);
$contacto = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Miembro</title>
    <link href="../src/output.css" rel="stylesheet">
</head>
<body class="min-h-screen p-6 bg-neutral-950 text-white">
    <div class="max-w-xl mx-auto bg-neutral-900 p-8 rounded-xl shadow-2xl border border-neutral-800">
        <h1 class="text-2xl font-bold text-purple-500 mb-6 text-center tracking-wide border-b border-neutral-800 pb-3">Editar Miembro</h1>
        
        <form action="../app/controllers/actualizar.php" method="post" class="space-y-4">
            <input type="hidden" name="id" value="<?php echo $contacto['id']; ?>">

            <div class="flex flex-col gap-1">
                <label for="nombre" class="text-sm font-semibold text-gray-300 tracking-wide">Nombre</label>
                <input type="text" name="nombre" id="nombre" value="<?php echo $contacto['nombres']; ?>" class="w-full bg-neutral-950 border border-neutral-700 rounded-lg p-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition duration-150" required>
            </div>

            <div class="flex flex-col gap-1">
                <label for="apellido" class="text-sm font-semibold text-gray-300 tracking-wide">Apellidos</label>
                <input type="text" name="apellido" id="apellido" value="<?php echo $contacto['apellidos']; ?>" class="w-full bg-neutral-950 border border-neutral-700 rounded-lg p-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition duration-150" required>
            </div>

            <div class="flex flex-col gap-1">
                <label for="telefono" class="text-sm font-semibold text-gray-300 tracking-wide">Teléfono</label>
                <input type="tel" name="telefono" id="telefono" value="<?php echo $contacto['telefono']; ?>" class="w-full bg-neutral-950 border border-neutral-700 rounded-lg p-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition duration-150" required>
            </div>

            <div class="flex flex-col gap-1">
                <label for="correo" class="text-sm font-semibold text-gray-300 tracking-wide">Correo Electrónico</label>
                <?php $emailValue = isset($contacto['correo']) ? $contacto['correo'] : ''; ?>
                <input type="email" name="correo" id="correo" value="<?php echo htmlspecialchars($emailValue); ?>" class="w-full bg-neutral-950 border border-neutral-700 rounded-lg p-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition duration-150" required>
            </div>

            <div class="flex flex-col gap-1">
                <label for="direccion" class="text-sm font-semibold text-gray-300 tracking-wide">Tipo de Membresía / Objetivos</label>
                <textarea name="direccion" id="direccion" rows="3" class="w-full bg-neutral-950 border border-neutral-700 rounded-lg p-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition duration-150" required><?php echo $contacto['direccion']; ?></textarea>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-purple-700 hover:bg-purple-800 text-white font-bold py-3 rounded-lg transition duration-200 shadow-lg tracking-wider">
                    Guardar Cambios
                </button>
            </div>
            
            <a href="../public/index.php" class="block text-center mt-4 text-gray-400 hover:text-white transition duration-150 hover:underline">Cancelar</a>
        </form>
    </div>
</body>
</html>