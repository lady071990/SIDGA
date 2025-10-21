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

$listaUsuarios = Usuario::getListaEnObjetos('rol_id=2', '');

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Docentes');

// Encabezados
$headers = [
    'Identificación', 'Nombres', 'Apellidos', 'Teléfono', 'Email',
    'Dirección', 'Tipo Vinculación', 'Experiencia Laboral',
    'Certificación Postgrado', 'Fecha Certificación', 'Perfil Profesional',
    'Estado'
];

$column = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($column . '1', $header);
    $column++;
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
    $sheet->setCellValue('G' . $row, $usuario->getTipoVinculacion());
    $sheet->setCellValue('H' . $row, $usuario->getExperienciaLaboral());
    $sheet->setCellValue('I' . $row, $usuario->getCertificacionPostgrado() ? 'Sí' : 'No');
    $sheet->setCellValue('J' . $row, $usuario->getFechaCertificacion() ?: '-');
    $sheet->setCellValue('K' . $row, $usuario->getPerfilProfesional());
    $sheet->setCellValue('L' . $row, Generalidades::getEstadoUsuario($usuario->getEstado()));
    $row++;
}

// Descargar Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Listado_Docentes.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;