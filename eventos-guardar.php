<?php
header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = new PDO("mysql:dbname=academico;host=127.0.0.1", "lady", "utilizar", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Error de conexión: " . $e->getMessage()]);
    exit;
}

$accion = isset($_GET['accion']) ? $_GET['accion'] : 'leer';

try {
    switch ($accion) {

        /* =====================================================
           AGREGAR NUEVA RESERVA
        ====================================================== */
        case 'agregar':
            $title = trim($_POST['title'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $color = $_POST['color'] ?? '';
            $textColor = $_POST['textColor'] ?? '';
            $startRaw = $_POST['start'] ?? '';
            $endRaw = $_POST['end'] ?? '';

            // Nuevos campos
            $aula = $_POST['aula'] ?? '';
            $tiempo_horas = intval($_POST['tiempo_horas'] ?? 0);
            $docente = $_POST['docente'] ?? '';
            $estudiante = $_POST['estudiante'] ?? '';
            $semestre = $_POST['semestre'] ?? '';

            if ($title === '' || $startRaw === '' || $endRaw === '') {
                echo json_encode(["status" => "error", "message" => "Faltan datos obligatorios (título/fechas)."]);
                exit;
            }

            $startDt = new DateTime($startRaw);
            $endDt = new DateTime($endRaw);

            if ($endDt <= $startDt) {
                echo json_encode(["status" => "error", "message" => "La hora de fin debe ser mayor a la de inicio."]);
                exit;
            }

            $start = $startDt->format('Y-m-d H:i:s');
            $end = $endDt->format('Y-m-d H:i:s');

            // Validar solapamiento de aula
            $validar = $pdo->prepare("
                SELECT COUNT(*) FROM eventos
                WHERE aula = :aula AND (`start` < :end AND `end` > :start)
            ");
            $validar->execute(['aula' => $aula, 'start' => $start, 'end' => $end]);
            if ($validar->fetchColumn() > 0) {
                echo json_encode(["status" => "error", "message" => "El aula ya está reservada en ese horario."]);
                exit;
            }

            // 🔧 CORREGIDO: usar :tiempo_horas en lugar de :tiempo
            $insert = $pdo->prepare("
                INSERT INTO eventos 
                (title, aula, tiempo_horas, docente, estudiante, semestre, descripcion, color, textColor, `start`, `end`)
                VALUES 
                (:title, :aula, :tiempo_horas, :docente, :estudiante, :semestre, :descripcion, :color, :textColor, :start, :end)
            ");

            $ok = $insert->execute([
                'title' => $title,
                'aula' => $aula,
                'tiempo_horas' => $tiempo_horas,
                'docente' => $docente,
                'estudiante' => $estudiante,
                'semestre' => $semestre,
                'descripcion' => $descripcion,
                'color' => $color,
                'textColor' => $textColor,
                'start' => $start,
                'end' => $end
            ]);

            echo json_encode(["status" => $ok ? "ok" : "error", "message" => $ok ? "Reserva creada correctamente." : "Error al guardar."]);
            break;

        /* =====================================================
           MODIFICAR RESERVA
        ====================================================== */
        case 'modificar':
            $id = intval($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $color = $_POST['color'] ?? '';
            $textColor = $_POST['textColor'] ?? '';
            $startRaw = $_POST['start'] ?? '';
            $endRaw = $_POST['end'] ?? '';

            // Nuevos campos
            $aula = $_POST['aula'] ?? '';
            $tiempo_horas = intval($_POST['tiempo_horas'] ?? 0);
            $docente = $_POST['docente'] ?? '';
            $estudiante = $_POST['estudiante'] ?? '';
            $semestre = $_POST['semestre'] ?? '';

            if ($id <= 0 || $title === '' || $startRaw === '' || $endRaw === '') {
                echo json_encode(["status" => "error", "message" => "Datos incompletos para modificar."]);
                exit;
            }

            $startDt = new DateTime($startRaw);
            $endDt = new DateTime($endRaw);
            if ($endDt <= $startDt) {
                echo json_encode(["status" => "error", "message" => "La hora de fin debe ser mayor a la de inicio."]);
                exit;
            }

            $start = $startDt->format('Y-m-d H:i:s');
            $end = $endDt->format('Y-m-d H:i:s');

            $validar = $pdo->prepare("
                SELECT COUNT(*) FROM eventos
                WHERE aula = :aula AND (`start` < :end AND `end` > :start) AND id != :id
            ");
            $validar->execute(['aula' => $aula, 'start' => $start, 'end' => $end, 'id' => $id]);
            if ($validar->fetchColumn() > 0) {
                echo json_encode(["status" => "error", "message" => "El aula ya está reservada en ese horario."]);
                exit;
            }

            $update = $pdo->prepare("
                UPDATE eventos SET
                    title = :title,
                    aula = :aula,
                    tiempo_horas = :tiempo_horas,
                    docente = :docente,
                    estudiante = :estudiante,
                    semestre = :semestre,
                    descripcion = :descripcion,
                    color = :color,
                    textColor = :textColor,
                    `start` = :start,
                    `end` = :end
                WHERE id = :id
            ");
            $ok = $update->execute([
                'title' => $title,
                'aula' => $aula,
                'tiempo_horas' => $tiempo_horas,
                'docente' => $docente,
                'estudiante' => $estudiante,
                'semestre' => $semestre,
                'descripcion' => $descripcion,
                'color' => $color,
                'textColor' => $textColor,
                'start' => $start,
                'end' => $end,
                'id' => $id
            ]);

            echo json_encode(["status" => $ok ? "ok" : "error", "message" => $ok ? "Reserva modificada correctamente." : "No se pudo modificar."]);
            break;

        /* =====================================================
           ELIMINAR RESERVA
        ====================================================== */
        case 'eliminar':
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) {
                echo json_encode(["status" => "error", "message" => "ID inválido."]);
                exit;
            }
            $del = $pdo->prepare("DELETE FROM `eventos` WHERE ID = :ID");
            $ok = $del->execute(['ID' => $id]);
            echo json_encode(["status" => $ok ? "ok" : "error", "message" => $ok ? "Evento eliminado." : "No se pudo eliminar el evento."]);
            break;

        /* =====================================================
           LEER EVENTOS
        ====================================================== */
        default:
            $stmt = $pdo->query("SELECT * FROM `eventos`");
            $rows = $stmt->fetchAll();
            echo json_encode($rows);
            break;
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Excepción: " . $e->getMessage()]);
}
?>
