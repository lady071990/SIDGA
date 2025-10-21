<?php
include 'logica/clasesGenericas/Librerias.php';

date_default_timezone_set('America/Bogota');
session_start();
if (!isset($_SESSION['usuario'])) header('location: index.php?mensaje=Acceso no autorizado');
$USUARIO = '';
$USUARIO = unserialize($_SESSION['usuario']);
$roles = Rol::getListaEnObjetos("id={$USUARIO->getRolId()}", null)[0];


?>

<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido al software académico - <?= $USUARIO ?> (<?= $USUARIO->getRolNombre() ?>)</title>
    <link rel="icon" type="image/png" href="layout/img/favicon.png" />
    <link rel="stylesheet" type="text/css" href="layout/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,700;1,100;1,400;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
</head>

<body>
    <div class="no-imprimir">
        <header class="no-imprimir">
            <nav class="as-nav-header" class="no-imprimir">
                <div class="as-first-div" class="no-imprimir">
                    <img class="as-logo" src="layout/img/logoDU.png" alt="logo" />
                </div>
                <div class="as-information" class="no-imprimir">
                    <h3 class="as-title">SIDGA - SISTEMA INTEGRAL DE DOCENCIA Y GESTIÓN ACADÉMICA</h3>
                    <p>Plataforma académica del Hospital Universitario Departamental de Nariño, comprometida con la excelencia en la formación 
                        de profesionales de la salud. Nuestro sistema integra docencia, investigación y servicio, bajo el principio
                        <span>&quot;FORMANDO LOS PROFESIONALES DE SALUD QUE NARIÑO NECESITA&quot;</span>.</p>
                </div>
            </nav>
        </header>
        
        <span class="as-nav-bar" id="as-menu-btn"><i class="fas fa-bars" class="no-imprimir"></i> <span>Menú</span></span>
            <nav class="as-main-nav" class="no-imprimir">
                <ul class="as-menu" id="as-menu">
                    <li class="menu__item" class="no-imprimir"><a href="principal.php?CONTENIDO=layout/inicio.php" class="as-menu__link">Inicio</a></li>
                    <?php
                    $menu = MenuLista::getMenu($USUARIO->getRolId());
                    echo $menu;
                    ?>
                    <?php if (in_array(strtolower($roles->getNombre()), ['secretaria', 'root'])): ?>
                    <li class="menu__item">
                        <a href="principal.php?CONTENIDO=layout/gestion.php" class="as-menu__link">
                            <i class="fas fa-folder-open"></i> Gestión Documental
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="menu__item as-dropdown-submenu"><a href="#" class="as-menu__link as-submenu-btn"> <span>Perfil <?php echo $roles->getNombre(); ?> </span> <i class="fas fa-chevron-down"></i></a>
                        <ul class="as-submenu">
                            <li class="menu__item"><a href="principal.php?CONTENIDO=layout/components/usuario/form-usuario.php&accion=Modificar&id=<?= $USUARIO->getId() ?>" class="as-menu__link as-submenu-color">Actualizar Datos</a></li>
                            <li class="menu__item"><a href="index.php" class="as-menu__link as-submenu-color">Cerrar sesión</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
        <!-- Agrega esto después del header y antes del main -->
        <div class="as-journal-banner" class="menu no-imprimir">
            <div class="as-banner-content" class="menu no-imprimir">
                <span>Explora nuestra producción científica:</span>
                <a href="https://revistacientifica.rf.gd/?i=1" target="_blank" class="as-banner-btn">
                    Visitar Revista Científica <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
<style>
    .as-journal-banner {
        background: linear-gradient(135deg, #3498db, #2c3e50);
        color: white;
        padding: 12px 0;
        text-align: center;
    }
    
    .as-banner-content {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
    }
    
    .as-banner-btn {
        background: white;
        color: #2c3e50;
        padding: 8px 20px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
    }
    
    .as-banner-btn i {
        margin-left: 8px;
    }
    
    .as-banner-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .as-floating-docs {
        position: fixed;
        bottom: 80px;
        right: 30px;
        background: #27ae60;
        color: white;
        padding: 12px 20px;
        border-radius: 30px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        text-decoration: none;
        font-weight: 600;
        z-index: 1000;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }
    
    .as-floating-docs:hover {
        background: #219653;
        transform: translateY(-3px);
    }
    @media print {
        header, nav, .navbar, .menu, .sidebar, .footer, .top-bar, .bienvenida, .revista {
            display: none !important;
        }

        body {
            margin: 0;
        }
    }
     /* Estilos para el mensaje de bienvenida */
   /* Estilos para el mensaje de bienvenida */
    .as-bienvenida-container {
        margin: 15px 20px;
    }

    .as-bienvenida {
        border-radius: 10px;
        padding: 20px;
        color: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-left: 5px solid;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .as-bienvenida-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid rgba(255,255,255,0.3);
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(255, 255, 255, 0.1);
    }

    .as-bienvenida-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .as-bienvenida-icon {
        font-size: 2.5rem;
        background: rgba(255,255,255,0.2);
        padding: 15px;
        border-radius: 50%;
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .as-bienvenida-texto {
        flex-grow: 1;
    }

    .as-bienvenida-texto h3 {
        margin: 0 0 5px 0;
        font-size: 1.4rem;
        font-weight: 600;
    }

    .as-bienvenida-texto p {
        margin: 0;
        opacity: 0.9;
        font-size: 0.9rem;
    }

    /* Colores según el rol - Versión mejorada */
    .as-rol-docente {
        background: linear-gradient(135deg, #2980b9 0%, #1d6fa5 100%);
        border-left-color: #155a8a;
    }

    .as-rol-estudiante {
        background: linear-gradient(135deg, #2980b9 0%, #1d6fa5 100%);
        border-left-color: #155a8a;
    }

    /* Color para Secretaria - Naranja más suave */
    .as-rol-secretaria {
       background: linear-gradient(135deg, #2980b9 0%, #1d6fa5 100%);
        border-left-color: #155a8a;
    }

    /* Color para Administrador - Rojo más oscuro y elegante */
    .as-rol-administrador {
        background: linear-gradient(135deg, #2980b9 0%, #1d6fa5 100%);
        border-left-color: #155a8a;
    }

    /* Color para Root - Púrpura oscuro (color especial para super admin) */
    .as-rol-root {
        background: linear-gradient(135deg, #2980b9 0%, #1d6fa5 100%);
        border-left-color: #155a8a;
    }

    .as-rol-coordinador {
        background: linear-gradient(135deg, #2980b9 0%, #1d6fa5 100%);
        border-left-color: #155a8a;
    }

    .as-rol-director {
        background: linear-gradient(135deg, #2980b9 0%, #1d6fa5 100%);
        border-left-color: #155a8a;
    }

    .as-rol-universidad {
        background: linear-gradient(135deg, #16a085 0%, #138a72 100%);
        border-left-color: #0c6b56;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .as-bienvenida {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }
        
        .as-bienvenida-avatar {
            width: 70px;
            height: 70px;
        }
        
        .as-bienvenida-icon {
            width: 60px;
            height: 60px;
            font-size: 2rem;
        }
        
        .as-bienvenida-texto h3 {
            font-size: 1.2rem;
        }
    }
</style>
<!-- Mensaje de Bienvenida Personalizado -->
<div class="as-bienvenida-container no-imprimir">
    <div class="as-bienvenida as-rol-<?php echo strtolower($roles->getNombre()); ?>">
        <?php
        // Mostrar foto para estudiantes, de lo contrario mostrar ícono
        if (strtolower($roles->getNombre()) == 'estudiante') {
            $foto = $USUARIO->getFoto();
            $rutaFoto = './documentos/fotos/' . htmlspecialchars($foto);
            
            // Verificar si la foto existe, si no, usar una por defecto
            $fotoValida = (!empty($foto) && $foto != 'foto1.jpeg' && file_exists(str_replace('./', '', $rutaFoto)));
            
            if ($fotoValida) {
                echo '<div class="as-bienvenida-avatar">';
                echo '<img src="' . $rutaFoto . '" alt="Foto de ' . htmlspecialchars($USUARIO->getNombres() . ' ' . $USUARIO->getApellidos()) . '">';
                echo '</div>';
            } else {
                // Mostrar ícono de estudiante si no hay foto válida
                echo '<div class="as-bienvenida-icon">';
                echo '<i class="fas fa-user-graduate"></i>';
                echo '</div>';
            }
        } else {
            // Mostrar íconos para otros roles
            $iconos = [
                'Docente' => 'fas fa-chalkboard-teacher',
                'Secretaria' => 'fas fa-user-secret',
                'Administrador' => 'fas fa-cogs',
                'Root' => 'fas fa-star', // Ícono especial para Root
                'Coordinador' => 'fas fa-tasks',
                'Director' => 'fas fa-crown',
                'Universidad' => 'fas fa-university',
                'Acudiente' => 'fas fa-user-friends',
                'Desconocido' => 'fas fa-question-circle'
            ];
            $icono = $iconos[$roles->getNombre()] ?? 'fas fa-user';
            echo '<div class="as-bienvenida-icon">';
            echo '<i class="' . $icono . '"></i>';
            echo '</div>';
        }
        ?>
        <div class="as-bienvenida-texto">
            <h3><?php echo $USUARIO->getMensajeBienvenida(); ?></h3>
            <p>Rol: <?php echo $roles->getNombre(); ?> | 
               Institución: <?php echo $USUARIO->getInstitucionParaMostrar(); ?> |
               Fecha: <?php echo date('d/m/Y'); ?></p>
        </div>
    </div>
</div>
    <main class="as-layout">
        <?php include $_REQUEST['CONTENIDO']; ?>
    </main>
<div class="no-imprimir">
    <?php
    $footer = Footer::showFooter();
    echo $footer;
    ?>
</div>
    <script src="layout/js/main.js"></script>
    
    
</body>

</html>