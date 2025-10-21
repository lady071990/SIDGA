<?php
header('Content-Type: application/json');
$pdo=new PDO("mysql:dbname=academico;host=127.0.0.1","lady","utilizar");

$accion = (isset($_GET['accion']))?$_GET['accion']:'leer';

switch ($accion){
    case 'agregar':
        //Instrucción de agregado
        $sentenciaSQL = $pdo->prepare("INSERT INTO
        biblioteca(title,descripcion,color,textColor,start,end)
        VALUES(:title,:descripcion,:color,:textColor,:start,:end)");
        
        $respuesta=$sentenciaSQL->execute(array(
           "title" =>$_POST['title'],
           "descripcion" =>$_POST['descripcion'],
           "color" =>$_POST['color'],
           "textColor" =>$_POST['textColor'],
           "start" =>$_POST['start'],
           "end" =>$_POST['end'] 
        ));
        echo json_encode($respuesta);
        break;
    
    case 'eliminar':
            //Instrucciones de Eliminar
            $respuesta=false;
            if(isset($_POST['id'])){
                
                $sentenciaSQL= $pdo->prepare("DELETE FROM biblioteca WHERE ID=:ID");
                $respuesta= $sentenciaSQL->execute(array("ID"=>$_POST['id']));
            }
            echo json_encode($respuesta);    
        break;
    
    case 'modificar':
            //Instrucción de modificar
            $sentenciaSQL = $pdo->prepare("UPDATE biblioteca SET
            title=:title,
            descripcion=:descripcion,
            color=:color,
            textColor=:textColor,
            start=:start,
            end=:end
            WHERE ID=:ID
            ");
        
            $respuesta=$sentenciaSQL->execute(array(
                "ID" =>$_POST['id'],    
                "title" =>$_POST['title'],
                "descripcion" =>$_POST['descripcion'],
                "color" =>$_POST['color'],
                "textColor" =>$_POST['textColor'],
                "start" =>$_POST['start'],
                "end" =>$_POST['end'] 
            ));
            echo json_encode($respuesta);       
        break;
    
    default:
            $sentenciaSQL= $pdo->prepare("SELECT * FROM biblioteca");
            $sentenciaSQL->execute();

            $resultado= $sentenciaSQL->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($resultado); 
}
?>