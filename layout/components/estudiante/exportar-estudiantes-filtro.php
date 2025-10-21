<?php
require __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../../logica/clasesGenericas/ConectorBD.php'; // ✅ esta línea es clave
require_once __DIR__ . '/../../../logica/clases/Usuario.php';
require_once __DIR__ . '/../../../logica/clasesGenericas/Generalidades.php'; // ✅ esta línea es clave

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

@session_start();
if (!isset($_SESSION['usuario'])) {
    header('location:../../index.php?mensaje=Acceso no autorizado');
    exit();
}

// Construir consulta con filtros
$consulta = "rol_id=4";
if (!empty($_GET['identificacion'])) {
    $consulta .= " AND identificacion LIKE '%" . $_GET['identificacion'] . "%'";
}
if (!empty($_GET['nombres'])) {
    $consulta .= " AND nombres LIKE '%" . $_GET['nombres'] . "%'";
}
if (!empty($_GET['apellidos'])) {
    $consulta .= " AND apellidos LIKE '%" . $_GET['apellidos'] . "%'";
}
if (!empty($_GET['universidad'])) {
    $nombreU = $_GET['universidad'];
    $sql = "SELECT id FROM institucion_educativa WHERE nombre LIKE '%$nombreU%'";
    $result = ConectorBD::ejecutarQuery($sql);
    if ($result && count($result)) {
        $ids = array_column($result, 'id');
        $consulta .= " AND institucion_educativa_id IN (" . implode(',', $ids) . ")";
    } else {
        $consulta .= " AND 1=0"; // Sin resultados
    }
}

$listaUsuarios = Usuario::getListaEnObjetos($consulta, '');

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Estudiantes filtrados');

// Encabezados
$headers = [
    'Identificación', 'Nombres', 'Apellidos', 'Teléfono', 'Email',
    'Dirección', 'Universidad', 'Programa Académico', 'Estado'
];

$col = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($col . '1', $header);
    $col++;
}
// Datos
$row = 2;
foreach ($listaUsuarios as $usuario) {
    $sheet->setCellValue('A' . $row, $usuario->getIdentificacion());
    $sheet->setCellValue('B' . $row, $usuario->getNombres());
    $sheet->setCellValue('C' . $row, $usuario->getApellidos());
    $sheet->setCellValue('D' . $row, $usuario->getTelefono());
    $sheet->setCellValue('E' . $row, $usuario->getEmail());
    $sheet->setCellValue('F' . $row, $usuario->getDireccion());
    $sheet->setCellValue('G' . $row, $usuario->getInstitucionEducativaNombre());
    $sheet->setCellValue('H' . $row, $usuario->getPrograma_academico());
    $sheet->setCellValue('I' . $row, Generalidades::getEstadoUsuario($usuario->getEstado()));
    $row++;
}

// Descargar Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Estudiantes_Filtrados.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;