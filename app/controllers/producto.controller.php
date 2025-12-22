<?php

//Algoritmo...

//Necesita del modelo para poder responder...
require_once '../models/Producto.php';
$producto = new Producto();

//¿Que operacion desea realizar el usuario?
//Consulta, registro, actualizar , eliminar, buscar ¿?

//isset()     : funcion que determina si un objeto existe, fue definido
//$_POST['']  : permite interactuar con valores que envia la vista

//JSON        : Javascript Object Notation

//Mecanismo de intercambio de datos


//   XML
//   JSON
//   TOON
if (isset($_POST['operacion'])) {

  //EL USUARIO NOS ENVIO UNA TAREA...
  switch ($_POST['operacion']) {
    case 'listar':
      $registros = $producto->listar();
      echo json_encode($registros);
      break;
    case 'registrar':
      break;
    case 'actualizar':
      break;
    case 'eliminar':
      break;
  }
}