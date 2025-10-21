<?php
@session_start();
if (!isset($_SESSION['usuario'])) header('location:../../index.php?mensaje=Acceso no autorizado');
$editar = $USUARIO->getRolId();
$lista = '';
$count = 1;

require_once 'logica/clases/RecepcionBiblioteca.php';
require_once 'logica/clases/InstitucionEducativa.php';

// Configuración de filtros
$filtro = '';
$parametros = [];

if (isset($_REQUEST['buscar'])) {
    $condiciones = [];
    
    if (!empty($_REQUEST['nombre_proyecto'])) {
        $condiciones[] = "nombre_proyecto LIKE ?";
        $parametros[] = '%'.$_REQUEST['nombre_proyecto'].'%';
    }

    if (!empty($_REQUEST['nombre_estudiantes'])) {
        $condiciones[] = "nombre_estudiantes LIKE ?";
        $parametros[] = '%'.$_REQUEST['nombre_estudiantes'].'%';
    }

    if (!empty($condiciones)) {
        $filtro = implode(' AND ', $condiciones);
    }
}

// Obtener lista de recepción de aulas
$listaRecepcionAulas = RecepcionBiblioteca::getListaEnObjetos($filtro, 'fecha_solicitud DESC', $parametros);

// Generar filas de la tabla
foreach ($listaRecepcionAulas as $item) {
    // Obtener nombre de la institución educativa
    $nombreInstitucion = 'No asignada';
    if ($item->getInstitucionEducativaId()) {
        $institucion = new InstitucionEducativa('id', $item->getInstitucionEducativaId());
        $nombreInstitucion = $institucion->getNombre();
    }
    $lista .= "<tr>";
    $lista .= '<th scope="row">' . $count . '</th>';
    $lista .= "<td class='as-text-uppercase as-text-left'>{$item->getNumero_computadores()}</td>";
    $lista .= "<td class='as-text-uppercase as-text-left'>{$item->getNombre_proyecto()}</td>";
    $lista .= "<td class='as-text-uppercase as-text-left'>{$item->getNumero_estudiantes()}</td>";
    $lista .= "<td class='as-text-uppercase as-text-left'>{$item->getNombre_estudiantes()}</td>";
    $lista .= "<td class='as-text-left'>$nombreInstitucion</td>";
    $lista .= "<td class='as-text-center'>{$item->getTiempoAsignado()} horas</td>";
    $lista .= "<td class='as-text-center'>" . substr($item->getHora_inicio(), 0, 5) . "</td>";
    $lista .= "<td class='as-text-center'>" . substr($item->getHora_fin(), 0, 5) . "</td>";
    $lista .= "<td class='as-text-center'>" . date('d/m/Y', strtotime($item->getFechaSolicitud())) . "</td>";
    $lista .= "<td class='as-text-center'>";
    if ($editar != 2) {
        $lista .= "<a class='as-edit' href='principal.php?CONTENIDO=layout/components/recepcion-biblioteca/form-recepcion-biblioteca.php&id={$item->getId()}'>" . Generalidades::getTooltip(1, '') . "</a>";
        $lista .= "<span class='as-trash' onClick='eliminar({$item->getId()})'>" . Generalidades::getTooltip(2, '') . "</span>";
    }
    $lista .= "</td>";
    $lista .= "</tr>";
    $count++;
}
?>

<div class="as-tab-content">
    <div class="as-tab-header" id="as-tab-header-click">
        <i class='fas fa-search'></i> Buscar recepción de biblioteca por filtros
    </div>
    <div class="as-tab-content-form">
        <div class="as-form-content">
            <form name="formulario" method="post" action="principal.php?CONTENIDO=layout/components/recepcion-biblioteca/lista-recepcion-biblioteca.php" autocomplete="off">
                <div class="as-form-margin">
                    <div class="as-form-fields">
                        <div class="as-form-input">
                            <label class="hide-label" for="nombre_proyecto">Nombre del Proyecto</label>
                            <input type="text" name="nombre_proyecto" id="nombre_proyecto" placeholder="Nombre del Proyecto" 
                                   value="<?= isset($_REQUEST['nombre_proyecto']) ? htmlspecialchars($_REQUEST['nombre_proyecto']) : '' ?>">
                        </div>
                    </div>
                    <div class="as-form-fields">
                        <div class="as-form-input">
                            <label class="hide-label" for="nombre_estudiantes">Nombre Estudiantes</label>
                            <input type="text" name="nombre_estudiantes" id="nombre_estudiantes" placeholder="Nombre Estudiantes"
                                   value="<?= isset($_REQUEST['nombre_estudiantes']) ? htmlspecialchars($_REQUEST['nombre_estudiantes']) : '' ?>">
                        </div>
                    </div>
                    <input type="hidden" name="buscar" value="buscar">
                    <div class="as-form-button">
                        <button class="as-color-btn-green" type="submit">
                            Buscar
                        </button>
                        <a class="as-color-btn-red" href="principal.php?CONTENIDO=layout/components/recepcion-biblioteca/lista-recepcion-biblioteca.php">
                            Limpiar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="as-layout-table">
    <div>
        <h3 class="as-title-table">LISTADO DE RECEPCIÓN DE BIBLIOTECA</h3>
        <div class="as-form-button-back">
            <a class="as-btn-back" href="principal.php?CONTENIDO=layout/components/recepcion-biblioteca/form-recepcion-biblioteca.php">Agregar</a>
        </div>
    </div>

    <div class="as-table-responsive">
        <table class="as-table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Número Computadores</th>
                    <th scope="col">Nombre Proyecto</th>
                    <th scope="col">Número Estudiantes</th>
                    <th scope="col">Nombre Estudiantes</th>
                    <th scope="col">Institución</th>
                    <th scope="col">Duración</th>
                    <th scope="col">Hora Inicio</th>
                    <th scope="col">Hora Fin</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Opciones</th>
                </tr>
            </thead>
            <tbody>
                <?= $lista ?>
            </tbody>
        </table>
    </div>
</div>
<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recepción de Aulas - Calendario Web</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"> 
    <script src="calendarioweb/js/jquery.min.js"></script>
    <script src="calendarioweb/js/moment.min.js"></script>
    <!--Full Calendar -->
    <link rel="stylesheet" href="calendarioweb/css/fullcalendar.min.css">
    <script src="calendarioweb/js/fullcalendar.min.js"></script>
    <script src="calendarioweb/js/es.js"></script>
    
    <link rel="stylesheet" href="calendarioweb/css/bootstrap-clockpicker.css">
    <script src="calendarioweb/js/jquery-clockpicker.min.js"></script>
     
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
    
    <style>
        /* Estilo adicional para el calendario */
        /* Contenedor principal */
        /* Fondo general */
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Contenedor del calendario */
        #CalendarioWeb {
            max-width: 1300px;   /* Más amplio */
            margin: 50px auto;
            padding: 25px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }

        /* Cabecera del calendario */
        .fc-toolbar.fc-header-toolbar {
            background-color: #1E73BE; /* Azul igual al del encabezado del rol */
            padding: 10px;
            border-radius: 8px 8px 0 0;
            color: white !important;
            margin-bottom: 0 !important;
        }
        
        /* Título del mes */
        .fc-toolbar-title {
            color: #fff;  /* Texto blanco para contraste */
            font-size: 20px;
            font-weight: bold;
        }

        /* Botones del calendario */
        .fc-button {
            background-color: #1565C0;  /* Azul un poco más oscuro */
            border: none;
            color: #fff;
            border-radius: 6px;
            padding: 6px 12px;
            transition: 0.2s ease;
        }
        .fc-button:hover {
            background-color: #0d47a1; /* Hover más oscuro */
        }
        .fc-button.fc-button-active {
            background-color: #0b3d91; /* Azul fuerte para botón activo */
            color: #fff;
        }

        /* Cabecera de días (lun, mar, mié...) */
        .fc-day-header {
            background: #e9ecef;
            font-weight: bold;
            font-size: 15px;
            padding: 10px 0;
            color: #495057;
        }

        /* Celdas del calendario */
        .fc-day {
            height: 120px !important;  /* Más alto */
        }
        .fc-day-number {
            font-weight: bold;
            font-size: 14px;
            color: #333;
        }

        /* Eventos */
        .fc-event {
            border-radius: 8px !important;
            padding: 4px 6px;
            font-size: 13px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            border: none !important;
        }
        .fc-event:hover {
            transform: scale(1.04);
            transition: 0.2s ease-in-out;
            cursor: pointer;
        }
        img[src*="logo"] {
            height: 80px;
            margin-top: 10px;
            margin-bottom: 10px;
        }
        .fc th{
            padding: 10px 0px;
            vertical-align: middle;
            background: #f2f2f2;
        }
        
        /* Fondo y bordes del modal */
        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        /* Encabezado */
        .modal-header {
            background: #1E73BE;
            color: white;
            border-radius: 12px 12px 0 0;
            border-bottom: none;
        }
        .modal-header h5 {
            font-weight: bold;
        }
        .modal-header .close {
            color: white;
            opacity: 1;
            font-size: 1.5rem;
        }

        /* Inputs */
        .form-control {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 10px;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            border-color: #6c63ff;
            box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.25);
        }

        /* Textarea */
        textarea.form-control {
            resize: none;
        }

        /* Input color */
        .form-control-color {
            height: 45px;
            padding: 2px;
            border-radius: 8px;
            cursor: pointer;
        }

        /* Botones */
        .modal-footer .btn {
            border-radius: 8px;
            padding: 8px 18px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        #btnAgregar {
            background: #28a745;
            border: none;
        }
        #btnAgregar:hover {
            background: #218838;
        }
        #btnModificar {
            background: #007bff;
            border: none;
        }
        #btnModificar:hover {
            background: #0069d9;
        }
        #btnEliminar {
            background: #dc3545;
            border: none;
        }
        #btnEliminar:hover {
            background: #c82333;
        }
        #btnCancelar, .btn-secondary {
            background: #6c757d;
            border: none;
        }
        #btnCancelar:hover, .btn-secondary:hover {
            background: #5a6268;
        }

        
    </style>
    
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col"></div>
            <div class="col-7"> <br/><br/> <div id="CalendarioWeb"></div></div>
            <div class="col"></div>
        </div>
    </div>    
<script>
   $(document).ready(function(){
       $('#CalendarioWeb').fullCalendar({
            header:{
               left:'today,prev,next',
               center:'title',
               right:'month,basicWeek,basicDay,agendaWeek,agendaDay'
            }, 
            defaultView: 'month',
            height: 'auto',
            contentHeight: 500,   // más alto
            editable:true,
            eventLimit: true,
            allDaySlot: false,
            slotDuration: '00:30:00',
            minTime: "07:00:00",
            maxTime: "21:00:00",
            dayClick:function(date,jsEvent,view){
                
                $('#btnAgregar').prop("disabled",false);
                $('#btnModificar').prop("disabled",true);
                $('#btnEliminar').prop("disabled",true);
                
                limpiarFormulario();
                $('#txtFecha').val(date.format());
                $("#ModalEventos").modal();
            },
            events:'./eventos-biblioteca.php',
           
            eventClick:function(calEvent,jsEvent,view){
                
                $('#btnAgregar').prop("disabled",true);
                $('#btnModificar').prop("disabled",false);
                $('#btnEliminar').prop("disabled",false);
                
                //h2
                $('#tituloEvento').html(calEvent.title);
                //Mostrar la información del evento en los inputs
                $('#txtDescripcion').val(calEvent.descripcion);
                $('#txtID').val(calEvent.id);
                $('#txtTitulo').val(calEvent.title);
                $('#txtColor').val(calEvent.color);
                
                  // Fecha
                let fechaInicio = moment(calEvent.start).format("YYYY-MM-DD");
                let horaInicio = moment(calEvent.start).format("HH:mm");
                let horaFin = moment(calEvent.end).format("HH:mm");

                $('#txtFecha').val(fechaInicio);
                $('#txtHoraInicio').val(horaInicio);
                $('#txtHoraFin').val(horaFin);

                $("#ModalEventos").modal();
            },
            editable:true,
            eventDrop:function(calEvent){
                $('#txtID').val(calEvent.id);
                $('#txtTitulo').val(calEvent.title);
                $('#txtColor').val(calEvent.color);
                $('#txtDescripcion').val(calEvent.descripcion);

                var fechaHora = calEvent.start.format().split("T");
                $('#txtFecha').val(fechaHora[0]);
                $('#txtHora').val(fechaHora[1]);

                RecolectarDatosGUI();
                EnviarInformacion('modificar',NuevoEvento,true);               
            }            
        });
    });
</script>

<!-- Modal(Agregar, Modificar, Eliminar) -->
<div class="modal fade" id="ModalEventos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloEvento"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <input type="hidden" id="txtID" name="txtID">
                <input type="hidden" id="txtFecha" name="txtFecha" />

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="txtTitulo"><strong>Título:</strong></label>
                        <input type="text" id="txtTitulo" class="form-control" placeholder="Escribe el título del evento">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="txtHoraInicio"><strong>Hora inicio:</strong></label>
                        <div class="input-group clockpicker" data-autoclose="true">
                            <input type="text" id="txtHoraInicio" value="08:00" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="txtHoraFin"><strong>Hora fin:</strong></label>
                        <div class="input-group clockpicker" data-autoclose="true">
                            <input type="text" id="txtHoraFin" value="09:00" class="form-control" />
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="txtDescripcion"><strong>Descripción del evento:</strong></label>
                    <textarea id="txtDescripcion" rows="3" class="form-control" placeholder="Escribe aquí los detalles..."></textarea>
                </div>

                <div class="form-group">
                    <label for="txtColor"><strong>Color:</strong></label>
                    <input type="color" value="#6c63ff" id="txtColor" class="form-control form-control-color">
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" id="btnAgregar" class="btn btn-success">➕ Agregar</button>
                <button type="button" id="btnModificar" class="btn btn-primary">✏️ Modificar</button>
                <button type="button" id="btnEliminar" class="btn btn-danger">🗑️ Borrar</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">❌ Cancelar</button>
            </div>

    </div>
</div>
<script>
var NuevoEvento;

    $('#btnAgregar').click(function(){
       RecolectarDatosGUI();
       EnviarInformacion('agregar',NuevoEvento);
    });
    
    $('#btnEliminar').click(function(){
       RecolectarDatosGUI();
       EnviarInformacion('eliminar',NuevoEvento);
    });

    $('#btnModificar').click(function(){
       RecolectarDatosGUI();
       EnviarInformacion('modificar',NuevoEvento);
    });
    
function RecolectarDatosGUI(){
    NuevoEvento= {
        id:$('#txtID').val(),
        title:$('#txtTitulo').val(),
        start:$('#txtFecha').val()+" "+$('#txtHoraInicio').val(),
        end:$('#txtFecha').val()+" "+$('#txtHoraFin').val(),
        color:$('#txtColor').val(),
        descripcion:$('#txtDescripcion').val(),
        textColor:"#FFFFFF"
    };  
}

function EnviarInformacion(accion,objEvento,modal){
    $.ajax({
        type:'POST',
        url:'./eventos-biblioteca.php?accion='+accion, 
        data:objEvento,
        success:function(msg){
            if(msg){
                $('#CalendarioWeb').fullCalendar('refetchEvents');
                if(!modal){
                    $("#ModalEventos").modal('toggle');
                }
            }  
        },
        error:function(){
            alert("Hay un error ..");
        }
    });       
}

$('.clockpicker').clockpicker();
function limpiarFormulario(){
    $('#txtID').val('');
    $('#txtTitulo').val('');
    $('#txtColor').val('');
    $('#txtDescripcion').val('');
}
</script>
<script type="text/javascript">
    const eliminar = (id) => {
        let respuesta = confirm("¿Está seguro de eliminar este registro?");
        if (respuesta) location = "principal.php?CONTENIDO=layout/components/recepcion-biblioteca/form-recepcion-biblioteca-action.php&accion=Eliminar&id=" + id;
    }

    const clickTabShowHidden = document.querySelector("#as-tab-header-click");
    clickTabShowHidden.addEventListener("click", () => {
        const contentTab = clickTabShowHidden.nextElementSibling;
        contentTab.classList.toggle("as-tab-content-form-show");
    });
</script>
</body>
</html>
