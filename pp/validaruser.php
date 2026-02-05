<?php 
include 'conectar.php';
$link=ConectarBD();
include'clase_verificaUsuario.php';
$nomusuario=$_POST['usuario'];
$contrasenia=$_POST['contrasenia'];
$clas= new verificarCon($nomusuario,$contrasenia);
$clas->accion();
 ?>
