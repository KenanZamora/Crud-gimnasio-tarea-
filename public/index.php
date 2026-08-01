<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Gimnasio</title>
    <link href="../src/output.css?v=1.0" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen p-6 bg-neutral-950 text-white">

<?php
session_start();
require_once __DIR__ . '/../app/controllers/listar.php';
?>

<?php if(isset($_SESSION['mensaje'])): ?>
    <div class="p-4 mb-6 max-w-xl mx-auto rounded-lg text-center font-medium shadow-md border <?php echo ($_SESSION['tipo'] == "success") ? 'bg-purple-950/50 text-purple-400 border-purple-800' : 'bg-neutral-900/50 text-gray-400 border-neutral-700'; ?>">
        <?php echo $_SESSION['mensaje']; ?>
    </div>
    <?php
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo']);
endif; ?>

    <div class="max-w-xl mx-auto bg-neutral-900 p-8 rounded-xl shadow-2xl border border-neutral-800">
        <h1 class="text-2xl font-bold text-purple-500 mb-6 text-center tracking-wide border-b border-neutral-800 pb-3">Registrar Miembro</h1>
        
        <form action="../app/controllers/guardar.php" method="post" class="space-y-4" enctype="multipart/form-data">
            <div class="flex flex-col gap-1">
                <label for="nombre" class="text-sm font-semibold text-gray-300 tracking-wide">Nombre</label>
                <input type="text" name="nombre" id="nombre" required class="w-full bg-neutral-950 border border-neutral-700 rounded-lg p-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition duration-150">
            </div>

            <div class="flex flex-col gap-1">
                <label for="apellido" class="text-sm font-semibold text-gray-300 tracking-wide">Apellidos</label>
                <input type="text" name="apellido" id="apellido" required class="w-full bg-neutral-950 border border-neutral-700 rounded-lg p-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition duration-150">
            </div>

            <div class="flex flex-col gap-1">
                <label for="telefono" class="text-sm font-semibold text-gray-300 tracking-wide">Teléfono</label>
                <input type="tel" name="telefono" id="telefono" required class="w-full bg-neutral-950 border border-neutral-700 rounded-lg p-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition duration-150">
            </div>

            <div class="flex flex-col gap-1">
                <label for="email" class="text-sm font-semibold text-gray-300 tracking-wide">Correo Electrónico</label>
                <input type="email" name="email" id="email" required class="w-full bg-neutral-950 border border-neutral-700 rounded-lg p-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition duration-150">
            </div>

            <div class="flex flex-col gap-1">
                <label for="membresia" class="text-sm font-semibold text-gray-300 tracking-wide">Tipo de Membresía / Objetivos</label>
                <textarea name="membresia" id="membresia" rows="3" required class="w-full bg-neutral-950 border border-neutral-700 rounded-lg p-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition duration-150"></textarea>
            </div>

            <div class="flex flex-col items-center justify-center border-2 border-dashed border-neutral-700 hover:border-purple-500/50 p-5 rounded-lg cursor-pointer bg-neutral-950/50 hover:bg-neutral-950 transition-all">
                <label for="imagen" class="block w-full text-center text-sm font-semibold mb-2 text-purple-400 cursor-pointer">Foto de Perfil:</label>
                <input type="file" id="imagen" name="imagen" accept="image/*" class="text-sm text-neutral-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-700 file:text-white hover:file:bg-purple-600 cursor-pointer" required>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-purple-700 hover:bg-purple-800 text-white font-bold py-3 rounded-lg transition duration-200 shadow-lg tracking-wider cursor-pointer">
                    Guardar Miembro
                </button>
            </div>
        </form>
    </div>

    <div class="max-w-5xl mx-auto mt-12 bg-neutral-900 rounded-xl shadow-2xl border border-neutral-800 p-6">
        <h2 class="text-xl font-bold mb-6 text-purple-500 tracking-wide border-b border-neutral-800 pb-3">Listado de Miembros</h2>
        
        <?php if(empty($contactos)):?>
            <p class="text-center text-gray-400 py-6">No hay miembros registrados</p>
        <?php else:?>
        <div class="overflow-x-auto">
            <table class="w-full bg-neutral-900">
                <thead class="bg-neutral-950 text-purple-400 uppercase text-xs tracking-wider border-b border-neutral-800">
                    <tr>
                        <th class="p-3 text-center">Foto</th>
                        <th class="p-3 text-center">ID</th> 
                        <th class="p-3 text-left">Nombres</th>
                        <th class="p-3 text-left">Apellidos</th>
                        <th class="p-3 text-left">Teléfono</th>
                        <th class="p-3 text-left">Correo</th>
                        <th class="p-3 text-left">Membresía</th>
                        <th class="p-3 text-center">Fecha Ingreso</th>
                        <th class="p-3 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-neutral-950">
                    <?php foreach($contactos as$c): ?>
                    <tr class="hover:bg-neutral-950/50 transition duration-150">
                        <td class="p-3 whitespace-nowrap">
                            <?php if (!empty($c['imagen'])): ?>
                                <img src="<?= htmlspecialchars($c['imagen']); ?>" class="w-10 h-10 object-cover rounded-full mx-auto border-2 border-purple-500/40 shadow-md">
                            <?php else: ?>
                                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($c['nombres'] . ' ' .$c['apellidos']); ?>&background=7c3aed&color=fff&size=128&rounded=true" 
                                     class="w-10 h-10 rounded-full mx-auto border-2 border-neutral-700 shadow-md">
                            <?php endif; ?>
                        </td>
                        <td class="p-3 text-center font-medium text-gray-500"><?php echo $c['id']?></td>
                        <td class="p-3 font-semibold text-white"><?php echo $c['nombres']; ?></td>
                        <td class="p-3 text-gray-300"><?php echo $c['apellidos']; ?></td>
                        <td class="p-3 text-gray-300 whitespace-nowrap"><?php echo $c['telefono']; ?></td>
                        <td class="p-3 text-gray-300"><?php echo $c['correo']; ?></td>
                        <td class="p-3 text-gray-300 max-w-xs truncate"><?php echo $c['direccion'] ?? $c['membresia']; ?></td>
                        <td class="p-3 text-center text-gray-400 whitespace-nowrap"><?php echo $c['fecha_registro'] ?? $c['fecha_ingreso']; ?></td>
                        <td class="p-3 text-center whitespace-nowrap">
                            <div class="flex gap-3 justify-center">
                                <a href="editar.php?id=<?php echo $c['id']; ?>" class="text-purple-400 hover:text-purple-300 font-semibold transition duration-150">Editar</a>
                                <span class="text-neutral-700">|</span>
                                <a href="../app/controllers/eliminar.php?id=<?php echo $c['id']; ?>" 
                                   class="text-gray-400 hover:text-red-500 font-semibold transition duration-150" 
                                   onclick="return confirm('¿Estás seguro de eliminar este miembro?')">Eliminar</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

</body>
</html>