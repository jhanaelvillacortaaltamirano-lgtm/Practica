<?php
$nombre="root";
$contraseña="";
$BDnombre="practica";
$servidor="localhost";
$conn = new mysqli($servidor, $nombre, $contraseña, $BDnombre);
  if($conn->connect_error) {
    die ("conexion fallida" . $conn->connect_error);
  }
  $id = $_POST['id'];
  $nombre = $_POST['nombre'];
  $codigo = $_POST['codigo'];

  $sql = "INSERT INTO producto( id, nombre , codigo)
  VALUES ('$id' , '$nombre' , '$codigo' ) ";
   if($conn->query($sql) === TRUE) {
    echo "Nuevo producto creado correctamente";
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }

  $conn->close();

?>
