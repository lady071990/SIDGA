<?php
@session_start();
if (!isset($_SESSION['usuario'])) header('location:../../index.php?mensaje=Acceso no autorizado');
require_once(__DIR__ . '/../../../logica/clasesGenericas/ConectorBD.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Recepción de Aulas - Calendario Web</title>

  <!-- Bootstrap 4 CSS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

  <!-- jQuery, Moment, FullCalendar, Clockpicker -->
  <script src="calendarioweb/js/jquery.min.js"></script>
  <script src="calendarioweb/js/moment.min.js"></script>
  <link rel="stylesheet" href="calendarioweb/css/fullcalendar.min.css">
  <script src="calendarioweb/js/fullcalendar.min.js"></script>
  <script src="calendarioweb/js/es.js"></script>
  <link rel="stylesheet" href="calendarioweb/css/bootstrap-clockpicker.css">
  <script src="calendarioweb/js/jquery-clockpicker.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>

  <style>
    /* --- Visual / Layout --- */
    body { background-color: #eef1f6; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
    .container-fluid { display:flex; justify-content:center; align-items:flex-start; gap:25px; padding:30px; flex-wrap:wrap; }

    /* Calendario */
    #CalendarioWeb { flex: 1.5; min-width:700px; background:#fff; border-radius:14px; box-shadow:0 4px 18px rgba(0,0,0,0.15); padding:20px; }
    .fc-toolbar.fc-header-toolbar { background-color:#1e73be; padding:10px 15px; border-radius:10px 10px 0 0; color:#fff; }
    .fc-toolbar-title { color:#fff; font-size:20px; font-weight:700; }
    .fc-button { background:#1565c0; border:none; color:#fff; border-radius:6px; padding:6px 12px; }
    .fc th { background:#f1f3f5; font-weight:600; }
    .fc-daygrid-event { overflow:hidden !important; border-radius:6px !important; margin:1px 0; font-size:13px; text-align:center; border:none !important; }
    .fc-daygrid-event:hover{ transform:scale(1.03); transition:0.2s; cursor:pointer; }
    .fc-daygrid-bg-harness, .fc-highlight{ display:none !important; background:transparent !important; }

    /* Botón Reservar */
    .btn-reservar-container {
      text-align: center;
      margin-bottom: 20px;
    }
    .btn-reservar {
      background: #28a745;
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }
    .btn-reservar:hover {
      background: #218838;
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(40, 167, 69, 0.4);
    }

    /* Formulario (lado derecho) - Oculto inicialmente */
    .formulario-reserva {
      flex:1;
      min-width:350px;
      background:#fff;
      border-radius:14px;
      box-shadow:0 4px 18px rgba(0,0,0,0.15);
      padding:25px;
      height:100%;
      display: none; /* Oculto por defecto */
      animation: fadeIn 0.3s ease-in-out;
    }
    .formulario-reserva.mostrar {
      display: block; /* Mostrar cuando tenga la clase 'mostrar' */
    }
    .card h5 { background:#1e73be; color:#fff; padding:10px; border-radius:8px; text-align:center; margin-bottom:20px; }
    .form-control { border-radius:8px; font-size:14px; }
    .text-center .btn { border-radius:8px; padding:8px 16px; margin:3px; font-size:14px; }

    #btnAgregar{ background:#28a745; border:none; } #btnAgregar:hover{ background:#218838; }
    #btnModificar{ background:#007bff; border:none; } #btnModificar:hover{ background:#0069d9; }
    #btnEliminar{ background:#dc3545; border:none; } #btnEliminar:hover{ background:#c82333; }
    #btnLimpiar{ background:#6c757d; border:none; } #btnLimpiar:hover{ background:#5a6268; }
    #btnCerrarFormulario { background:#6c757d; border:none; margin-top:10px; } #btnCerrarFormulario:hover{ background:#5a6268; }

    @media(max-width:992px){ 
      .container-fluid{ flex-direction:column; align-items:center } 
      #CalendarioWeb, .formulario-reserva { width:95%; margin-bottom:20px } 
    }

    /* Forzar que calendario visual tenga al menos la altura del formulario grande */
    .fc-view-container { min-height: 650px !important; }

    /* Animación para mostrar el formulario */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

<div class="container-fluid mt-4">
  <div class="row w-100">
    <!-- Calendario -->
    <div class="col-lg-8 mb-4">
      <!-- Botón para mostrar formulario de reservas -->
      <div class="btn-reservar-container">
        <button class="btn-reservar" id="btnMostrarFormulario">
          📅 Realizar Reserva
        </button>
      </div>
      <div id="CalendarioWeb"></div>
    </div>

    <!-- Formulario (panel lateral) - OCULTO INICIALMENTE -->
    <div class="col-lg-4">
      <div class="formulario-reserva shadow-sm p-3" id="formularioReserva">
        <h5>Formulario de Reservas</h5>

        <!-- Botón para cerrar el formulario -->
        <button type="button" class="btn btn-secondary btn-sm btn-block mb-3" id="btnCerrarFormulario">
          ✕ Cerrar Formulario
        </button>

        <!-- IDs usados por los scripts (coherentes con RecolectarDatosGUI) -->
        <input type="hidden" id="txtID" name="txtID">

        <div class="form-group">
          <label for="txtTitulo"><strong>Título</strong></label>
          <input id="txtTitulo" class="form-control" placeholder="Título de la reserva">
        </div>

        <div class="form-group">
          <label for="selectAula"><strong>Aula</strong></label>
          <select id="selectAula" class="form-control">
            <option value="">Selecciona un aula...</option>
            <option value="Aula 1">Aula 1</option>
            <option value="Aula 2">Aula 2</option>
            <option value="Aula 3">Aula 3</option>
          </select>
        </div>

        <div class="form-group">
          <label for="txtFecha"><strong>Fecha</strong></label>
          <!-- Usamos id="txtFecha" (coincide con scripts) -->
          <input id="txtFecha" type="date" class="form-control">
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="txtHoraInicio"><strong>Hora inicio</strong></label>
            <div class="input-group clockpicker" data-autoclose="true">
              <input id="txtHoraInicio" type="text" class="form-control" value="08:00">
            </div>
          </div>
          <div class="form-group col-md-6">
            <label for="txtHoraFin"><strong>Hora fin</strong></label>
            <div class="input-group clockpicker" data-autoclose="true">
              <input id="txtHoraFin" type="text" class="form-control" value="09:00">
            </div>
          </div>
        </div>

        <div class="form-group">
          <label for="txtTiempoHoras"><strong>Tiempo asignado (horas)</strong></label>
          <input id="txtTiempoHoras" type="number" class="form-control" min="1" max="24" value="1">
        </div>

        <div class="form-group">
            <label for="selectDocente"><strong>Docente</strong></label>
            <select id="selectDocente" class="form-control">
                <option value="">Selecciona un docente...</option>
                <option>Dra. Jenny</option>
                <option>Dr. Henry Bolaños</option>
                <option>Dr. Diego Taramuel</option>
                <option>Dr. Martin Caicedo</option>
            </select>
            <button type="button" class="btn btn-sm btn-success" onclick="abrirRegistroUsuario('docente')">+</button>
        </div>

        <div class="form-group">
            <label for="selectEstudiante"><strong>Estudiante</strong></label>
            <select id="selectEstudiante" class="form-control">
                <option value="">Selecciona un estudiante...</option>
                <option>Ashley Bastidas</option>
                <option>Juan Pérez</option>
                <option>Laura López</option>
            </select>
            <button type="button" class="btn btn-sm btn-success" onclick="abrirRegistroUsuario('estudiante')">+</button>
        </div>

        <div class="form-group">
          <label for="selectSemestre"><strong>Semestre</strong></label>
          <select id="selectSemestre" class="form-control">
            <option value="">Selecciona el semestre...</option>
            <option>Primero</option>
            <option>Segundo</option>
            <option>Tercero</option>
            <option>Cuarto</option>
            <option>Quinto</option>
            <option>Sexto</option>
            <option>Séptimo</option>
            <option>Octavo</option>
            <option>Noveno</option>
            <option>Décimo</option>
          </select>
        </div>

        <div class="form-group">
          <label for="txtDescripcion"><strong>Descripción</strong></label>
          <textarea id="txtDescripcion" rows="3" class="form-control" placeholder="Detalles..."></textarea>
        </div>

        <div class="form-group">
          <label for="txtColor"><strong>Color</strong></label>
          <input id="txtColor" type="color" class="form-control form-control-color" value="#6c63ff">
        </div>

        <div class="text-center mt-3">
          <button id="btnAgregar" class="btn btn-success btn-sm">➕ Agregar</button>
          <button id="btnModificar" class="btn btn-primary btn-sm" disabled>✏️ Modificar</button>
          <button id="btnEliminar" class="btn btn-danger btn-sm" disabled>🗑️ Borrar</button>
          <button id="btnLimpiar" class="btn btn-secondary btn-sm">❌ Limpiar</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal: detalles (lectura) con botones Modificar / Eliminar / Cerrar -->
<div class="modal fade" id="modalDetalles" tabindex="-1" role="dialog" aria-labelledby="modalDetallesLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Detalles de la Reserva</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body px-4">
        <div class="row">
          <div class="col-md-6">
            <p><strong>Título:</strong> <span id="detalleTitulo"></span></p>
            <p><strong>Aula:</strong> <span id="detalleAula"></span></p>
            <p><strong>Fecha:</strong> <span id="detalleFecha"></span></p>
            <p><strong>Hora inicio:</strong> <span id="detalleInicio"></span></p>
            <p><strong>Hora fin:</strong> <span id="detalleFin"></span></p>
          </div>
          <div class="col-md-6">
            <p><strong>Tiempo (horas):</strong> <span id="detalleTiempo"></span></p>
            <p><strong>Docente:</strong> <span id="detalleDocente"></span></p>
            <p><strong>Estudiante:</strong> <span id="detalleEstudiante"></span></p>
            <p><strong>Semestre:</strong> <span id="detalleSemestre"></span></p>
          </div>
        </div>
        <hr>
        <p><strong>Descripción:</strong> <span id="detalleDescripcion"></span></p>
      </div>
      <div class="modal-footer bg-light">
        <button id="modalModificar" class="btn btn-primary">✏️ Modificar</button>
        <button id="modalEliminar" class="btn btn-danger">🗑️ Eliminar</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">❌ Cerrar</button>
      </div>
    </div>
  </div>
</div>
<!-- Modal para registrar docente/estudiante -->
<div class="modal fade" id="modalRegistroUsuario" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Registrar Nuevo Usuario</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="formRegistroUsuario">
          <div class="row">
            <div class="col-md-6">
              <label>Tipo de Usuario</label>
              <select name="tipo" id="tipo" class="form-control" required>
                <option value="">Seleccione...</option>
                <option value="docente">Docente</option>
                <option value="estudiante">Estudiante</option>
              </select>
            </div>
            <div class="col-md-6">
              <label>Identificación</label>
              <input type="text" name="identificacion" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label>Nombre Completo</label>
              <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label>Correo Electrónico</label>
              <input type="email" name="correo" class="form-control">
            </div>
            <div class="col-md-6">
              <label>Teléfono</label>
              <input type="text" name="telefono" class="form-control">
            </div>
            <div class="col-md-6">
              <label>Institución / Asignatura</label>
              <input type="text" name="asignatura" class="form-control">
            </div>
          </div>
          <br>
          <div class="text-right">
            <button type="submit" class="btn btn-success">Guardar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- --- SCRIPTS (completos) --- -->
<script>
$(document).ready(function(){

  /* init clockpickers */
  $('.clockpicker').clockpicker();

  /* Mostrar/Ocultar Formulario */
  $('#btnMostrarFormulario').click(function(){
    $('#formularioReserva').addClass('mostrar');
    $(this).hide(); // Opcional: ocultar el botón cuando el formulario está visible
  });

  $('#btnCerrarFormulario').click(function(){
    $('#formularioReserva').removeClass('mostrar');
    $('#btnMostrarFormulario').show(); // Mostrar el botón nuevamente
    limpiarFormulario();
  });

  /* Inicializar FullCalendar (v3 style) */
  $('#CalendarioWeb').fullCalendar({
    header:{
      left:'today,prev,next',
      center:'title',
      right:'month,basicWeek,basicDay,agendaWeek,agendaDay'
    },
    defaultView: 'month',
    height: 'auto',
    contentHeight: 550,
    editable:true,
    eventLimit: true,
    allDaySlot: false,
    slotDuration: '00:30:00',
    minTime: "07:00:00",
    maxTime: "21:00:00",
    events:'./eventos-guardar.php', // tu endpoint que devuelve JSON

    /* click en día -> abrir formulario lateral para agregar */
    dayClick:function(date){
      limpiarFormulario();
      // date.format() -> 'YYYY-MM-DD' para input[type=date]
      $('#txtFecha').val(date.format());
      $('#btnAgregar').prop("disabled", false);
      $('#btnModificar, #btnEliminar').prop("disabled", true);
      
      // Mostrar el formulario automáticamente al hacer clic en un día
      $('#formularioReserva').addClass('mostrar');
      $('#btnMostrarFormulario').hide();
    },

    /* click en evento -> llena formulario y muestra modal detalles */
    eventClick:function(calEvent){
      // llenar formulario (permite editar si quieres)
      $('#txtID').val(calEvent.id || '');
      $('#txtTitulo').val(calEvent.title || '');
      $('#selectAula').val(calEvent.aula || '');
      $('#txtTiempoHoras').val(calEvent.tiempo_horas || '');
      $('#selectDocente').val(calEvent.docente || '');
      $('#selectEstudiante').val(calEvent.estudiante || '');
      $('#selectSemestre').val(calEvent.semestre || '');
      $('#txtDescripcion').val(calEvent.descripcion || '');
      $('#txtColor').val(calEvent.color || '#6c63ff');
      $('#txtFecha').val(moment(calEvent.start).format("YYYY-MM-DD"));
      $('#txtHoraInicio').val(moment(calEvent.start).format("HH:mm"));
      $('#txtHoraFin').val(moment(calEvent.end).format("HH:mm"));

      // preparar objeto global de trabajo
      RecolectarDatosGUI();

      // llenar modal detalles (solo lectura)
      $('#detalleTitulo').text(calEvent.title || '');
      $('#detalleAula').text(calEvent.aula || '');
      $('#detalleFecha').text(moment(calEvent.start).format("DD/MM/YYYY"));
      $('#detalleInicio').text(moment(calEvent.start).format("HH:mm"));
      $('#detalleFin').text(moment(calEvent.end).format("HH:mm"));
      $('#detalleTiempo').text(calEvent.tiempo_horas || '—');
      $('#detalleDocente').text(calEvent.docente || '—');
      $('#detalleEstudiante').text(calEvent.estudiante || '—');
      $('#detalleSemestre').text(calEvent.semestre || '—');
      $('#detalleDescripcion').text(calEvent.descripcion || '—');

      // habilitar botones en formulario
      $('#btnAgregar').prop('disabled', true);
      $('#btnModificar, #btnEliminar').prop('disabled', false);

      // mostrar modal detalles
      $('#modalDetalles').modal('show');
    },

    /* evento movido (drag) -> guardamos nueva fecha/hora */
    eventDrop:function(calEvent){
      // rellenar formulario con lo nuevo
      $('#txtID').val(calEvent.id || '');
      $('#txtTitulo').val(calEvent.title || '');
      $('#txtColor').val(calEvent.color || '#6c63ff');
      $('#txtDescripcion').val(calEvent.descripcion || '');

      // obtener fecha en formato YYYY-MM-DD
      var nuevaFecha = moment(calEvent.start).format('YYYY-MM-DD');
      $('#txtFecha').val(nuevaFecha);
      $('#txtHoraInicio').val(moment(calEvent.start).format("HH:mm"));
      $('#txtHoraFin').val(moment(calEvent.end).format("HH:mm"));

      // recolectar y enviar (true -> evitar cerrar modal si hay uno abierto)
      RecolectarDatosGUI();
      EnviarInformacion('modificar', NuevoEvento, true);
    }
  }); // end fullCalendar init

  /* Botones principales del formulario */
  $('#btnAgregar').click(function(){ 
    RecolectarDatosGUI(); 
    EnviarInformacion('agregar', NuevoEvento); 
  });
  $('#btnModificar').click(function(){ 
    RecolectarDatosGUI(); 
    EnviarInformacion('modificar', NuevoEvento); 
  });
  $('#btnEliminar').click(function(){
    if (!$('#txtID').val()) { alert('No hay ID seleccionado para eliminar.'); return; }
    if (!confirm('¿Confirma eliminar esta reserva?')) return;
    RecolectarDatosGUI();
    EnviarInformacion('eliminar', NuevoEvento);
  });
  $('#btnLimpiar').click(function(){ limpiarFormulario(); });

  /* Modal -> botón Modificar: cierra modal y deja el formulario listo para editar */
  $('#modalModificar').click(function(){
    $('#modalDetalles').modal('hide');
    // el formulario ya quedó rellenado en eventClick
    $('html,body').animate({ scrollTop: $('#txtTitulo').offset().top - 100 }, 300);
    $('#btnModificar').prop('disabled', false);
    $('#btnAgregar').prop('disabled', true);
    // Asegurarse de que el formulario esté visible
    $('#formularioReserva').addClass('mostrar');
    $('#btnMostrarFormulario').hide();
  });

  /* Modal -> botón Eliminar: confirma y ejecuta eliminar */
  $('#modalEliminar').click(function(){
    if (!confirm('¿Eliminar reserva?')) return;
    // Recolectar datos actuales del formulario (ya rellenado por eventClick)
    RecolectarDatosGUI();
    EnviarInformacion('eliminar', NuevoEvento);
    $('#modalDetalles').modal('hide');
  });

}); // doc ready

/* --- Funciones auxiliares --- */
var NuevoEvento = {};

function RecolectarDatosGUI(){
  NuevoEvento = {
    id: $('#txtID').val() || '',
    title: $('#txtTitulo').val() || '',
    aula: $('#selectAula').val() || '',
    descripcion: $('#txtDescripcion').val() || '',
    color: $('#txtColor').val() || '#6c63ff',
    textColor: "#FFFFFF", // fijo por ahora
    start: ($('#txtFecha').val() || '') + " " + ($('#txtHoraInicio').val() || ''),
    end:   ($('#txtFecha').val() || '') + " " + ($('#txtHoraFin').val() || ''),
    docente: $('#selectDocente').val() || '',
    estudiante: $('#selectEstudiante').val() || '',
    semestre: $('#selectSemestre').val() || '',
    tiempo_horas: $('#txtTiempoHoras').val() || 1
  };
  return NuevoEvento;
}

function EnviarInformacion(accion, objEvento, keepModal){
  // objeto actualizado si no vino
  if (!objEvento || !objEvento.start) RecolectarDatosGUI();

  $.ajax({
    type: 'POST',
    url: './eventos-guardar.php?accion=' + accion,
    data: NuevoEvento,
    dataType: 'json',
    success: function(response){
      // si tu backend devuelve {status: 'error', message: '...'} lo manejamos
      if (response && response.status && response.status === 'error') {
        alert(response.message || 'Error del servidor.');
        return;
      }

      // si devuelve status ok o boolean true
      $('#CalendarioWeb').fullCalendar('refetchEvents');

      if (response && response.message) alert(response.message);
      else if (response === true) alert('Operación exitosa.');
      else if (!response) alert('Operación completada.');

      // limpiar y cerrar modal si corresponde
      if (!keepModal) {
        $('#modalDetalles').modal('hide');
        limpiarFormulario();
        // Cerrar el formulario después de agregar/modificar/eliminar exitosamente
        $('#formularioReserva').removeClass('mostrar');
        $('#btnMostrarFormulario').show();
      }
    },
    error: function(xhr, status, err){
      console.error('AJAX error:', xhr.responseText || status);
      alert('Error al comunicarse con el servidor: ' + (err || status));
    }
  });
}

function limpiarFormulario(){
  $('#txtID').val('');
  $('#txtTitulo').val('');
  $('#selectAula').val('');
  $('#txtFecha').val('');
  $('#txtHoraInicio').val('08:00');
  $('#txtHoraFin').val('09:00');
  $('#txtTiempoHoras').val('1');
  $('#selectDocente').val('');
  $('#selectEstudiante').val('');
  $('#selectSemestre').val('');
  $('#txtDescripcion').val('');
  $('#txtColor').val('#6c63ff');

  $('#btnAgregar').prop('disabled', false);
  $('#btnModificar, #btnEliminar').prop('disabled', true);

  NuevoEvento = {};
}

function abrirRegistroUsuario(tipo){
  $('#tipo').val(tipo);
  $('#modalRegistroUsuario').modal('show');
}

$('#formRegistroUsuario').on('submit', function(e){
  e.preventDefault();
  $.ajax({
    type: 'POST',
    url: './registrar-usuario-aula.php',
    data: $(this).serialize(),
    dataType: 'json',
    success: function(response){
      alert(response.message);
      $('#modalRegistroUsuario').modal('hide');
      // Recargar selects para mostrar al nuevo usuario
      cargarSelectsUsuarios();
    },
    error: function(){
      alert('Error al registrar el usuario.');
    }
  });
});

</script>