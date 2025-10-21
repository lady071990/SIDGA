<?php
@session_start();
if (!isset($_SESSION['usuario'])) header('location:../../index.php?mensaje=Acceso no autorizado');
require_once(__DIR__ . '/logica/clasesGenericas/ConectorBD.php');

try {
    // Validación básica
    if (empty($_POST['tipo']) || empty($_POST['identificacion']) || empty($_POST['nombre']) || empty($_POST['correo'])) {
    throw new Exception("Faltan campos obligatorios para el registro.");
    }

    $tipo = trim($_POST['tipo']);
    $identificacion = trim($_POST['identificacion']);
    $nombreCompleto = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $telefono = $_POST['telefono'] ?? null;
    $programa_academico = $_POST['asignatura'] ?? null;

    // separar nombre y apellido (opcional)
    $partes = explode(' ', $nombreCompleto, 2);
    $nombres = $partes[0];
    $apellidos = $partes[1] ?? '';

    // Asignar rol automáticamente
    // Ajusta los IDs según tu tabla `roles`
    $rol_id = ($tipo === 'docente') ? 2 : 4;  // 3 = Docente, 4 = Estudiante
    $estado = 1; // activo por defecto

    // Verificar si ya existe un usuario con esa identificación
    $consulta = $pdo->prepare("SELECT id FROM usuario WHERE identificacion = ?");
    $consulta->execute([$identificacion]);
    if ($consulta->fetch()) {
        throw new Exception("Ya existe un usuario registrado con esta identificación.");
    }

    // Insertar nuevo usuario
    $sql = "INSERT INTO usuario 
        (identificacion, nombres, apellidos, telefono, email, direccion, rol_id, estado, programa_academico, tipo_estudiante)
        VALUES 
        (:identificacion, :nombres, :apellidos, :telefono, :email, '', :rol_id, :estado, :programa_academico, :tipo_estudiante)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':identificacion' => $identificacion,
        ':nombres' => $nombres,
        ':apellidos' => $apellidos,
        ':telefono' => $telefono,
        ':email' => $email,
        ':rol_id' => $rol_id,
        ':estado' => $estado,
        ':programa_academico' => $programa_academico,
        ':tipo_estudiante' => $tipo_estudiante
    ]);

    echo json_encode([
        'status' => 'success',
        'message' => 'Usuario registrado correctamente.'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>